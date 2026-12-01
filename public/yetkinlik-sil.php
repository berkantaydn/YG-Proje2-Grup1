<?php
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/yetkinlik.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    yonlendir('yetkinlik.php');
    exit;
}

$id = filter_var(
    $_POST['yetkinlik_id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($id === false || $id < 1) {
    mesaj_ayarla('hata', 'Geçersiz yetkinlik kimliği.');
    yonlendir('yetkinlik.php');
    exit;
}

try {
    if (yetkinlik_sil($id)) {
        mesaj_ayarla('basari', 'Yetkinlik silindi.');
    } else {
        mesaj_ayarla('hata', 'Yetkinlik kaydı bulunamadı.');
    }
} catch (PDOException $ex) {
    if ((int)($ex->errorInfo[1] ?? 0) === 1451) {
        mesaj_ayarla(
            'hata',
            'Bu yetkinlik öğrenci veya staj kayıtlarında kullanıldığı için silinemez.'
        );
    } else {
        mesaj_ayarla('hata', veritabani_hata_mesaji($ex));
    }
}

yonlendir('yetkinlik.php');