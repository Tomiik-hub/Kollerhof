<?php
declare(strict_types=1);

/**
 * Local, dependency-free translations. Include after security.php has started
 * the session, then use ob_start('kh_translate_html') around the page output.
 * Dictionary keys are complete Czech text nodes, never substring replacements.
 */
const KH_LANGUAGES = ['cs', 'de', 'en', 'ru'];

$khSavedLanguage = $_SESSION['kh_language'] ?? 'cs';
$khLanguage = is_string($khSavedLanguage) && in_array($khSavedLanguage, KH_LANGUAGES, true)
    ? $khSavedLanguage : 'cs';
$khRequestedLanguage = $_GET['lang'] ?? null;
if (is_string($khRequestedLanguage) && in_array($khRequestedLanguage, KH_LANGUAGES, true)) {
    $khLanguage = $khRequestedLanguage;
    $_SESSION['kh_language'] = $khLanguage;
}
unset($khSavedLanguage, $khRequestedLanguage);

if (!headers_sent()) {
    header('Content-Language: ' . $khLanguage);
}

/** Return an internal language-switch URL; escape it at the HTML output site. */
function kh_language_url(string $code): string
{
    $code = in_array($code, KH_LANGUAGES, true) ? $code : 'cs';
    $pages = [
        'index.php', 'ubytovani.php', 'ubytovani-hotel.php', 'penzion.php',
        'restaurace.php', 'akce.php', 'sauna.php', 'okoli.php', 'galerie.php',
        'revir.php', 'kontakt.php', 'rezervace.php', 'terms-of-use.php',
        'ochrana-osobnich-udaju.php',
    ];
    $request = $_SERVER['REQUEST_URI'] ?? '/index.php';
    $path = is_string($request) ? parse_url($request, PHP_URL_PATH) : null;
    if (!is_string($path) || $path === '' || $path === '/') {
        $path = '/index.php';
    }
    // No host, traversal, encoded delimiters or non-public script can be used.
    if (!preg_match('~^/(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_-]+\.php$~D', $path)
        || !in_array(basename($path), $pages, true)) {
        $path = '/index.php';
    }
    $query = $_GET;
    $query['lang'] = $code;
    return $path . '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
}

/** Normalize whitespace only; source words, capitalization and punctuation matter. */
function kh_text_key(string $text): string
{
    $decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim(preg_replace('/[\s\p{Z}]+/u', ' ', $decoded) ?? $decoded);
}

/** Translate plain text. Call e(kh_t(...)) when using this directly in markup. */
function kh_t(string $text, ?string $language = null): string
{
    global $khLanguage;
    $language = $language ?? $khLanguage;
    if ($language === 'cs' || !in_array($language, KH_LANGUAGES, true)) {
        return $text;
    }
    static $dictionary = null;
    if ($dictionary === null) {
        $dictionary = [];
        foreach (require __DIR__ . '/translations.php' as $source => $translations) {
            $dictionary[kh_text_key($source)] = $translations;
        }
    }
    return $dictionary[kh_text_key($text)][$language] ?? $text;
}

/** Preserve untouched text byte for byte and translated text's outer whitespace. */
function kh_translate_node(string $text, bool $attribute = false): string
{
    $translation = kh_t($text);
    if ($translation === $text) {
        return $text;
    }
    $padding = '(?:\s|&nbsp;|&#160;|&#x0*a0;)';
    preg_match('/^(' . $padding . '*)(.*?)(' . $padding . '*)$/isu', $text, $parts);
    $flags = ($attribute ? ENT_QUOTES : ENT_NOQUOTES) | ENT_SUBSTITUTE | ENT_HTML5;
    return ($parts[1] ?? '') . htmlspecialchars($translation, $flags, 'UTF-8') . ($parts[3] ?? '');
}

