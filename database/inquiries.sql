-- =============================================================================
-- Hotel Kollerhof – tabulka pro budoucí ukládání poptávek
-- -----------------------------------------------------------------------------
-- Web zatím poptávky odesílá e-mailem (a zálohuje do logs/inquiries.log).
-- Pokud budete chtít poptávky ukládat do databáze:
--   1) Vytvořte tuto tabulku.
--   2) V includes/mailer.php (funkce send_inquiry) doplňte uložení přes PDO
--      a PŘIPRAVENÉ DOTAZY (prepared statements). NIKDY neskládejte SQL ručně.
-- =============================================================================

CREATE TABLE inquiries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(180) NOT NULL,
  phone VARCHAR(50) NOT NULL,
  arrival_date DATE NOT NULL,
  departure_date DATE NOT NULL,
  guests TINYINT UNSIGNED NOT NULL,
  accommodation_type VARCHAR(80) NOT NULL,
  message TEXT NULL,
  consent TINYINT(1) NOT NULL DEFAULT 0,
  status VARCHAR(30) NOT NULL DEFAULT 'new',
  ip_hash CHAR(64) NULL,
  user_agent VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- PŘÍKLAD bezpečného uložení v PHP (PDO + prepared statement):
--
--   $pdo = new PDO($dsn, $user, $pass, [
--       PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
--       PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
--       PDO::ATTR_EMULATE_PREPARES => false,
--   ]);
--   $stmt = $pdo->prepare(
--       'INSERT INTO inquiries
--        (name, email, phone, arrival_date, departure_date, guests,
--         accommodation_type, message, consent, ip_hash, user_agent)
--        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
--   );
--   $stmt->execute([
--       $name, $email, $phone, $arrival, $departure, $guests,
--       $accommodation, $message, 1, ip_hash(), substr($ua, 0, 255)
--   ]);
-- -----------------------------------------------------------------------------
