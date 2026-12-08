<?php
/**
 * Öğrenci silme — P2-10, Issue #29.
 * Öğrencinin yetkinlik kayıtları da silinir (ogrenci_yetkinlik, ON DELETE CASCADE).
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/ogrenci.php';

// Silme yalnızca POST ile yapılır (adres çubuğuna yazılarak silinemez).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    yonlendir('ogrenci.php');
}

$id = filter_var($_POST['ogrenci_id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    mesaj_ayarla('hata', 'Geçersiz kayıt.');
    yonlendir('ogrenci.php');
}

try {
    $yetkinlik_sayisi = ogrenci_yetkinlik_sayisi($id);
    if (ogrenci_sil($id)) {
        mesaj_ayarla('basari', $yetkinlik_sayisi > 0
            ? "Öğrenci ve {$yetkinlik_sayisi} yetkinlik kaydı silindi."
            : 'Öğrenci silindi.');
    } else {
        mesaj_ayarla('hata', 'Silinecek kayıt bulunamadı.');
    }
} catch (PDOException $ex) {
    mesaj_ayarla('hata', veritabani_hata_mesaji($ex));
}
yonlendir('ogrenci.php');
