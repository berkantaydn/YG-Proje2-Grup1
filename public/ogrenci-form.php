<?php
/**
 * Öğrenci ekleme / düzenleme — P2-10, Issue #29.
 * ?id=3 ile açılırsa düzenleme, yoksa yeni kayıt.
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/ogrenci.php';

$id = filter_var($_GET['id'] ?? $_POST['ogrenci_id'] ?? '', FILTER_VALIDATE_INT);
$duzenleme = ($id !== false && $id > 0);

$alanlar = ['ogrenci_no', 'ad', 'soyad', 'email', 'bolum', 'sinif'];
$degerler = array_fill_keys($alanlar, '');
$hatalar = [];

try {
    // Düzenlenecek kayıt hâlâ var mı? (Başka sekmede silinmiş olabilir.)
    if ($duzenleme) {
        $kayit = ogrenci_getir($id);
        if ($kayit === null) {
            mesaj_ayarla('hata', 'Öğrenci kaydı bulunamadı; silinmiş olabilir.');
            yonlendir('ogrenci.php');
        }
        foreach ($alanlar as $a) {
            $degerler[$a] = (string)($kayit[$a] ?? '');
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        foreach ($alanlar as $a) {
            $degerler[$a] = trim((string)($_POST[$a] ?? ''));
        }
        [$temiz, $hatalar] = ogrenci_dogrula($_POST);

        // Biçim doğruysa numara ve e-posta tekrarını önceden denetle (iki hata birlikte gösterilebilsin).
        if (count($hatalar) === 0) {
            $hatalar = ogrenci_tekrar_denetle($temiz, $duzenleme ? $id : null);
        }

        if (count($hatalar) === 0) {
            if ($duzenleme) {
                ogrenci_guncelle($id, $temiz);
                mesaj_ayarla('basari', 'Öğrenci güncellendi.');
            } else {
                ogrenci_ekle($temiz);
                mesaj_ayarla('basari', 'Öğrenci eklendi.');
            }
            yonlendir('ogrenci.php');
        }
    }
} catch (PDOException $ex) {
    // Ön denetimden sonra aynı anda başka biri aynı numara/e-postayı kaydettiyse UNIQUE (1062) yakalar.
    if ((int)($ex->errorInfo[1] ?? 0) === 1062) {
        $detay = (string)($ex->errorInfo[2] ?? '');
        $hatalar[] = str_contains($detay, 'uq_ogrenci_email')
            ? "\"{$degerler['email']}\" e-posta adresi başka bir öğrencide kayıtlı. Farklı bir adres girin."
            : "\"{$degerler['ogrenci_no']}\" numaralı bir öğrenci zaten var. Farklı bir numara girin.";
    } else {
        $hatalar[] = veritabani_hata_mesaji($ex);
    }
}

sayfa_basi($duzenleme ? 'Öğrenci düzenle' : 'Yeni öğrenci');
?>
<h1><?= $duzenleme ? 'Öğrenci düzenle' : 'Yeni öğrenci' ?></h1>

<p class="not">Bu projede yalnızca <strong>sentetik (kurgusal)</strong> veri kullanılır. Gerçek bir kişinin adını, numarasını veya e-posta adresini girmeyin.</p>

<?php if (count($hatalar) > 0): ?>
    <div class="mesaj hata">
        <?php foreach ($hatalar as $h): ?>
            <div><?= e($h) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" action="ogrenci-form.php<?= $duzenleme ? '?id=' . (int)$id : '' ?>">
    <?php if ($duzenleme): ?>
        <input type="hidden" name="ogrenci_id" value="<?= (int)$id ?>">
    <?php endif; ?>

    <label for="ogrenci_no">Öğrenci numarası * (ör. S0010)</label>
    <input type="text" id="ogrenci_no" name="ogrenci_no" maxlength="20" value="<?= e($degerler['ogrenci_no']) ?>">

    <label for="ad">Ad *</label>
    <input type="text" id="ad" name="ad" maxlength="50" value="<?= e($degerler['ad']) ?>">

    <label for="soyad">Soyad *</label>
    <input type="text" id="soyad" name="soyad" maxlength="50" value="<?= e($degerler['soyad']) ?>">

    <label for="email">E-posta * (ör. ad.soyad@example.com)</label>
    <input type="email" id="email" name="email" maxlength="100" value="<?= e($degerler['email']) ?>">

    <label for="bolum">Bölüm</label>
    <input type="text" id="bolum" name="bolum" maxlength="100" value="<?= e($degerler['bolum']) ?>">

    <label for="sinif">Sınıf (1–6)</label>
    <input type="number" id="sinif" name="sinif" min="1" max="6" step="1" value="<?= e($degerler['sinif']) ?>">

    <p>
        <button class="dugme" type="submit">Kaydet</button>
        <a class="dugme ikincil" href="ogrenci.php">İptal</a>
    </p>
</form>
<?php sayfa_sonu();
