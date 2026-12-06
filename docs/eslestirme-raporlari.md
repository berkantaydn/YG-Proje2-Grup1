# Staj ve Sektör Yetkinlik Haritası

## Yetkinlik Eşleştirme ve Boşluk Raporları (P2-12)

**Görev:** P2-12 · **Rol:** Lider/Geliştirici · **Hazırlayan:** Berkant Aydın
**Sürüm:** 1.0 (Hafta 3)

Bu belge, öğrenci yetkinliklerini staj ve sektör beklentileriyle karşılaştıran üç ekranı ve arkalarındaki sorguları açıklar.

## 1. Ekranlar

| Ekran | Adres | Gereksinim | Ne gösterir? |
|---|---|---|---|
| Öğrenci – staj eşleştirme | `public/eslestirme.php` | FR-09 | Seçilen öğrencinin, seçilen stajın her beklentisini karşılama durumu |
| Öğrenci – sektör karşılaştırma | `public/sektor-karsilastirma.php` | FR-13 | Seçilen sektördeki bütün stajların toplu beklentisine karşı öğrencinin durumu |
| Staj boşluk raporu | `public/bosluk-raporu.php` | FR-12 | Seçilen staj için her yetkinlikte eksiği olan öğrenciler |

Kod: `src/eslestirme.php`. Ekranlar yalnızca okur (GET); veri değiştirmez. Seçimler adres çubuğunda durduğu için sonuç bağlantıyla paylaşılabilir (ör. `eslestirme.php?ogrenci_id=1&staj_id=1`).

## 2. Durum tanımları

| Durum | Anlamı |
|---|---|
| **Karşılanan** | Öğrencinin düzeyi, istenen minimum düzeye eşit veya ondan yüksek |
| **Yetersiz** | Öğrencide yetkinlik kaydı var ama düzeyi minimumun altında |
| **Bulunmayan** | Öğrencide o yetkinlik için hiç kayıt yok |

Düzeyler 1–5 arasıdır. Sektör beklentisi, o yetkinlik için sektördeki stajların istediği **en yüksek** minimum düzeydir. Sektör hesabına açık ve kapalı bütün stajlar dahildir.

## 3. JOIN sorguları

| Sorgu | Tablolar |
|---|---|
| `bosluk_analizi` | `staj_yetkinlik` → `yetkinlik`, `LEFT JOIN ogrenci_yetkinlik` |
| `sektor_karsilastirma` | `staj_yetkinlik` → `staj` → `firma` → `yetkinlik`, `LEFT JOIN ogrenci_yetkinlik`, `GROUP BY` (talep sayısı, en yüksek minimum) |
| `staj_bosluk_raporu` | `staj_yetkinlik` → `yetkinlik`, `CROSS JOIN ogrenci`, `LEFT JOIN ogrenci_yetkinlik` |

`LEFT JOIN` kullanılmasının nedeni: öğrencinin kaydı olmayan yetkinlikler de listede görünmeli ("bulunmayan"). Düz `JOIN` bu satırları düşürürdü.

## 4. Güvenlik

- Bütün sorgular PDO hazırlanmış sorgudur; seçimler SQL metnine eklenmez (NFR-06).
- Adres parametreleri `filter_var(..., FILTER_VALIDATE_INT)` ile doğrulanır. `abc`, `0`, `-5`, `1 OR 1=1`, `1;DROP TABLE staj` gibi değerler reddedilir.
- Ekrandaki bütün veriler `e()` ile kaçışlanır.

## 5. Sınanan durumlar

Testler `schema.sql` + `seed.sql` ile kurulu veritabanında çalıştırıldı. Her sonuç, ham tablolardan bağımsız hesaplanan beklenen değerle karşılaştırıldı.

| Kimlik | Durum | Sonuç |
|---|---|---|
| RP-01 | KS-03 / AC-09.1: S0001 ↔ Backend Stajyeri: SQL (min 4, öğrenci 2), PHP (3, 3), Docker (2, kayıt yok) | SQL yetersiz, PHP karşılanan, Docker bulunmayan |
| RP-02 | 9 öğrenci × 8 staj = 72 eşleşmenin tamamı | Bağımsız hesapla birebir aynı |
| RP-03 | 9 öğrenci × 4 sektör = 36 karşılaştırmanın tamamı (AC-13.1) | Birebir aynı; talep sayıları ve en yüksek minimum doğru |
| RP-04 | Sektör sıralaması: talep azalan | Doğru (eşitlikte ada göre, Türkçe sıralama: "İngilizce", "PHP"den önce gelir) |
| RP-05 | 8 stajın boşluk raporu (AC-12.1, AC-12.2) | Birebir aynı; sayı = listedeki öğrenci sayısı; SQL ≥ 4 olan öğrenci eksik görünmez |
| RP-06 | Beklentisiz staj (AC-09.3) | Açıklayıcı mesaj; tablo yok |
| RP-07 | Stajsız sektör (AC-13.2) | Açıklayıcı mesaj |
| RP-08 | Geçersiz seçimler: boş, `abc`, `1 OR 1=1`, olmayan kimlik | Anlamlı mesaj, hata sayfası yok |
| RP-09 | Başlığında `<b>` bulunan staj | Düz metin olarak görünür |

Toplam 310 otomatik kontrol, 0 hata.

## 6. Bilinen sınırlar

- Düzey karşılaştırması yalnızca sayısaldır; yetkinliklerin birbirine eşdeğerliği (ör. MySQL ve SQL) modellenmemiştir.
- Sektör hesabı kapalı stajları da sayar. İstenirse `WHERE s.durum = 'acik'` eklenerek yalnızca açık stajlarla sınırlanabilir.
- Raporlar sayfalama yapmaz; örnek veri boyutunda (9 öğrenci) gerekmez.
