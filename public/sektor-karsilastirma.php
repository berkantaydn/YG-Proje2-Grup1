<?php
/**
 * Öğrenci – sektör yetkinlik karşılaştırması — P2-12, FR-13.
 * Kullanım: sektor-karsilastirma.php?ogrenci_id=1&sektor_id=1
 * Sektör beklentisi: o yetkinlik için sektördeki stajların en yüksek minimum düzeyi.
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/eslestirme.php';

$ogrenciId = eslestirme_id('ogrenci_id');
$sektorId  = eslestirme_id('sektor_id');

$ogrenciler = $sektorler = [];
$ogrenci = $sektor = null;
$satirlar = [];
$uyarilar = [];
$hata = null;
$sorgulandi = isset($_GET['ogrenci_id']) || isset($_GET['sektor_id']);

try {
    $ogrenciler = eslestirme_ogrenciler();
    $sektorler  = eslestirme_sektorler();

    if ($sorgulandi) {
        if ($ogrenciId === false || $sektorId === false) {
            $uyarilar[] = 'Geçersiz seçim. Listeden bir öğrenci ve bir sektör seçin.';
        } elseif ($ogrenciId === null || $sektorId === null) {
            $uyarilar[] = 'Karşılaştırma için hem öğrenci hem sektör seçmelisiniz.';
        } else {
            $ogrenci = eslestirme_ogrenci_getir($ogrenciId);
            $sektor  = eslestirme_sektor_getir($sektorId);
            if ($ogrenci === null) {
                $uyarilar[] = 'Seçilen öğrenci bulunamadı.';
            }
            if ($sektor === null) {
                $uyarilar[] = 'Seçilen sektör bulunamadı.';
            }
            if ($ogrenci !== null && $sektor !== null) {
                $satirlar = sektor_karsilastirma($ogrenciId, $sektorId);
            }
        }
    }
} catch (PDOException $ex) {
    $hata = veritabani_hata_mesaji($ex);
}

$sayilar = durum_sayilari($satirlar);

sayfa_basi('Öğrenci – sektör karşılaştırma');
echo eslestirme_stil();
?>
<h1>Öğrenci – sektör karşılaştırma</h1>
<p>Bir öğrencinin yetkinliklerini, seçilen sektördeki staj pozisyonlarının toplu beklentisiyle karşılaştırır.
   Sektör beklentisi, her yetkinlik için sektördeki stajların istediği <strong>en yüksek</strong> minimum düzeydir.</p>

<?php if ($hata): ?>
    <div class="mesaj hata"><?= e($hata) ?></div>
<?php endif; ?>

<form class="filtre" method="get" action="sektor-karsilastirma.php">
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
            <label for="sektor_id">Sektör</label>
            <select id="sektor_id" name="sektor_id">
                <option value="">— Sektör seçin —</option>
                <?php foreach ($sektorler as $k): ?>
                    <option value="<?= (int)$k['sektor_id'] ?>" <?= $sektorId === (int)$k['sektor_id'] ? 'selected' : '' ?>>
                        <?= e($k['ad']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <button class="dugme" type="submit">Karşılaştır</button>
            <a class="dugme ikincil" href="sektor-karsilastirma.php">Temizle</a>
        </div>
    </div>
</form>

<?php foreach ($uyarilar as $u): ?>
    <div class="mesaj hata"><?= e($u) ?></div>
<?php endforeach; ?>

<?php if ($ogrenci !== null && $sektor !== null): ?>
    <h2><?= e($ogrenci['ad'] . ' ' . $ogrenci['soyad']) ?> ↔ <?= e($sektor['ad']) ?> sektörü</h2>

    <?php if (count($satirlar) === 0): ?>
        <div class="mesaj hata">Bu sektörde henüz staj ya da beklenen yetkinlik tanımlanmamış; karşılaştırma yapılamıyor.</div>
    <?php else: ?>
        <div class="ozet">
            <span><?= durum_rozeti('karsilanan') ?> <?= $sayilar['karsilanan'] ?></span>
            <span><?= durum_rozeti('yetersiz') ?> <?= $sayilar['yetersiz'] ?></span>
            <span><?= durum_rozeti('bulunmayan') ?> <?= $sayilar['bulunmayan'] ?></span>
        </div>
        <div class="tablo"><table>
            <thead>
                <tr>
                    <th>Yetkinlik</th><th>Kategori</th><th>İsteyen staj sayısı</th>
                    <th>Sektör beklentisi (en yüksek min.)</th><th>Öğrencinin düzeyi</th><th>Düzey hattı</th><th>Durum</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($satirlar as $s): ?>
                <tr>
                    <td><?= e($s['ad']) ?></td>
                    <td><?= e($s['kategori']) ?></td>
                    <td class="sayi"><?= (int)$s['talep'] ?></td>
                    <td class="sayi"><?= (int)$s['beklenti'] ?></td>
                    <td class="sayi"><?= $s['ogrenci_duzey'] === null ? '—' : (int)$s['ogrenci_duzey'] ?></td>
                    <?php /* Düzey hattı: halkalı durak burada sektör beklentisidir (sektördeki en yüksek minimum düzey). */ ?>
                    <td><?= duzey_hatti($s['ogrenci_duzey'] === null ? null : (int)$s['ogrenci_duzey'], (int)$s['beklenti'], $s['durum']) ?></td>
                    <td><?= durum_rozeti($s['durum']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <p class="not">Hesaba sektördeki açık ve kapalı bütün stajlar dahildir. Sıralama: en çok istenen yetkinlik önce, eşitlikte ada göre.</p>
    <?php endif; ?>
<?php endif; ?>
<?php sayfa_sonu();
