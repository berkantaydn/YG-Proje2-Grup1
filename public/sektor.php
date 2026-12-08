<?php
/**
 * Sektör listesi — P2-10, Issue #29.
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/sektor.php';

$liste = [];
$hata = null;
try {
    $liste = sektor_listele();
} catch (PDOException $ex) {
    $hata = veritabani_hata_mesaji($ex);
}

// Sektör karşılaştırma ekranı varsa (P2-12) her satıra kısayol verilir.
$karsilastirma_var = is_file(__DIR__ . '/sektor-karsilastirma.php');

sayfa_basi('Sektörler');
?>
<h1>Sektörler</h1>
<p><a class="dugme" href="sektor-form.php">+ Yeni sektör</a></p>

<?php if ($hata): ?>
    <div class="mesaj hata"><?= e($hata) ?></div>
<?php elseif (count($liste) === 0): ?>
    <p>Henüz sektör kaydı yok.</p>
<?php else: ?>
    <div class="tablo"><table>
        <thead>
            <tr><th>Sektör</th><th>Açıklama</th><th>Firma</th><th>İşlem</th></tr>
        </thead>
        <tbody>
        <?php foreach ($liste as $s): ?>
            <?php
            $firma_sayisi = (int)$s['firma_sayisi'];
            // Firması olan sektörde onay sorulmaz: silme sayfası nedenini açıklayan mesajla geri döner.
            $onay = $firma_sayisi > 0
                ? 'true'
                : 'confirm(' . json_encode("\"{$s['ad']}\" sektörü silinecek. Emin misiniz?", JSON_UNESCAPED_UNICODE) . ')';
            ?>
            <tr>
                <td><?= e($s['ad']) ?></td>
                <td><?= e($s['aciklama'] ?? '—') ?></td>
                <td><?= $firma_sayisi ?></td>
                <td>
                    <a class="dugme ikincil" href="sektor-form.php?id=<?= (int)$s['sektor_id'] ?>">Düzenle</a>
                    <form class="satir" method="post" action="sektor-sil.php"
                          onsubmit="return <?= e($onay) ?>;">
                        <input type="hidden" name="sektor_id" value="<?= (int)$s['sektor_id'] ?>">
                        <button class="dugme tehlike" type="submit">Sil</button>
                    </form>
                    <?php if ($karsilastirma_var): ?>
                        <a class="dugme ikincil" href="sektor-karsilastirma.php?sektor_id=<?= (int)$s['sektor_id'] ?>">Karşılaştır</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
<?php endif; ?>
<?php sayfa_sonu();
