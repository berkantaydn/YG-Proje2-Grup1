<?php
/**
 * Staj için öğrenci yetkinlik boşlukları raporu — P2-12, FR-12.
 * Kullanım: bosluk-raporu.php?staj_id=1
 * Her beklenen yetkinlik için eksiği olan öğrenci sayısı ve listesi gösterilir.
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/eslestirme.php';

$stajId = eslestirme_id('staj_id');

$stajlar = [];
$staj = null;
$gruplar = [];
$uyarilar = [];
$hata = null;
$sorgulandi = isset($_GET['staj_id']);

try {
    $stajlar = eslestirme_stajlar();

    if ($sorgulandi) {
        if ($stajId === false) {
            $uyarilar[] = 'Geçersiz seçim. Listeden bir staj seçin.';
        } elseif ($stajId === null) {
            $uyarilar[] = 'Rapor için bir staj seçmelisiniz.';
        } else {
            $staj = eslestirme_staj_getir($stajId);
            if ($staj === null) {
                $uyarilar[] = 'Seçilen staj bulunamadı.';
            } else {
                $gruplar = staj_bosluk_raporu($stajId);
            }
        }
    }
} catch (PDOException $ex) {
    $hata = veritabani_hata_mesaji($ex);
}

sayfa_basi('Staj boşluk raporu');
echo eslestirme_stil();
?>
<h1>Staj boşluk raporu</h1>
<p>Seçilen stajın beklediği her yetkinlik için, bu beklentiyi karşılamayan öğrencileri toplu gösterir.</p>

<?php if ($hata): ?>
    <div class="mesaj hata"><?= e($hata) ?></div>
<?php endif; ?>

<form class="filtre" method="get" action="bosluk-raporu.php">
    <div class="satir-alan">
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
            <button class="dugme" type="submit">Raporu göster</button>
            <a class="dugme ikincil" href="bosluk-raporu.php">Temizle</a>
        </div>
    </div>
</form>

<?php foreach ($uyarilar as $u): ?>
    <div class="mesaj hata"><?= e($u) ?></div>
<?php endforeach; ?>

<?php if ($staj !== null): ?>
    <h2><?= e($staj['baslik']) ?> — <?= e($staj['firma_ad']) ?></h2>

    <?php if (count($gruplar) === 0): ?>
        <div class="mesaj hata">Bu staj için henüz beklenen yetkinlik tanımlanmamış; rapor oluşturulamıyor.</div>
    <?php else: ?>
        <div class="tablo"><table>
            <thead>
                <tr><th>Yetkinlik</th><th>Staj bekliyor (min.)</th><th>Eksiği olan öğrenci</th><th>Öğrenciler</th></tr>
            </thead>
            <tbody>
            <?php foreach ($gruplar as $g): ?>
                <tr>
                    <td><?= e($g['ad']) ?></td>
                    <td class="sayi"><?= (int)$g['min_duzey'] ?></td>
                    <td class="sayi"><?= (int)$g['eksik_sayisi'] ?></td>
                    <td>
                        <?php if ($g['eksik_sayisi'] === 0): ?>
                            <span class="not">Eksiği olan öğrenci yok.</span>
                        <?php else: ?>
                            <?php foreach ($g['eksikler'] as $e1): ?>
                                <div>
                                    <?= e($e1['ad_soyad']) ?> (<?= e($e1['ogrenci_no']) ?>)
                                    — <?= $e1['duzey'] === null ? 'kaydı yok' : 'düzey ' . (int)$e1['duzey'] ?>
                                    <?= durum_rozeti($e1['durum']) ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <p class="not">Eksik sayılanlar: yetkinlik kaydı hiç olmayan (bulunmayan) ve düzeyi stajın istediğinin altında kalan (yetersiz) öğrenciler.</p>
    <?php endif; ?>
<?php endif; ?>
<?php sayfa_sonu();
