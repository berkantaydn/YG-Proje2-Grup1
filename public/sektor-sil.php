<?php
/**
 * Sektör silme — P2-10, Issue #29.
 * Firması olan sektör silinmez (RESTRICT); kullanıcıya nedeni ve ne yapacağı söylenir.
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/sektor.php';

// Silme yalnızca POST ile yapılır (adres çubuğuna yazılarak silinemez).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    yonlendir('sektor.php');
}

$id = filter_var($_POST['sektor_id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    mesaj_ayarla('hata', 'Geçersiz kayıt.');
    yonlendir('sektor.php');
}

$restrict_mesaji = fn(int $n) =>
    "Bu sektöre bağlı {$n} firma olduğu için silinemez. "
    . 'Önce bu firmaları başka bir sektöre taşıyın veya silin.';

try {
    $firma_sayisi = sektor_firma_sayisi($id);
    if ($firma_sayisi > 0) {
        mesaj_ayarla('hata', $restrict_mesaji($firma_sayisi));
    } elseif (sektor_sil($id)) {
        mesaj_ayarla('basari', 'Sektör silindi.');
    } else {
        mesaj_ayarla('hata', 'Silinecek kayıt bulunamadı.');
    }
} catch (PDOException $ex) {
    // Kontrolden sonra başka biri firma eklediyse veritabanı kısıtı (1451) yakalar.
    if ((int)($ex->errorInfo[1] ?? 0) === 1451) {
        mesaj_ayarla('hata', $restrict_mesaji(max(1, sektor_firma_sayisi($id))));
    } else {
        mesaj_ayarla('hata', veritabani_hata_mesaji($ex));
    }
}
yonlendir('sektor.php');
