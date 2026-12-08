<?php
/**
 * Öğrencinin yetkinliklerini yönetir — FR-02.
 * Kullanım: ogrenci-yetkinlik.php?ogrenci_id=1
 * Sözlükten yetkinlik ata / düzeyi (1–5) güncelle / atamayı kaldır. Değişiklikler POST ile
 * yapılır; ardından sayfa yeniden açılır (yenileyince işlem tekrarlanmaz).
 */
require_once __DIR__ . '/../src/layout.php';
require_once __DIR__ . '/../src/hata.php';
require_once __DIR__ . '/../src/eslestirme.php';
require_once __DIR__ . '/../src/yetkinlik_atama.php';

$ogrenciId = atama_id($_GET['ogrenci_id'] ?? $_POST['ogrenci_id'] ?? '');
$hedef = $ogrenciId !== null ? 'ogrenci-yetkinlik.php?ogrenci_id=' . $ogrenciId : 'ogrenci-yetkinlik.php';

/* ---- POST: değişiklik işlemleri ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $islem = (string)($_POST['islem'] ?? '');
    $yid   = atama_id($_POST['yetkinlik_id'] ?? '');

    if ($ogrenciId === null) {
        mesaj_ayarla('hata', 'Geçersiz kayıt.');
        yonlendir('ogrenci-yetkinlik.php');
    }

    try {
        if (eslestirme_ogrenci_getir($ogrenciId) === null) {
            mesaj_ayarla('hata', 'Öğrenci kaydı bulunamadı.');
            yonlendir('ogrenci-yetkinlik.php');
        }

        if ($yid === null || !in_array($islem, ['ekle', 'guncelle', 'kaldir'], true)) {
            mesaj_ayarla('hata', $islem === 'ekle' ? 'Atamak için bir yetkinlik seçmelisiniz.' : 'Geçersiz işlem.');
        } elseif ($islem === 'kaldir') {
            if (ogrenci_yetkinlik_kaldir($ogrenciId, $yid)) {
                mesaj_ayarla('basari', 'Yetkinlik ataması kaldırıldı.');
            } else {
                mesaj_ayarla('hata', 'Kaldırılacak kayıt bulunamadı.');
            }
        } else {
            [$duzey, $duzeyHata] = atama_duzey_dogrula($_POST['duzey'] ?? '');
            if ($duzeyHata !== null) {
                mesaj_ayarla('hata', $duzeyHata);
            } elseif ($islem === 'ekle') {
                ogrenci_yetkinlik_ekle($ogrenciId, $yid, $duzey);
                mesaj_ayarla('basari', 'Yetkinlik öğrenciye atandı.');
            } else {
                if (ogrenci_yetkinlik_guncelle($ogrenciId, $yid, $duzey)) {
                    mesaj_ayarla('basari', 'Düzey güncellendi.');
                } else {
                    mesaj_ayarla('hata', 'Güncellenecek kayıt bulunamadı.');
                }
            }
        }
    } catch (PDOException $ex) {
        mesaj_ayarla('hata', atama_hata_mesaji($ex));
    }
    yonlendir($hedef);
}

/* ---- GET: sayfayı göster ---- */
$ogrenciler = [];
$ogrenci = null;
$mevcut = $eklenebilir = [];
$hata = null;
try {
    $ogrenciler = eslestirme_ogrenciler();
    if ($ogrenciId !== null) {
        $ogrenci = eslestirme_ogrenci_getir($ogrenciId);
        if ($ogrenci === null) {
            mesaj_ayarla('hata', 'Öğrenci kaydı bulunamadı.');
            yonlendir('ogrenci-yetkinlik.php');
        }
        $mevcut      = ogrenci_yetkinlikleri($ogrenciId);
        $eklenebilir = ogrenci_eklenebilir_yetkinlikler($ogrenciId);
    } elseif (isset($_GET['ogrenci_id'])) {
        mesaj_ayarla('hata', 'Geçersiz kayıt.');
        yonlendir('ogrenci-yetkinlik.php');
    }
} catch (PDOException $ex) {
    $hata = veritabani_hata_mesaji($ex);
}

