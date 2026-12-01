<?php
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/firma.php';

// Silme yalnızca POST ile yapılır (adres çubuğuna yazılarak silinemez).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    yonlendir('firma.php');
}

$id = filter_var($_POST['firma_id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    mesaj_ayarla('hata', 'Geçersiz kayıt.');
    yonlendir('firma.php');
}

try {
    $staj_sayisi = firma_staj_sayisi($id);
    if (firma_sil($id)) {
        mesaj_ayarla('basari', $staj_sayisi > 0
            ? "Firma ve bağlı {$staj_sayisi} staj silindi."
            : 'Firma silindi.');
    } else {
        mesaj_ayarla('hata', 'Silinecek kayıt bulunamadı.');
    }
} catch (PDOException $ex) {
    mesaj_ayarla('hata', veritabani_hata_mesaji($ex));
}
yonlendir('firma.php');
