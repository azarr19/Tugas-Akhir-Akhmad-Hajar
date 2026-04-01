-- Tambahan kolom untuk fitur "Kartu Pelajar" + pengiriman email
-- Target tabel: siswa

ALTER TABLE siswa
  ADD COLUMN email VARCHAR(150) NULL AFTER jenis_kelamin,
  ADD COLUMN card_file VARCHAR(255) NULL AFTER email,
  ADD COLUMN card_generated_at DATETIME NULL AFTER card_file,
  ADD COLUMN card_sent_at DATETIME NULL AFTER card_generated_at;

