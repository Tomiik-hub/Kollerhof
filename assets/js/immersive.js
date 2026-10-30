/* Local WebGL: a real extruded hotel crest and a curved photographic panorama.
   The original images remain in the document if motion or WebGL is unavailable. */
const reduced = matchMedia('(prefers-reduced-motion: reduce)');
const saveData = !!navigator.connection?.saveData;
const clamp = (x, low = 0, high = 1) => Math.max(low, Math.min(high, x));
let library;
const loadThree = () => library ||= import('../vendor/three/three.module.min.js');
const hosts = [
    ...[...document.querySelectorAll('[data-crest-3d]')].map(host => ({host, type:'crest'})),
    ...[...document.querySelectorAll('.ok-arrival__landscape')].map(host => ({host, type:'panorama'}))
];

async function mount(entry) {
    if (entry.mounted || reduced.matches || saveData) return;
    entry.mounted = true;
    let renderer;
    try {
        const THREE = await loadThree();
        const { host, type } = entry;
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(30, 1, .1, 50);
        renderer = new THREE.WebGLRenderer({alpha:true, antialias:true, powerPreference:'low-power'});
        renderer.setPixelRatio(Math.min(devicePixelRatio, innerWidth < 700 ? 1.25 : 1.75));
        renderer.setClearColor(0x000000, 0);
        renderer.outputColorSpace = THREE.SRGBColorSpace;
        renderer.toneMapping = THREE.ACESFilmicToneMapping;
        renderer.toneMappingExposure = 1;
        renderer.domElement.setAttribute('aria-hidden', 'true');
        host.append(renderer.domElement);
        let object;
        if (type === 'crest') {
            const response = await fetch('img/brand/kollerhof-crest-shapes.json');
            if (!response.ok) throw new Error('Crest unavailable');
            const data = await response.json();
            const [x0,y0,x1,y1] = data.bounds;
            const scale = 3.2 / (y1-y0);
            const path = (points, PathType) => {
                const result = new PathType();
                points.forEach(([x,y],i) => result[i ? 'lineTo':'moveTo']((x-(x0+x1)/2)*scale, ((y0+y1)/2-y)*scale));
                result.closePath(); return result;
            };
            const shapes = data.shapes.map(shape => {
                const result = path(shape.outer, THREE.Shape);
                result.holes = shape.holes.map(hole => path(hole, THREE.Path));
                return result;
            });
            const geometry = new THREE.ExtrudeGeometry(shapes, {depth:.22, bevelEnabled:true, bevelSegments:3, steps:1, bevelSize:.015, bevelThickness:.022, curveSegments:2});
            geometry.center();
            const face = new THREE.MeshPhysicalMaterial({color:0xcda862, metalness:.62, roughness:.29, clearcoat:.45, clearcoatRoughness:.3});
            const edge = new THREE.MeshStandardMaterial({color:0x8e682c, metalness:.68, roughness:.34});
            object = new THREE.Mesh(geometry, [face, edge]); scene.add(object);
            scene.add(new THREE.HemisphereLight(0xf2f2d6, 0x294335, .85));
            [[0xffedc5,2.6,-3,5,6],[0xc3dbda,1.2,4,1,3],[0xffb962,2,1,-3,-2]].forEach(([color,power,x,y,z]) => {
                const light = new THREE.DirectionalLight(color,power); light.position.set(x,y,z); scene.add(light);
            });
            camera.position.z = 8;
            // A simple studio environment gives the metal soft, moving reflections.
            const studio = new THREE.Scene(); studio.background = new THREE.Color(0x838879);
            const panel = new THREE.Mesh(new THREE.PlaneGeometry(8,12),new THREE.MeshBasicMaterial({color:0xffe9bd,side:THREE.DoubleSide}));
            panel.position.set(-4,2,4); panel.rotation.y=.6; studio.add(panel);
            const generator = new THREE.PMREMGenerator(renderer);
            const environment = generator.fromScene(studio,.025);
            scene.environment = environment.texture;
            generator.dispose(); panel.geometry.dispose(); panel.material.dispose();
            entry.environment = environment;
        } else {
            const photo = host.querySelector('img');
            if (!photo) throw new Error('Panorama unavailable');
            const texture = await new THREE.TextureLoader().loadAsync(photo.currentSrc || photo.src);
            texture.colorSpace = THREE.SRGBColorSpace;
            const arc = 1.8, radius = 10;
            const ratio = texture.image.width / texture.image.height;
            const height = arc * radius / ratio;
            const geometry = new THREE.PlaneGeometry(1,1,96,12);
            const positions = geometry.attributes.position;
            for (let i=0;i<positions.count;i++) {
                const angle = positions.getX(i)*arc, y = positions.getY(i)*height;
                positions.setXYZ(i, Math.sin(angle)*radius, y, -Math.cos(angle)*radius);
            }
            geometry.computeVertexNormals();
            object = new THREE.Mesh(geometry,new THREE.MeshBasicMaterial({map:texture,side:THREE.DoubleSide,toneMapped:false}));
            scene.add(object);
            camera.fov = 2*Math.atan(height*.43/radius)*180/Math.PI;
            camera.lookAt(0,0,-10);
        }
        let pointerX=0,pointerY=0,smoothedX=0,smoothedY=0,raf=0,previous=0;
        const pointerArea = type==='crest' ? host.parentElement : host;
        pointerArea.addEventListener('pointermove', event => {
            if (event.pointerType === 'touch') return;
            const rect = pointerArea.getBoundingClientRect();
            pointerX = clamp((event.clientX-rect.left)/rect.width*2-1,-1,1);
            pointerY = clamp((event.clientY-rect.top)/rect.height*2-1,-1,1);
            request();
        }, {passive:true});
        pointerArea.addEventListener('pointerleave', () => { pointerX=0;pointerY=0; });
        const resize = () => {
            const width = host.clientWidth, height = host.clientHeight;
            if (!width || !height) return;
            renderer.setSize(width,height,false); camera.aspect=width/height; camera.updateProjectionMatrix(); request();
        };
        const render = time => {
            raf=0;
            if (!entry.visible || document.hidden || reduced.matches) return;
            // Limit decorative rendering to 30fps, leaving headroom for page scrolling.
            if (time-previous<30) { request(); return; }
            previous=time;
            smoothedX+=(pointerX-smoothedX)*.065; smoothedY+=(pointerY-smoothedY)*.065;
            const rect=host.getBoundingClientRect();
            const travel=clamp((innerHeight-rect.top)/(innerHeight+rect.height));
            if (type==='crest') {
                object.rotation.y=-.42+Math.sin(time*.00035)*.22+smoothedX*.38+(travel-.5)*.75+(1-clamp(travel*3))*.9;
                object.rotation.x=.07+smoothedY*.13;
                object.position.x=(1-clamp(travel*3))*1.5;
                object.position.y=Math.sin(time*.0005)*.055;
            } else {
                camera.position.set(smoothedX*.2,-smoothedY*.1,0);
                camera.lookAt(smoothedX*.55+(travel-.5)*.8,-smoothedY*.22,-10);
            }
            renderer.render(scene,camera);
            host.classList.add('is-3d-ready'); host.dataset.rendered3d=type;
            request();
        };
        const request = () => { if (!raf && entry.visible && !document.hidden && !reduced.matches) raf=requestAnimationFrame(render); };
        entry.resume = request;
        new ResizeObserver(resize).observe(host);
        document.addEventListener('visibilitychange',request);
        reduced.addEventListener('change',()=>{host.classList.toggle('is-3d-ready',!reduced.matches);request();});
        renderer.domElement.addEventListener('webglcontextlost',event=>{event.preventDefault();host.classList.remove('is-3d-ready');entry.visible=false;});
        resize(); request();
    } catch (_) {
        renderer?.dispose(); renderer?.domElement.remove();
        entry.host.classList.remove('is-3d-ready'); entry.host.dataset.rendered3d='fallback';
    }
}
if ('IntersectionObserver' in window) {
    const nearby = new IntersectionObserver(entries => entries.forEach(item => {
        const entry=hosts.find(candidate=>candidate.host===item.target);
        entry.visible=item.isIntersecting;
        if (entry.visible) { mount(entry);entry.resume?.(); }
    }), {rootMargin:'80px'});
    hosts.forEach(entry=>nearby.observe(entry.host));
    reduced.addEventListener('change',()=>{if(!reduced.matches) hosts.filter(entry=>entry.visible).forEach(mount);});
}
