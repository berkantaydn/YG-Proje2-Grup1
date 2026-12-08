<?php
/**
 * Öğrenci – staj yetkinlik boşluğu analizi — P2-12, FR-09.
 * Kullanım: eslestirme.php?ogrenci_id=1&staj_id=1
 * Salt okunur (GET) olduğu için adres paylaşılabilir.
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/eslestirme.php';

$ogrenciId = eslestirme_id('ogrenci_id');
$stajId    = eslestirme_id('staj_id');

$ogrenciler = $stajlar = [];
$ogrenci = $staj = null;
$satirlar = [];
$uyarilar = [];
$hata = null;
$sorgulandi = isset($_GET['ogrenci_id']) || isset($_GET['staj_id']);

try {
    $ogrenciler = eslestirme_ogrenciler();
    $stajlar    = eslestirme_stajlar();

    if ($sorgulandi) {
        if ($ogrenciId === false || $stajId === false) {
            $uyarilar[] = 'Geçersiz seçim. Listeden bir öğrenci ve bir staj seçin.';
        } elseif ($ogrenciId === null || $stajId === null) {
            $uyarilar[] = 'Karşılaştırma için hem öğrenci hem staj seçmelisiniz.';
        } else {
            $ogrenci = eslestirme_ogrenci_getir($ogrenciId);
            $staj    = eslestirme_staj_getir($stajId);
            if ($ogrenci === null) {
                $uyarilar[] = 'Seçilen öğrenci bulunamadı.';
            }
            if ($staj === null) {
                $uyarilar[] = 'Seçilen staj bulunamadı.';
            }
            if ($ogrenci !== null && $staj !== null) {
                $satirlar = bosluk_analizi($ogrenciId, $stajId);
            }
        }
    }
} catch (PDOException $ex) {
    $hata = veritabani_hata_mesaji($ex);
}

$sayilar = durum_sayilari($satirlar);

sayfa_basi('Öğrenci – staj eşleştirme');
echo eslestirme_stil();
?>
<h1>Öğrenci – staj eşleştirme</h1>
<p>Bir öğrencinin yetkinliklerini, seçilen stajın beklentileriyle karşılaştırır.
   Hangi yetkinliklerin karşılandığını, hangilerinin yetersiz kaldığını ve hangilerinin hiç bulunmadığını görürsünüz.</p>

<?php if ($hata): ?>
    <div class="mesaj hata"><?= e($hata) ?></div>
<?php endif; ?>

<form class="filtre" method="get" action="eslestirme.php">
    <div class="satir-alan">
        <div>
            <label for="ogrenci_id">Öğrenci</label>
            <select id="ogrenci_id" name="ogrenci_id">
                <option value="">— Öğrenci seçin —</option>
                <?php foreach ($ogrenciler as $o): ?>
                    <option value="<?= (int)$o['ogrenci_id'] ?>" <?= $ogrenciId === (int)$o['ogrenci_id'] ? 'selected' : '' ?>>
                        <?= e($o['ad'] . ' ' . $o['soyad'] . ' (' . $o['ogrenci_no'] . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="staj_id">Staj</label>
            <select id="staj_id" name="staj_id">
                <option value="">— Staj seçin —</option>
                <?php foreach ($stajlar as $s): ?>
                    <option value="<?= (int)$s['staj_id'] ?>" <?= $stajId === (int)$s['staj_id'] ? 'selected' : '' ?>>
                        <?= e($s['baslik'] . ' — ' . $s['firma_ad']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <button class="dugme" type="submit">Karşılaştır</button>
            <a class="dugme ikincil" href="eslestirme.php">Temizle</a>
        </div>
    </div>
</form>

<?php foreach ($uyarilar as $u): ?>
    <div class="mesaj hata"><?= e($u) ?></div>
<?php endforeach; ?>

<?php if ($ogrenci !== null && $staj !== null): ?>
    <h2><?= e($ogrenci['ad'] . ' ' . $ogrenci['soyad']) ?> ↔ <?= e($staj['baslik']) ?></h2>
    <p class="not"><?= e($staj['firma_ad']) ?> · Staj durumu: <?= $staj['durum'] === 'acik' ? 'Açık' : 'Kapalı' ?></p>

    <?php if (count($satirlar) === 0): ?>
        <div class="mesaj hata">Bu staj için henüz beklenen yetkinlik tanımlanmamış; karşılaştırma yapılamıyor.</div>
    <?php else: ?>
        <div class="ozet">
            <span><?= durum_rozeti('karsilanan') ?> <?= $sayilar['karsilanan'] ?></span>
            <span><?= durum_rozeti('yetersiz') ?> <?= $sayilar['yetersiz'] ?></span>
            <span><?= durum_rozeti('bulunmayan') ?> <?= $sayilar['bulunmayan'] ?></span>
        </div>
        <div class="tablo"><table>
            <thead>
                <tr><th>Yetkinlik</th><th>Kategori</th><th>Staj bekliyor (min.)</th><th>Öğrencinin düzeyi</th><th>Düzey hattı</th><th>Durum</th></tr>
            </thead>
            <tbody>
            <?php foreach ($satirlar as $s): ?>
                <tr>
                    <td><?= e($s['ad']) ?></td>
                    <td><?= e($s['kategori']) ?></td>
                    <td class="sayi"><?= (int)$s['min_duzey'] ?></td>
                    <td class="sayi"><?= $s['ogrenci_duzey'] === null ? '—' : (int)$s['ogrenci_duzey'] ?></td>
                    <?php /* Düzey hattı (src/layout.php): öğrencinin düzeyi dolu, stajın beklediği
                             düzey halkalı durak; aradaki eksik renkli halka. Sayılar solda ayrıca yazılıdır. */ ?>
                    <td><?= duzey_hatti($s['ogrenci_duzey'] === null ? null : (int)$s['ogrenci_duzey'], (int)$s['min_duzey'], $s['durum']) ?></td>
                    <td><?= durum_rozeti($s['durum']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <p class="not">Karşılanan: öğrencinin düzeyi stajın istediği düzeye eşit veya yüksek. Yetersiz: kaydı var ama düzeyi düşük.
           Bulunmayan: öğrencide bu yetkinlik hiç kayıtlı değil. Düzeyler 1–5 arasındadır.
           Düzey hattında dolu duraklar öğrencinin düzeyini, halkalı durak stajın beklediği düzeyi gösterir.</p>
    <?php endif; ?>
<?php endif; ?>
<?php sayfa_sonu();
