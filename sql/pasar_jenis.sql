ALTER TABLE `pasar`
  ADD COLUMN `jenis` enum('tradisional','modern') NOT NULL DEFAULT 'tradisional' AFTER `nama_pasar`;
