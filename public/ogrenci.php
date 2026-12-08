<?php
/**
 * Öğrenci listesi — P2-10, Issue #29.
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/ogrenci.php';

$liste = [];
$hata = null;
try {
    $liste = ogrenci_listele();
} catch (PDOException $ex) {
    $hata = veritabani_hata_mesaji($ex);
}

// Eşleştirme ekranı varsa (P2-12) her öğrenciye kısayol verilir.
$eslestirme_var = is_file(__DIR__ . '/eslestirme.php');

sayfa_basi('Öğrenciler');
?>
<h1>Öğrenciler</h1>
<p><a class="dugme" href="ogrenci-form.php">+ Yeni öğrenci</a></p>

<?php if ($hata): ?>
    <div class="mesaj hata"><?= e($hata) ?></div>
<?php elseif (count($liste) === 0): ?>
    <p>Henüz öğrenci kaydı yok.</p>
<?php else: ?>
    <div class="tablo"><table>
        <thead>
            <tr>
                <th>Numara</th><th>Ad soyad</th><th>E-posta</th><th>Bölüm</th><th>Sınıf</th><th>Yetkinlik</th><th>İşlem</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($liste as $o): ?>
            <?php
            $ad_soyad = $o['ad'] . ' ' . $o['soyad'];
            $yetkinlik_sayisi = (int)$o['yetkinlik_sayisi'];
            $onay = $yetkinlik_sayisi > 0
                ? "\"{$ad_soyad}\" ve {$yetkinlik_sayisi} yetkinlik kaydı silinecek. Emin misiniz?"
                : "\"{$ad_soyad}\" silinecek. Emin misiniz?";
            ?>
            <tr>
                <td><?= e($o['ogrenci_no']) ?></td>
                <td><?= e($ad_soyad) ?></td>
                <td><?= e($o['email']) ?></td>
                <td><?= e($o['bolum'] ?? '—') ?></td>
                <td><?= $o['sinif'] === null ? '—' : (int)$o['sinif'] ?></td>
                <td><?= $yetkinlik_sayisi ?></td>
                <td>
                    <a class="dugme ikincil" href="ogrenci-form.php?id=<?= (int)$o['ogrenci_id'] ?>">Düzenle</a>
                    <form class="satir" method="post" action="ogrenci-sil.php"
                          onsubmit="return confirm(<?= e(json_encode($onay, JSON_UNESCAPED_UNICODE)) ?>);">
                        <input type="hidden" name="ogrenci_id" value="<?= (int)$o['ogrenci_id'] ?>">
                        <button class="dugme tehlike" type="submit">Sil</button>
                    </form>
                    <?php if ($eslestirme_var): ?>
                        <a class="dugme ikincil" href="eslestirme.php?ogrenci_id=<?= (int)$o['ogrenci_id'] ?>">Eşleştir</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
<?php endif; ?>
<?php sayfa_sonu();
