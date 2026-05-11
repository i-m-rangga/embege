-- ============================================================
-- MIGRASI BAHAN BAKU LAMA -> INVENTORY ITEMS BARU
-- ============================================================
-- Pastikan Anda sudah menjalankan SQL dump lama Anda 
-- (CREATE TABLE bahan_baku & INSERT INTO bahan_baku) 
-- di dalam database `mbg_hub` sebelum menjalankan script ini.
-- ============================================================

USE `mbg_hub`;

-- Hapus data seed lama di inventory_items (15 item dummy)
TRUNCATE TABLE `inventory_items`;

-- Insert 990 data dari tabel bahan_baku ke inventory_items
INSERT INTO `inventory_items`
    (`sku`, `name`, `category`, `supplier`, `stock`, `reorder_point`, `unit_price`, `currency`, `status`, `created_at`, `updated_at`)
SELECT
    -- Generate SKU: BAH-XXXX
    CONCAT('BAH-', LPAD(b.id_bahan, 4, '0')) AS `sku`,

    -- Name from old data
    b.nama_bahan AS `name`,

    -- Auto-categorize based on name
    CASE
        WHEN b.nama_bahan REGEXP 'Ikan|Tuna|Sarden|Udang' THEN 'Protein Hewani'
        WHEN b.nama_bahan REGEXP 'Telur' THEN 'Protein Hewani'
        WHEN b.nama_bahan REGEXP 'Ayam|Sapi|Bebek|Angsa|Kalkun|Puyuh' THEN 'Protein Hewani'
        WHEN b.nama_bahan REGEXP 'Tempe|Tahu|Kacang|Dadih' THEN 'Protein Nabati'
        WHEN b.nama_bahan REGEXP 'Bayam|Wortel|Kubis|Brokoli|Kangkung|Selada|Tomat|Paprika|Timun|Terung|Asparagus|Jamur|Kembang kol|Kentang|Ubi|Labu' THEN 'Sayur & Buah'
        WHEN b.nama_bahan REGEXP 'Apel|Pisang|Mangga|Jeruk|Anggur|Semangka|Melon|Pepaya|Stroberi|Kiwi|Pir|Persik|Aprikot|Delima|Nanas|Ceri|Blueberry|Oranye|Kelapa|Kapur|Prem' THEN 'Sayur & Buah'
        WHEN b.nama_bahan REGEXP 'Beras|Nasi|Tepung|Roti|Biskuit' THEN 'Bahan Pokok'
        WHEN b.nama_bahan REGEXP 'Minyak|Garam|Gula|Kecap|Bumbu|Mentega|Bawang' THEN 'Bumbu & Minyak'
        WHEN b.nama_bahan REGEXP 'Susu|Keju|Yogurt|Krim' THEN 'Susu & Olahan'
        WHEN b.nama_bahan REGEXP 'Teh|Kopi' THEN 'Minuman'
        ELSE 'Lainnya'
    END AS `category`,

    -- Auto-assign supplier based on category
    CASE
        WHEN b.nama_bahan REGEXP 'Ikan|Tuna|Sarden|Udang' THEN 'Koperasi Nelayan Jaya'
        WHEN b.nama_bahan REGEXP 'Telur|Ayam|Bebek|Angsa|Kalkun|Puyuh' THEN 'CV Ternak Sehat'
        WHEN b.nama_bahan REGEXP 'Tempe|Tahu|Kacang|Dadih' THEN 'UD Tempe Murni'
        WHEN b.nama_bahan REGEXP 'Bayam|Wortel|Kubis|Brokoli|Selada|Tomat|Paprika|Timun|Terung|Asparagus|Jamur|Kembang kol|Kentang|Ubi|Labu' THEN 'Tani Segar Group'
        WHEN b.nama_bahan REGEXP 'Apel|Pisang|Mangga|Jeruk|Anggur|Semangka|Pepaya|Stroberi|Kiwi|Pir|Persik|Aprikot|Delima|Nanas|Ceri|Blueberry|Oranye|Kelapa|Kapur|Prem' THEN 'Kebun Buah Sejahtera'
        WHEN b.nama_bahan REGEXP 'Beras|Nasi' THEN 'PT Padi Nusantara'
        WHEN b.nama_bahan REGEXP 'Tepung' THEN 'PT Bogasari'
        WHEN b.nama_bahan REGEXP 'Roti|Biskuit' THEN 'CV Roti Nusantara'
        WHEN b.nama_bahan REGEXP 'Minyak' THEN 'PT Sinar Mas'
        WHEN b.nama_bahan REGEXP 'Gula' THEN 'PT Gula Nusantara'
        WHEN b.nama_bahan REGEXP 'Bawang|Mentega|Garam' THEN 'CV Bumbu Dapur'
        WHEN b.nama_bahan REGEXP 'Susu|Keju|Yogurt|Krim' THEN 'PT Frisian Flag'
        WHEN b.nama_bahan REGEXP 'Teh|Kopi' THEN 'PT Sariwangi'
        ELSE 'Supplier Umum'
    END AS `supplier`,

    -- Stock from old data (converted to integer)
    CAST(b.stok_sekarang AS UNSIGNED) AS `stock`,

    -- Reorder point = ~30% of stock, minimum 10
    GREATEST(10, ROUND(b.stok_sekarang * 0.3)) AS `reorder_point`,

    -- Unit price based on category (realistic IDR range)
    CASE
        WHEN b.nama_bahan REGEXP 'Ikan|Tuna|Sarden' THEN ROUND(20000 + RAND() * 30000, -3)
        WHEN b.nama_bahan REGEXP 'Telur' THEN ROUND(2000 + RAND() * 3000, -3)
        WHEN b.nama_bahan REGEXP 'Keju' THEN ROUND(30000 + RAND() * 50000, -3)
        WHEN b.nama_bahan REGEXP 'Beras|Nasi' THEN ROUND(12000 + RAND() * 8000, -3)
        WHEN b.nama_bahan REGEXP 'Tepung' THEN ROUND(8000 + RAND() * 7000, -3)
        WHEN b.nama_bahan REGEXP 'Minyak' THEN ROUND(15000 + RAND() * 15000, -3)
        WHEN b.nama_bahan REGEXP 'Susu|Yogurt|Krim' THEN ROUND(10000 + RAND() * 20000, -3)
        WHEN b.nama_bahan REGEXP 'Roti|Biskuit' THEN ROUND(5000 + RAND() * 10000, -3)
        WHEN b.nama_bahan REGEXP 'Kopi|Teh' THEN ROUND(15000 + RAND() * 35000, -3)
        WHEN b.nama_bahan REGEXP 'Gula' THEN ROUND(12000 + RAND() * 5000, -3)
        ELSE ROUND(5000 + RAND() * 20000, -3)
    END AS `unit_price`,

    'IDR' AS `currency`,

    -- Status based on stock level
    CASE
        WHEN b.stok_sekarang <= 15 THEN 'backordered'
        WHEN b.stok_sekarang = 0 THEN 'discontinued'
        ELSE 'active'
    END AS `status`,

    NOW() AS `created_at`,
    NOW() AS `updated_at`

FROM `bahan_baku` b
ORDER BY b.id_bahan;

-- Matikan foreign key checks sementara agar bisa menghapus tabel lama
SET FOREIGN_KEY_CHECKS = 0;

-- Hapus tabel-tabel bawaan dari database lama karena sudah selesai dipindahkan
DROP TABLE IF EXISTS `komposisi_resep`;
DROP TABLE IF EXISTS `nutrisi_bahan`;
DROP TABLE IF EXISTS `resep_menu`;
DROP TABLE IF EXISTS `bahan_baku`;

-- Nyalakan kembali foreign key checks
SET FOREIGN_KEY_CHECKS = 1;
