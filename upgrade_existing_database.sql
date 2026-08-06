USE bjmp_recruitment;

ALTER TABLE users
  ADD COLUMN IF NOT EXISTS full_name VARCHAR(160) NOT NULL DEFAULT '' AFTER id,
  ADD COLUMN IF NOT EXISTS is_verified TINYINT(1) NOT NULL DEFAULT 0 AFTER role,
  ADD COLUMN IF NOT EXISTS otp_code VARCHAR(12) DEFAULT NULL AFTER is_verified,
  ADD COLUMN IF NOT EXISTS otp_expires_at DATETIME DEFAULT NULL AFTER otp_code;

UPDATE users SET full_name = email WHERE full_name = '';
UPDATE users SET is_verified = 1 WHERE role = 'admin';

ALTER TABLE applications
  ADD COLUMN IF NOT EXISTS correction_message TEXT AFTER status;

INSERT INTO users (full_name, email, password_hash, role, is_verified)
SELECT 'BJMP-CAR Admin', 'admin@bjmp.gov.ph', '$2y$10$//Cg7BXkUFfSyUQxlXVAtec79NkvO710pryzLFMJe9lnDtSWNXs42', 'admin', 1
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'admin@bjmp.gov.ph');

SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS documents_new (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  requirement_name VARCHAR(190) NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  stored_name VARCHAR(255) NOT NULL,
  mime_type VARCHAR(120) NOT NULL,
  file_size INT NOT NULL,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(user_id),
  CONSTRAINT documents_user_fk FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO documents_new (user_id, requirement_name, original_name, stored_name, mime_type, file_size, uploaded_at)
SELECT user_id, requirement_name, original_name, stored_name, mime_type, file_size, uploaded_at
FROM documents
WHERE user_id IS NOT NULL
  AND requirement_name IS NOT NULL
  AND original_name IS NOT NULL
  AND stored_name IS NOT NULL;

DROP TABLE IF EXISTS documents;
RENAME TABLE documents_new TO documents;

SET FOREIGN_KEY_CHECKS = 1;
