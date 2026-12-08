<?php
/**
 * Firma listesi — P2-09, Issue #13 (Selin Özbay, PR #18).
 * Her firmanın sektörü, şehri, web sitesi ve bağlı staj sayısı gösterilir.
 * Silme onay penceresi bağlı staj sayısını söyler; çünkü firma silinince
 * stajları ve onların yetkinlik beklentileri de silinir (ON DELETE CASCADE, AC-06.4).
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/firma.php';

$liste = [];
$hata = null;
try {
    $liste = firma_listele();
} catch (PDOException $ex) {
    $hata = veritabani_hata_mesaji($ex);
}

sayfa_basi('Firmalar');
?>
<h1>Firmalar</h1>
<p><a class="dugme" href="firma-form.php">+ Yeni firma</a></p>

<?php if ($hata): ?>
    <div class="mesaj hata"><?= e($hata) ?></div>
<?php elseif (count($liste) === 0): ?>
    <p>Henüz firma kaydı yok.</p>
<?php else: ?>
    <div class="tablo"><table>
        <thead>
            <tr>
                <th>Firma</th><th>Sektör</th><th>Şehir</th><th>Web sitesi</th><th>Staj</th><th>İşlem</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($liste as $f): ?>
            <?php
            // Onay penceresinin metni: stajı olan firmada kaç stajın da silineceği yazılır.
            $staj_sayisi = (int)$f['staj_sayisi'];
            $onay = $staj_sayisi > 0
                ? "\"{$f['ad']}\" firmasına bağlı {$staj_sayisi} staj ve bu stajların yetkinlik beklentileri de silinecek. Emin misiniz?"
                : "\"{$f['ad']}\" firması silinecek. Emin misiniz?";
            ?>
            <tr>
                <td><?= e($f['ad']) ?></td>
                <td><?= e($f['sektor_ad']) ?></td>
                <td><?= e($f['sehir'] ?? '—') ?></td>
                <td>
                    <?php /* Yalnızca http(s) adresi bağlantı olur; "javascript:..." gibi bir değer
                             tıklanınca betik çalıştırabilirdi, o yüzden düz metin yazılır (XSS önlemi).
                             rel="noopener noreferrer": açılan site bu sekmeye erişemez. */ ?>
                    <?php if ($f['web_sitesi'] !== null && preg_match('~^https?://~i', $f['web_sitesi'])): ?>
                        <a href="<?= e($f['web_sitesi']) ?>" target="_blank" rel="noopener noreferrer"><?= e($f['web_sitesi']) ?></a>
                    <?php else: ?>
                        <?= e($f['web_sitesi'] ?? '—') ?>
                    <?php endif; ?>
                </td>
                <td><?= $staj_sayisi ?></td>
                <td>
                    <a class="dugme ikincil" href="firma-form.php?id=<?= (int)$f['firma_id'] ?>">Düzenle</a>
                    <?php /* Silme bir bağlantı (GET) değil, POST formudur: adres çubuğuna yazarak ya da
                             bir bağlantıya tıklatarak kayıt silinemez (UY-16).
                             json_encode + e(): firma adındaki tırnak işaretleri onay penceresinin
                             JavaScript metnini bozamaz. */ ?>
                    <form class="satir" method="post" action="firma-sil.php"
                          onsubmit="return confirm(<?= e(json_encode($onay, JSON_UNESCAPED_UNICODE)) ?>);">
                        <input type="hidden" name="firma_id" value="<?= (int)$f['firma_id'] ?>">
                        <button class="dugme tehlike" type="submit">Sil</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
<?php endif; ?>
<?php sayfa_sonu();
