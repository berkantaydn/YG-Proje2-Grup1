<?php
/**
 * Firma silme — P2-09, Issue #13 (Selin Özbay, PR #18).
 * Bu sayfanın ekranı yoktur: işi yapar, mesajı kaydeder ve listeye döner.
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/firma.php';

// Silme yalnızca POST ile yapılır (adres çubuğuna yazılarak silinemez, UY-16).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    yonlendir('firma.php');
}

$id = filter_var($_POST['firma_id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    mesaj_ayarla('hata', 'Geçersiz kayıt.');
    yonlendir('firma.php');
}

try {
    // Önce say, sonra sil: silindikten sonra kaç stajın gittiğini artık sayamayız.
    // Firma silinince stajları ve staj_yetkinlik kayıtları veri tabanınca silinir (CASCADE).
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