sayfa_basi('Öğrenci yetkinlikleri');
echo eslestirme_stil();
?>
<h1>Öğrenci yetkinlikleri</h1>
<p>Bir öğrenciye sözlükten yetkinlik atar, düzeyini (1–5) günceller ya da atamayı kaldırırsınız.
   Eşleştirme ve boşluk raporları bu verilere göre çalışır.</p>

<?php if ($hata): ?>
    <div class="mesaj hata"><?= e($hata) ?></div>
<?php endif; ?>

<form class="filtre" method="get" action="ogrenci-yetkinlik.php">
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
        <div><button class="dugme" type="submit">Göster</button></div>
    </div>
</form>

<?php if ($ogrenci !== null): ?>
    <h2><?= e($ogrenci['ad'] . ' ' . $ogrenci['soyad']) ?> <span class="not">(<?= e($ogrenci['ogrenci_no']) ?>)</span></h2>

    <?php if (count($mevcut) === 0): ?>
        <p>Bu öğrenciye henüz yetkinlik atanmamış. Aşağıdan ekleyebilirsiniz.</p>
    <?php else: ?>
        <div class="tablo"><table>
            <thead><tr><th>Yetkinlik</th><th>Kategori</th><th>Düzey (1–5)</th><th>İşlem</th></tr></thead>
            <tbody>
            <?php foreach ($mevcut as $y): ?>
                <tr>
                    <td><?= e($y['ad']) ?></td>
                    <td><?= e($y['kategori'] ?? '—') ?></td>
                    <td>
                        <form class="satir" method="post" action="ogrenci-yetkinlik.php?ogrenci_id=<?= (int)$ogrenciId ?>">
                            <input type="hidden" name="ogrenci_id" value="<?= (int)$ogrenciId ?>">
                            <input type="hidden" name="yetkinlik_id" value="<?= (int)$y['yetkinlik_id'] ?>">
                            <input type="hidden" name="islem" value="guncelle">
                            <input type="number" name="duzey" value="<?= (int)$y['duzey'] ?>" style="width:70px">
                            <button class="dugme ikincil" type="submit">Güncelle</button>
                        </form>
                    </td>
                    <td>
                        <form class="satir" method="post" action="ogrenci-yetkinlik.php?ogrenci_id=<?= (int)$ogrenciId ?>"
                              onsubmit="return confirm('Bu yetkinlik ataması öğrenciden kaldırılacak. Emin misiniz?');">
                            <input type="hidden" name="ogrenci_id" value="<?= (int)$ogrenciId ?>">
                            <input type="hidden" name="yetkinlik_id" value="<?= (int)$y['yetkinlik_id'] ?>">
                            <input type="hidden" name="islem" value="kaldir">
                            <button class="dugme tehlike" type="submit">Kaldır</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>

    <h3>Yetkinlik ata</h3>
    <?php if (count($eklenebilir) === 0): ?>
        <p class="not">Sözlükteki bütün yetkinlikler bu öğrenciye atanmış.</p>
    <?php else: ?>
        <form class="filtre" method="post" action="ogrenci-yetkinlik.php?ogrenci_id=<?= (int)$ogrenciId ?>">
            <input type="hidden" name="ogrenci_id" value="<?= (int)$ogrenciId ?>">
            <input type="hidden" name="islem" value="ekle">
            <div class="satir-alan">
                <div>
                    <label for="yetkinlik_id">Yetkinlik</label>
                    <select id="yetkinlik_id" name="yetkinlik_id">
                        <option value="">— Yetkinlik seçin —</option>
                        <?php foreach ($eklenebilir as $y): ?>
                            <option value="<?= (int)$y['yetkinlik_id'] ?>"><?= e($y['ad']) ?><?= $y['kategori'] ? ' (' . e($y['kategori']) . ')' : '' ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="duzey">Düzey (1–5)</label>
                    <input type="number" id="duzey" name="duzey" value="3">
                </div>
                <div><button class="dugme" type="submit">Ata</button></div>
            </div>
        </form>
    <?php endif; ?>
    <p class="not">Düzeyler: 1 başlangıç, 3 orta, 5 ileri. Aynı yetkinlik bir öğrenciye yalnızca bir kez atanabilir.</p>
<?php endif; ?>
<?php sayfa_sonu();