/** Only presentation attributes are translated. Values, URLs and data stay intact. */
function kh_translate_attributes(string $tag): string
{
    $tag = preg_replace_callback(
        '~(\s)(alt|title|aria-label|placeholder)(\s*=\s*)([\x22\x27])(.*?)\4~is',
        static function (array $match): string {
            return $match[1] . $match[2] . $match[3] . $match[4]
                . kh_translate_node($match[5], true) . $match[4];
        },
        $tag
    ) ?? $tag;
    if (preg_match('~^<meta\b~i', $tag)
        && preg_match('~\s(?:name|property)\s*=\s*([\x22\x27])(?:description|og:title|og:description|twitter:title|twitter:description)\1~i', $tag)) {
        $tag = preg_replace_callback(
            '~(\scontent\s*=\s*)([\x22\x27])(.*?)\2~is',
            static function (array $match): string {
                return $match[1] . $match[2] . kh_translate_node($match[3], true) . $match[2];
            },
            $tag
        ) ?? $tag;
    }
    return $tag;
}

/**
 * Translate server-rendered presentation text without rebuilding the document.
 * Raw-text elements remain opaque, including user-entered textarea content.
 * Mark any other user-generated region translate="no" or data-no-translate.
 * An option without an explicit value stays untouched: its text is form data.
 */
function kh_translate_html(string $html): string
{
    global $khLanguage;
    if ($khLanguage === 'cs') {
        return $html;
    }
    $pattern = '~(<!--[\s\S]*?-->|<!\[CDATA\[[\s\S]*?\]\]>|<(script|style|textarea|pre|code|noscript)\b(?:[^\x22\x27>]|\x22[^\x22]*\x22|\x27[^\x27]*\x27)*>[\s\S]*?</\2\s*>|<(?:[^\x22\x27>]|\x22[^\x22]*\x22|\x27[^\x27]*\x27)*>)~i';
    if (preg_match_all($pattern, $html, $matches, PREG_OFFSET_CAPTURE) === false) {
        return $html;
    }
    $tokens = [];
    $offset = 0;
    foreach ($matches[0] as [$markup, $position]) {
        if ($position > $offset) {
            $tokens[] = substr($html, $offset, $position - $offset);
        }
        $tokens[] = $markup;
        $offset = $position + strlen($markup);
    }
    if ($offset < strlen($html)) {
        $tokens[] = substr($html, $offset);
    }
    $output = '';
    $skipStack = [];
    $voidTags = ['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr'];
    foreach ($tokens as $token) {
        if ($token[0] !== '<') {
            $output .= $skipStack ? $token : kh_translate_node($token);
            continue;
        }
        if (preg_match('~^<(script|style|textarea|pre|code|noscript)\b~i', $token, $raw)) {
            if (!$skipStack && strtolower($raw[1]) === 'textarea') {
                // Its static placeholder may translate; its body must never change.
                preg_match('~^<(?:[^\x22\x27>]|\x22[^\x22]*\x22|\x27[^\x27]*\x27)*>~', $token, $opening);
                $tag = $opening[0] ?? '';
                if (!preg_match('~\s(?:translate\s*=\s*([\x22\x27])no\1|data-no-translate(?:\s|=|/?>))~i', $tag)) {
                    $token = kh_translate_attributes($tag) . substr($token, strlen($tag));
                }
            }
            $output .= $token;
            continue;
        }
        if (preg_match('~^</\s*([a-z][a-z0-9:-]*)\b~i', $token, $close)) {
            if ($skipStack && end($skipStack) === strtolower($close[1])) {
                array_pop($skipStack);
            }
            $output .= $token;
            continue;
        }
        if (!preg_match('~^<([a-z][a-z0-9:-]*)\b~i', $token, $open)) {
            $output .= $token;
            continue;
        }
        $name = strtolower($open[1]);
        $skip = (bool) $skipStack
            || (bool) preg_match('~\s(?:translate\s*=\s*([\x22\x27])no\1|data-no-translate(?:\s|=|/?>))~i', $token)
            || (bool) preg_match('~\sclass\s*=\s*([\x22\x27])[^\x22\x27]*\bnotranslate\b[^\x22\x27]*\1~i', $token)
            || ($name === 'option' && !preg_match('~\svalue\s*=~i', $token));
        if ($skip && !in_array($name, $voidTags, true) && !preg_match('~/\s*>$~', $token)) {
            $skipStack[] = $name;
        }
        $output .= $skip ? $token : kh_translate_attributes($token);
    }
    return $output;
}
