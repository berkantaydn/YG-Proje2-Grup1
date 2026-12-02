# Staj ve Sektör Yetkinlik Haritası

## Test Planı

**Görev:** Issue #1 (iskelet), Issue #13 (şema testleri) · **Rol:** Test/Kalite · **Hazırlayan:** Selin Özbay  
**Sürüm:** 1.2 — Hafta 2 sonu: şema, örnek veri, kurulum ve tüm Hafta 2 ekranları test edildi

## 1. Amaç ve kapsam

Bu belge, sistemin veri bütünlüğünü, CRUD işlevlerini, raporlarını ve güvenli sorgu kullanımını nasıl test edeceğimizi tanımlar. Hafta 1'de iskelet ve ilk negatif test fikirleri hazırlanmıştır. Hafta 2'de DB testleri `sql/schema.sql` (şema v1) üzerinde çalıştırılmış, sonuçlar Bölüm 6'ya işlenmiş; Firma (Bölüm 6.7), Yetkinlik (6.8), staj detay ve ana sayfa (6.9) ekranları ile kurulum adımları (6.10) test edilmiştir.

Belge ileride şu görevlerin temelini oluşturur:

| Görev | Hafta | Bu belgedeki karşılığı |
|---|---|---|
| P2-13 Veri doğrulama ve referans bütünlüğü | 3 | Bölüm 6'daki DB testlerinin çalıştırılıp sonuçlarının yazılması |
| P2-14 Güvenli sorgu ve hassas veri | 3 | Bölüm 6.6 güvenlik testleri |
| P2-15 Entegrasyon ve hata düzeltme | 3 | En az 5 işlevsel testin çalıştırılması, hataların issue olarak açılması |
| P2-16 Gereksinim–test izlenebilirliği | 4 | Bölüm 8'deki matrisin tamamlanması |

**Kapsam dışı:** Yük testi, tarayıcı uyumluluğu, kullanıcı hesabı / yetkilendirme (sistemde giriş ekranı yoktur).

## 2. Test ortamı

| Bileşen | Sürüm / değer |
|---|---|
| Sunucu paketi | XAMPP |
| Veri tabanı | MariaDB 10.4.32 (XAMPP'ın "MySQL"i) |
| PHP | 8.2.12 |
| Veri tabanı adı | `staj_yetkinlik` |
| Şema | `sql/schema.sql` (şema v1, PR #11). Hafta 1'de `sql/schema-taslak.sql` |
| Örnek veri | `sql/seed.sql` (PR #19); verisi `data/seed-taslak/` CSV'leriyle aynı (KR-02) |
| Araç | phpMyAdmin 5.2.1 → SQL sekmesi (DB testleri, `sql/test-kisit.sql`), tarayıcı (uygulama testleri) |

**Önemli gözlem — `sql_mode`:** XAMPP'ın `my.ini` dosyasında `sql_mode=NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION` yazılıdır; yani **katı mod (`STRICT_TRANS_TABLES`) kapalıdır**. Katı mod kapalıyken MariaDB bazı hatalı girişleri reddetmek yerine **uyarı verip veriyi değiştirerek kaydedebilir**:

- `INSERT` içinde hiç yazılmayan NOT NULL bir metin alanı boş metin (`''`) ile kaydedilebilir.
- Sütundan uzun metin kesilerek kaydedilebilir.
- Aralık dışı sayı en yakın sınıra çekilebilir (ör. `-1` → `0`).

Bu davranışlar Bölüm 6'daki ilgili testlerle (DB-02, DB-23, DB-24) doğrulanacaktır. Doğrulanırsa ekibe önerimiz: `src/db.php` içinde bağlantı açılırken oturum için katı mod açılsın (ör. `SET SESSION sql_mode = 'STRICT_ALL_TABLES,...'`). Karar Lider ve geliştiricilerle birlikte verilecektir.

**Hafta 2 sonucu:** DB-02 ve DB-24 phpMyAdmin'in varsayılan modunda gerçekten kaldı (Bölüm 6.0). Ekip önerimizi uyguladı: `src/db.php` her bağlantıda `STRICT_ALL_TABLES` oturum modunu açıyor (PR #11, `docs/sema-v1.md` karar 6). Uygulama üzerinden gelen veride iki test de geçiyor. phpMyAdmin'den doğrudan çalıştırılan SQL ise hâlâ varsayılan modla çalışır; bu yüzden `sql/seed.sql` de kendi başında katı modu açıyor (PR #19, Issue #16; doğrulama: KR-03).

**CHECK kısıtları:** MariaDB 10.2.1 ve sonrası `CHECK` kısıtlarını uygular. Kullandığımız 10.4.32 sürümünde düzey, sınıf, durum ve tarih kısıtlarının çalışması beklenir; DB-17 – DB-22 bunu doğrular.

## 3. Test türleri

| Tür | Kimlik öneki | Nasıl çalıştırılır | Ne zaman |
|---|---|---|---|
| Veri tabanı kısıt testleri | `DB-xx` | phpMyAdmin SQL sekmesinde doğrudan SQL | Şema v1 hazır olunca (Hafta 2–3) |
| Uygulama / form testleri | `UY-xx` | Tarayıcıdan ekran üzerinden | CRUD ekranları yazıldıkça (Hafta 2–3) |
| Güvenlik testleri | `GV-xx` | Form girdisi + kod incelemesi | Hafta 3 (P2-14) |
| Rapor ve karşılaştırma doğruluğu | `RP-xx` | Bilinen veriyle ekran sonucu ↔ kontrol sorgusu | Hafta 3 (P2-12 sonrası) |
| Kurulum testi | `KR-xx` | Temiz bilgisayarda README adımları | Hafta 4 (P2-17) |

Her FR'ye bağlanan testler P2-16'da ayrıca `TC-xx.y` biçiminde (eylem planındaki örnekteki gibi; `xx` = FR numarası) numaralandırılacaktır.

## 4. Giriş ve çıkış ölçütleri

**Teste başlamak için:**

- Şema boş veri tabanına hatasız kuruluyor.
- Bölüm 5'teki test ön verisi eklenmiş.
- Test edilecek ekran veya sorgu `main` dalına birleştirilmiş.

**Testi tamamlanmış saymak için:**

- Bölüm 6'daki tüm DB testleri en az bir kez çalıştırılmış ve sonucu (Geçti / Kaldı + hata kodu) yazılmış.
- Kalan her test için GitHub'da issue açılmış.
- Kritik hata (veri kaybı, bütünlüğü bozan kayıt, SQL enjeksiyonu) açık kalmamış.

## 5. Test ön verisi

Tüm değerler sentetiktir. Şema yeni kurulmuş boş veri tabanında çalıştırıldığında kimlikler 1'den başlar; Bölüm 6'daki testler bu kimliklere göre yazılmıştır.

```sql
USE staj_yetkinlik;

INSERT INTO sektor (ad) VALUES ('Yazılım');                                   -- sektor_id = 1
INSERT INTO yetkinlik (ad, kategori) VALUES ('SQL', 'Veri tabanı'),
                                            ('PHP', 'Backend');               -- yetkinlik_id = 1, 2
INSERT INTO ogrenci (ogrenci_no, ad, soyad, email)
    VALUES ('T0001', 'Ada', 'Örnek', 't1@example.com');                       -- ogrenci_id = 1
INSERT INTO firma (ad, sektor_id) VALUES ('Örnek Yazılım A.Ş.', 1);           -- firma_id = 1
INSERT INTO staj (firma_id, baslik) VALUES (1, 'Backend Stajyeri');           -- staj_id = 1
INSERT INTO ogrenci_yetkinlik (ogrenci_id, yetkinlik_id, duzey) VALUES (1, 1, 3);
INSERT INTO staj_yetkinlik (staj_id, yetkinlik_id, min_duzey) VALUES (1, 1, 4);
```

Silme testleri (Bölüm 6.5) veriyi değiştirdiği için en son çalıştırılır. Testler arasında temiz başlangıç gerekirse şema yeniden içe aktarılıp ön veri tekrar eklenir.

**Çalıştırılabilir sürüm — `sql/test-kisit.sql`:** Bölüm 6.1–6.5'teki testlerin tamamı bu dosyada, phpMyAdmin'de tek seferde çalışacak biçimde yazılmıştır. Farkları:

- Ön veri, örnek veriyle (`data/seed-taslak/`) çakışmasın diye "Test" ile başlayan adlar kullanır (`Test Yazılım`, `Test SQL`, `Test Yazılım A.Ş.` …). Kimlikler sabit `1` yerine eklenen kayıtlardan alınır.
- Tüm testler bir işlem (transaction) içinde çalışır ve her test kendi SAVEPOINT'ine geri alınır. Böylece her test aynı başlangıç verisiyle çalışır, veri tabanında iz kalmaz ve dosya örnek veri yüklü veri tabanında da çalıştırılabilir. Silme testleri de bu yüzden diğerlerini etkilemez.
- Hata veren bir sorgu phpMyAdmin'de sonraki sorguları durdurduğu için her test bir saklı yordam içinde çalışır; yordam hatayı yakalayıp kodunu sonuç tablosuna yazar.
- Testler iki modda çalışır: sunucunun varsayılan modu (phpMyAdmin) ve `src/db.php`'nin açtığı katı mod (uygulama).

## 6. Veri tabanı ve uygulama testleri

**Durum** sütunu testler çalıştırıldıkça doldurulur. Beklenen hata kodları MariaDB kodlarıdır:

| Kod | Anlamı |
|---|---|
| 1048 | Sütun NULL olamaz |
| 1062 | Tekrarlanan değer (UNIQUE / PK) |
| 1451 | Bağlı kayıt varken üst kayıt silinemez (FK) |
| 1452 | Var olmayan üst kayda referans (FK) |
| 4025 | CHECK kısıtı ihlali |
| 1264 | Sayı sütunun aralığı dışında (ör. işaretsiz sütuna `-1`) |
| 1364 | Varsayılan değeri olmayan zorunlu alan yazılmamış (katı mod) |
| 1406 | Metin sütun için çok uzun (katı mod) |
| 1265 | Uyarı: veri kesildi (katı mod kapalıyken) |

İlgili gereksinim kimlikleri [`gereksinimler.md`](gereksinimler.md) sürüm 1.1'e göredir.

### 6.0 Çalıştırma özeti (Hafta 2)

| Bilgi | Değer |
|---|---|
| Tarih | 01.12.2026 |
| Ortam | XAMPP, MariaDB 10.4.32, phpMyAdmin 5.2.1, PHP 8.2.12 |
| Şema | `sql/schema.sql` (şema v1), `data/seed-taslak/` örnek verisi yüklü |
| Nasıl | phpMyAdmin → `staj_yetkinlik` → SQL sekmesi → `sql/test-kisit.sql` |
| Kontrol sayısı | 30 (28 test; DB-17 ve DB-20 ikişer değer dener). 27'si negatif (reddedilmesi beklenen), 3'ü pozitif (DB-03, DB-27, DB-28) |
| phpMyAdmin (varsayılan mod) | **27 / 30 geçti.** Kalan: DB-02, DB-14, DB-24 |
| Uygulama (`src/db.php` katı modu) | **29 / 30 geçti.** Kalan: DB-14 |

Durum sütunlarında iki mod farklı sonuç verdiyse ikisi de yazılmıştır. Tek sonuç yazıldıysa iki modda da aynıdır.

Kanıt: [phpMyAdmin sonuç tablosu](ekran-goruntuleri/test-kisit-phpmyadmin.png) (ilk satır TOPLAM; phpMyAdmin sayfada 25 satır gösterir).

**Yeniden çalıştırma (01.12.2026, PR #19 ve #20 birleştikten sonra):** Şema `sql/schema.sql` + `sql/seed.sql` ile sıfırdan kuruldu ve `sql/test-kisit.sql` yeniden çalıştırıldı. Sonuç aynı: **27 / 30** ve **29 / 30**, aynı üç test (DB-02, DB-14, DB-24). Çalıştırmadan sonra satır sayıları değişmedi (4/12/9/6/8/31/27).

### 6.1 Boş zorunlu alan

| Kimlik | Test | SQL / girdi | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|---|
| DB-01 | Öğrenci adı NULL | `INSERT INTO ogrenci (ogrenci_no, ad, soyad, email) VALUES ('T0002', NULL, 'Test', 't2@example.com');` | Reddedilir (1048) | FR-01, NFR-01 | Geçti (1048) |
| DB-02 | Öğrenci soyadı hiç yazılmamış | `INSERT INTO ogrenci (ogrenci_no, ad, email) VALUES ('T0003', 'Ada', 't3@example.com');` | Reddedilmeli. **Risk:** katı mod kapalıysa `soyad = ''` ile kaydedilip yalnızca uyarı verebilir (Bölüm 2). | FR-01, NFR-01 | Varsayılan: **Kaldı**: kabul edildi, `soyad = ''` (uyarı 1364). Katı: Geçti (1364) |
| DB-03 | Öğrenci adı boş metin | `INSERT INTO ogrenci (ogrenci_no, ad, soyad, email) VALUES ('T0004', '', 'Test', 't4@example.com');` | Veri tabanı kabul eder (NOT NULL boş metni engellemez). Uygulama katmanında reddedilmeli → UY-01 | NFR-04 | Geçti: kabul edildi (UY-01'e bakın) |
| DB-04 | Firmanın sektörü NULL | `INSERT INTO firma (ad, sektor_id) VALUES ('Deneme Ltd.', NULL);` | Reddedilir (1048) | FR-06 | Geçti (1048) |
| DB-05 | Staj başlığı NULL | `INSERT INTO staj (firma_id, baslik) VALUES (1, NULL);` | Reddedilir (1048) | FR-07 | Geçti (1048) |

### 6.2 Geçersiz yabancı anahtar

| Kimlik | Test | SQL / girdi | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|---|
| DB-06 | Olmayan sektöre firma | `INSERT INTO firma (ad, sektor_id) VALUES ('Hayalet A.Ş.', 999);` | Reddedilir (1452) | AC-06.2 | Geçti (1452) |
| DB-07 | Olmayan firmaya staj | `INSERT INTO staj (firma_id, baslik) VALUES (999, 'Frontend Stajyeri');` | Reddedilir (1452) | FR-07 | Geçti (1452) |
| DB-08 | Olmayan öğrenciye yetkinlik | `INSERT INTO ogrenci_yetkinlik VALUES (999, 1, 3);` | Reddedilir (1452) | FR-02 | Geçti (1452) |
| DB-09 | Staja olmayan yetkinlik | `INSERT INTO staj_yetkinlik VALUES (1, 999, 3);` | Reddedilir (1452) | FR-08 | Geçti (1452) |

### 6.3 Tekrar eden kayıt

| Kimlik | Test | SQL / girdi | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|---|
| DB-10 | Aynı öğrenci numarası | `INSERT INTO ogrenci (ogrenci_no, ad, soyad, email) VALUES ('T0001', 'Can', 'Deneme', 't9@example.com');` | Reddedilir (1062) | AC-01.4 | Geçti (1062) |
| DB-11 | Aynı e-posta, farklı büyük/küçük harf | `INSERT INTO ogrenci (ogrenci_no, ad, soyad, email) VALUES ('T0009', 'Can', 'Deneme', 'T1@EXAMPLE.COM');` | Reddedilir (1062); karşılaştırma büyük/küçük harf duyarsızdır | AC-01.4 | Geçti (1062) |
| DB-12 | Aynı yetkinlik adı, küçük harf | `INSERT INTO yetkinlik (ad) VALUES ('sql');` | Reddedilir (1062) | AC-04.4 | Geçti (1062) |
| DB-13 | Aynı firma adı | `INSERT INTO firma (ad, sektor_id) VALUES ('Örnek Yazılım A.Ş.', 1);` | Reddedilir (1062) | FR-06 | Geçti (1062) |
| DB-14 | Türkçe büyük harfle aynı sektör | `INSERT INTO sektor (ad) VALUES ('YAZILIM');` | İş kuralına göre reddedilmeli. **Risk:** `utf8mb4_unicode_ci` "ı" ile "I" harfini aynı saymayabilir; kayıt yeni sektör olarak kabul edilirse ekibe bildirilecek. | FR-05, NFR-09 | **Kaldı** (iki modda): kabul edildi, iki ayrı sektör oluştu. Bilinen sınır: `sema-v1.md` karar 3 |
| DB-15 | Aynı öğrenci–yetkinlik çifti | `INSERT INTO ogrenci_yetkinlik VALUES (1, 1, 5);` | Reddedilir (1062) | AC-02.3 | Geçti (1062) |
| DB-16 | Aynı staj–yetkinlik çifti | `INSERT INTO staj_yetkinlik VALUES (1, 1, 2);` | Reddedilir (1062) | AC-08.4 | Geçti (1062) |

### 6.4 Değer aralığı ve iş kuralları (CHECK)

| Kimlik | Test | SQL / girdi | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|---|
| DB-17 | Öğrenci düzeyi 0 ve 6 | `INSERT INTO ogrenci_yetkinlik VALUES (1, 2, 0);` ve aynısı `6` ile | İkisi de reddedilir (4025) | AC-02.4 | Geçti (4025, 4025) |
| DB-18 | Düzey güncellemesi 9 | `UPDATE ogrenci_yetkinlik SET duzey = 9 WHERE ogrenci_id = 1 AND yetkinlik_id = 1;` | Reddedilir (4025); kayıt 3 olarak kalır | AC-02.4 | Geçti (4025); düzey 3 olarak kaldı |
| DB-19 | Minimum düzey 6 | `INSERT INTO staj_yetkinlik VALUES (1, 2, 6);` | Reddedilir (4025) | AC-08.2 | Geçti (4025) |
| DB-20 | Sınıf 0 ve 7 | `INSERT INTO ogrenci (ogrenci_no, ad, soyad, email, sinif) VALUES ('T0005', 'Ali', 'Test', 't5@example.com', 7);` ve aynısı `0` ile | İkisi de reddedilir (4025) | NFR-01 | Geçti (4025, 4025) |
| DB-21 | Geçersiz staj durumu | `INSERT INTO staj (firma_id, baslik, durum) VALUES (1, 'Test Stajı', 'beklemede');` | Reddedilir (4025) | AC-07.4 | Geçti (4025) |
| DB-22 | Ters tarih aralığı | `INSERT INTO staj (firma_id, baslik, baslangic_tarihi, bitis_tarihi) VALUES (1, 'Yaz Stajı', '2027-08-15', '2027-06-15');` | Reddedilir (4025) | AC-07.3 | Geçti (4025) |
| DB-23 | Negatif düzey | `INSERT INTO ogrenci_yetkinlik VALUES (1, 2, -1);` | Reddedilmeli. Katı mod kapalıysa `-1` önce `0`'a çekilir, ardından CHECK yakalar; hata kodu 1264 veya 4025 olabilir. Kayıt saklanmamalı. | AC-02.4 | Geçti (iki modda 1264); kayıt saklanmadı |
| DB-24 | Sütundan uzun öğrenci no | `INSERT INTO ogrenci (ogrenci_no, ad, soyad, email) VALUES ('T00000000000000000001', 'Uzun', 'Test', 't6@example.com');` (21 karakter, sınır 20) | Reddedilmeli. **Risk:** katı mod kapalıysa 20 karaktere kesilip kaydedilebilir. | NFR-01 | Varsayılan: **Kaldı**: 20 karaktere kesilip kaydedildi (uyarı 1265). Katı: Geçti (1406) |

### 6.5 Silme davranışı (en son çalıştırılır)

| Kimlik | Test | SQL / girdi | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|---|
| DB-25 | Firması olan sektörü silme | `DELETE FROM sektor WHERE sektor_id = 1;` | Reddedilir (1451) | AC-05.2, NFR-02 | Geçti (1451) |
| DB-26 | Kullanımdaki yetkinliği silme | `DELETE FROM yetkinlik WHERE yetkinlik_id = 1;` | Reddedilir (1451) | AC-04.3, NFR-02 | Geçti (1451) |
| DB-27 | Öğrenci silinince yetkinlikleri | `DELETE FROM ogrenci WHERE ogrenci_id = 1;` → `SELECT COUNT(*) FROM ogrenci_yetkinlik WHERE ogrenci_id = 1;` | Silme başarılı, sayım 0 (CASCADE) | NFR-02 | Geçti: sayım 0 |
| DB-28 | Firma silinince staj ve beklentileri | `DELETE FROM firma WHERE firma_id = 1;` → `SELECT COUNT(*) FROM staj WHERE firma_id = 1;` ve `SELECT COUNT(*) FROM staj_yetkinlik WHERE staj_id = 1;` | Silme başarılı, iki sayım da 0 (CASCADE) | AC-06.4, NFR-02 | Geçti: iki sayım da 0 |

### 6.6 Uygulama ve güvenlik testleri

| Kimlik | Test | Girdi | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|---|
| UY-01 | Boş zorunlu alan | Öğrenci formunda ad alanı boş veya yalnızca boşluk | Kayıt yapılmaz; hangi alanın eksik olduğu anlaşılır biçimde yazılır | NFR-04 | Ekran yok |
| UY-02 | Hatalı e-posta | `ada.example.com` | Kayıt yapılmaz; e-posta biçim hatası gösterilir | NFR-04 | Ekran yok |
| UY-03 | Formdan geçersiz düzey | Düzey alanına 6 (veya tarayıcı aracıyla gönderilen 6) | Kayıt yapılmaz; 1–5 aralığı hatırlatılır | AC-02.4, NFR-04 | Ekran yok |
| UY-04 | Formdan ters tarih | Bitiş tarihi başlangıçtan önce | Kayıt yapılmaz; açıklayıcı mesaj gösterilir | AC-07.3, NFR-04 | Geçti (Staj formu, 28.11.2026): "Bitiş tarihi başlangıç tarihinden önce olamaz." |
| UY-05 | Tekrar kayıt mesajı | Var olan öğrenci numarasıyla kayıt | Teknik hata (SQLSTATE, tablo adı) yerine kullanıcı dostu mesaj | AC-01.4, NFR-04 | Öğrenci ekranı yok. Firma için UY-09: Geçti |
| UY-06 | Bağlı kaydı silme mesajı | Firması olan sektörü ekrandan silme | Silinmez; neden silinemediği açıklanır | AC-05.2 | Ekran yok |
| GV-01 | SQL enjeksiyonu (arama/filtre) | `' OR '1'='1` | Tüm kayıtlar dönmez; sorgu yapısı bozulmaz | NFR-06 | Ekran yok |
| GV-02 | SQL enjeksiyonu (form) | `'; DROP TABLE ogrenci; --` | Metin olduğu gibi saklanır veya reddedilir; tablo silinmez | NFR-06 | Geçti (Firma ve Yetkinlik formları): metin olduğu gibi saklandı, `ogrenci` ve `staj` tabloları yerinde |
| GV-03 | HTML/JS girdisi | Firma adı: `<script>alert(1)</script>` | Listede metin olarak görünür, betik çalışmaz (`htmlspecialchars`) | NFR-06 | Geçti (Firma, Yetkinlik, Staj listeleri ve staj detay başlığı): metin olarak göründü, betik çalışmadı |
| GV-04 | Kod incelemesi | `src/` ve `public/` altındaki tüm SQL'ler | Kullanıcı girdisi SQL metnine birleştirilmemiş; `prepare()` + `execute()` kullanılmış | NFR-06 | Geçti (Hafta 2 sonu): `src/staj.php`, `src/firma.php`, `src/yetkinlik.php`, `src/staj_detay.php` tüm sorgularda `prepare()` + `execute()`; `public/index.php` sayımında tablo adı koddaki sabit listeden gelir, kullanıcıdan gelmez. Yeni ekranlar yazıldıkça tekrarlanacak |
| GV-05 | Veri gizliliği | Seed ve demo verileri | Gerçek ad, öğrenci no veya kişisel e-posta yok | NFR-05 | Geçti (`data/seed-taslak/` ve aynı veriyi taşıyan `sql/seed.sql`): e-postalar yalnızca `@example.com`, web adresleri `.example`; adlar sentetik |
| TR-01 | Türkçe karakter | `Işık Ölçüm Çözümleri` ekle, listele, güncelle, ara | Karakterler bozulmaz; aramada bulunur | NFR-09 | Kısmen (Firma): ekle, listele, güncelle bozulmadan çalıştı: Geçti. `seed.sql`'deki Türkçe adlar da doğru yükleniyor. Arama ekranı henüz yok |

### 6.7 Firma ekranı testleri (Issue #13)

Ekranlar: `public/firma.php` (liste), `public/firma-form.php` (ekle/düzenle), `public/firma-sil.php` (silme). Tarayıcıdan ve form isteği gönderilerek çalıştırıldı; ortam Bölüm 6.0 ile aynı, örnek veri yüklü. Tarih: 01.12.2026.

Kanıt: [firma listesi](ekran-goruntuleri/firma-listesi.png), [aynı ad hatası (UY-09)](ekran-goruntuleri/firma-ayni-ad-hatasi.png), [doğrulama hataları (UY-07, UY-12)](ekran-goruntuleri/firma-dogrulama-hatalari.png).

| Kimlik | Test | Girdi | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|---|
| UY-07 | Boş zorunlu alanlar | Firma adı boş, sektör seçilmemiş | Kayıt yapılmaz; "Firma adı boş bırakılamaz." ve "Sektör seçmelisiniz." | NFR-04 | Geçti |
| UY-08 | Olmayan sektör | Form verisi elle değiştirilip `sektor_id=999` gönderilir | Kayıt yapılmaz; teknik ayrıntısız "Seçilen bağlı kayıt bulunamadı" mesajı | AC-06.2 | Geçti (1452 anlaşılır mesaja çevrildi) |
| UY-09 | Aynı adla ikinci firma | `Örnek Yazılım A.Ş.` ve `örnek yazılım a.ş.` | Kayıt yapılmaz; "… adıyla kayıtlı bir firma zaten var" | FR-06 | Geçti (iki girdide de) |
| UY-10 | Başka firmanın adına güncelleme | Bir firmanın adı `Kuzey Bulut Bilişim Ltd.` yapılır | Güncelleme yapılmaz; aynı ad mesajı | FR-06 | Geçti |
| UY-11 | Uzunluk sınırları | 151 karakterlik ad, 81 karakterlik şehir | Kayıt yapılmaz; iki sınır da ayrı mesajla belirtilir | NFR-01, NFR-04 | Geçti |
| UY-12 | Geçersiz web adresi | `javascript:alert(1)` ve `ftp://ornek.example` | Kayıt yapılmaz; yalnızca http(s) adresi kabul edilir | NFR-06 | Geçti |
| UY-13 | Ekle ve şehir güncelle | `Işık Ölçüm Çözümleri`, İzmir → Ankara | Firma eklenir, listede görünür; şehir güncellenir, boş bırakılan web sitesi NULL olur | AC-06.1, NFR-09 | Geçti |
| UY-14 | Stajı olmayan firmayı silme | UY-13'te eklenen firma | Onay penceresi "… firması silinecek"; firma silinir | AC-06.3 | Geçti |
| UY-15 | Stajı olan firmayı silme | `Örnek Yazılım A.Ş.` (2 staj, 6 staj–yetkinlik kaydı) | Onay penceresinde "bağlı 2 staj ve bu stajların yetkinlik beklentileri de silinecek"; sonra "Firma ve bağlı 2 staj silindi."; ilgili staj ve staj_yetkinlik kayıtları 0 | AC-06.4, NFR-02 | Geçti |
| UY-16 | Adres çubuğundan silme | `firma-sil.php?firma_id=1` (GET) | Silinmez; listeye yönlendirilir | NFR-06 | Geçti |
| UY-17 | Silinmiş kaydı düzenleme | Düzenleme formu açıkken firma başka sekmede silinir, sonra Kaydet | "Firma kaydı bulunamadı" mesajı; yeni kayıt oluşmaz | NFR-04 | Geçti |

### 6.8 Yetkinlik ekranı testleri (PR #19)

Ekranlar: `public/yetkinlik.php`, `public/yetkinlik-form.php`, `public/yetkinlik-sil.php` (Hilal Akça). Form isteği gönderilerek çalıştırıldı; `schema.sql` + `seed.sql` kurulu. Tarih: 01.12.2026. Test sonunda eklenen kayıtlar silindi, veri başlangıçtaki gibi.

| Kimlik | Test | Girdi | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|---|
| UY-18 | Boş ad | Ad yalnızca boşluk | Kayıt yapılmaz; "Yetkinlik adı boş bırakılamaz." | NFR-04 | Geçti |
| UY-19 | Aynı adla ikinci yetkinlik | `SQL` ve `sql` | Kayıt yapılmaz; anlaşılır mesaj | AC-04.4 | Geçti: iki girdide de "Bu kayıt zaten var; aynı değer ikinci kez girilemez." |
| UY-20 | Türkçe büyük harfle aynı yetkinlik | `İNGİLİZCE` ve `TAKIM ÇALIŞMASI` | Kayıt yapılmaz | AC-04.4, NFR-09 | `İNGİLİZCE` reddedildi; **`TAKIM ÇALIŞMASI` kabul edildi** (ikinci kayıt oluştu). DB-14 ile aynı bilinen sınır (ı/I) |
| UY-21 | Uzunluk sınırları | 101 karakter ad, 51 karakter kategori, 256 karakter açıklama | Kayıt yapılmaz; üç sınır ayrı mesajla | NFR-01, NFR-04 | Geçti (üç mesaj) |
| UY-22 | Yeni yetkinlik ekle | `Test Otomasyonu`, kategori `Kalite` | Eklenir ve listede görünür | AC-04.1 | Geçti |
| UY-23 | Kategori güncelle | `Kalite` → `Test/Kalite`, açıklama boşaltılır | Listede yeni kategori; boş açıklama NULL olur | AC-04.2 | Geçti |
| UY-24 | Kullanımdaki yetkinliği silme | `SQL` (öğrenci ve stajlarda kullanılıyor) | Silinmez; neden silinemediği yazılır | AC-04.3, NFR-02 | Geçti: "Bu yetkinlik öğrenci veya staj kayıtlarında kullanıldığı için silinemez." |
| UY-25 | Adres çubuğundan silme | `yetkinlik-sil.php?yetkinlik_id=…` (GET) | Silinmez | NFR-06 | Geçti |
| UY-26 | Kullanılmayan yetkinliği silme | UY-22'de eklenen kayıt | "Yetkinlik silindi." | FR-04 | Geçti |
| UY-27 | Silinmiş kaydı düzenleme | Silinen kaydın formu gönderilir | "Yetkinlik kaydı bulunamadı."; yeni kayıt oluşmaz | NFR-04 | Geçti |

### 6.9 Staj detay ve ana sayfa testleri (PR #20)

Ekranlar: `public/staj-detay.php`, `public/index.php` (Çağrı Aydemir). Tarih: 01.12.2026.

| Kimlik | Test | Girdi | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|---|
| UY-28 | Staj detayı | `staj-detay.php?id=1` | Başlık, firma, sektör ve beklenen yetkinlikler doğru | FR-07, FR-08 | Geçti: Backend Stajyeri, Örnek Yazılım A.Ş., Yazılım; SQL 4, PHP 3, Docker 2 (örnek verideki KS-03 senaryosuyla aynı) |
| UY-29 | Geçersiz kimlik | `?id=abc`, `?id=999999`, kimliksiz | Hata sayfası yerine listeye dönüş ve mesaj | NFR-04 | Geçti: "Geçersiz kayıt." / "Staj kaydı bulunamadı." |
| UY-30 | Beklentisi olmayan staj | Yeni staj, başlığı `<b>Beklentisiz</b> Staj` | "Henüz beklenen yetkinlik tanımlanmamış"; başlık düz metin | FR-08, NFR-06 | Geçti |
| UY-31 | Ana sayfa ve menü | `index.php`, üst menü | Kayıt sayıları doğru; sayfası olmayan bölüm kırık bağlantı vermez | NFR-04 | Ana sayfa geçti (9/12/4/6/8, eksik iki bölümde "hazırlanıyor"). **Kaldı:** üst menüdeki Öğrenciler ve Sektörler bağlantıları 404 veriyor → Issue #22 |

### 6.10 Kurulum testleri (KR)

README "Kurulum" adımları izlenerek boş veri tabanında yapıldı. Tarih: 01.12.2026.

| Kimlik | Test | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|
| KR-01 | README ile kurulum: `schema.sql`, örnek veri, bağlantı testi, ana sayfa | Her adım hatasız; bağlantı testinde 7 tablo | NFR-07 | Geçti (`schema.sql` + `seed.sql` hatasız, bağlantı testi başarılı). **Not:** README 5. adım hâlâ CSV yüklemeyi anlatıyor, `seed.sql`'den söz etmiyor → Issue #21 |
| KR-02 | `seed.sql` verisi CSV'lerle aynı mı? | 7 tabloda satır satır aynı | P2-08 | Geçti: 4/12/9/6/8/31/27, fark yok |
| KR-03 | `seed.sql` katı modu (Issue #16 doğrulaması) | Hatalı bir değer içe aktarmayı durdurur, yarım veri kalmaz | Issue #16 | Geçti: 21 karakterlik öğrenci no ile 1406 hatası, 7 tabloda 0 satır. Katı mod satırı silinince aynı değer sessizce 20 karaktere kesildi; yani satır gerçekten işe yarıyor. Issue #16 kapatıldı |

## 7. Hata kaydı

Kalan her test için GitHub'da issue açılır. Başlık biçimi: `[Hata] DB-xx: kısa açıklama`. Issue gövdesinde test kimliği, adımlar, beklenen ve gerçekleşen sonuç, hata kodu veya ekran görüntüsü yer alır. Düzeltme PR'ı ilgili issue'ya bağlanır ve test yeniden çalıştırılır.

**Hafta 2'de açılanlar:**

| Issue | Bulgu | Durum (01.12.2026) |
|---|---|---|
| #15 | DB-23: `src/hata.php` 1264 kodunu tanımıyor | Açık |
| #16 | DB-02/DB-24: `seed.sql` katı mod olmadan yükleniyordu | Düzeltildi (PR #19), doğrulandı (KR-03), kapatıldı |
| #17 | README ve bağlantı testi silinen şema dosyasını gösteriyordu | Düzeltildi (PR #20), doğrulandı (KR-01), kapandı |
| #21 | KR-01: README 5. adım `seed.sql`'den söz etmiyor | Açık |
| #22 | UY-31: menüdeki Öğrenciler ve Sektörler bağlantıları 404 | Açık |

## 8. İzlenebilirlik matrisi (P2-16'da tamamlanacak)

| FR / NFR | Testler | Sonuç |
|---|---|---|
| FR-01 Öğrenci profili | DB-01, DB-02, DB-10, DB-11, UY-01, UY-02, UY-05 | — |
| FR-02 Öğrenci yetkinlik | DB-08, DB-15, DB-17, DB-18, DB-23, UY-03 | — |
| FR-03 Profil özeti | (RP testleri eklenecek) | — |
| FR-04 Yetkinlik sözlüğü | DB-12, DB-26, UY-18 – UY-27 | UY-20 dışında geçti (UY-20: ı/I bilinen sınırı) |
| FR-05 Sektör | DB-14, DB-25, UY-06 | — |
| FR-06 Firma | DB-04, DB-06, DB-13, DB-28, UY-07 – UY-17 | Hepsi geçti (01.12.2026) |
| FR-07 Staj | DB-05, DB-07, DB-21, DB-22, UY-04, UY-28, UY-29 | Hepsi geçti |
| FR-08 Staj yetkinlik | DB-09, DB-16, DB-19, UY-28, UY-30 | Hepsi geçti (yetkinlik beklentisi ekleme ekranı henüz yok) |
| FR-09 – FR-13 Karşılaştırma, filtre, raporlar | (RP testleri P2-11 / P2-12 sonrası eklenecek) | — |
| NFR-01 Veri bütünlüğü | DB-01 – DB-24, UY-11, UY-21 | Uygulama modunda DB-14 dışında geçti |
| NFR-02 İlişkisel silme | DB-25 – DB-28, UY-15, UY-24 | Hepsi geçti |
| NFR-04 Girdi doğrulama | DB-03, UY-01 – UY-05, UY-07 – UY-31 | Staj, Firma, Yetkinlik ve staj detay ekranlarında geçti; UY-31 menü bağlantısı kaldı (#22); öğrenci ekranı yok |
| NFR-05 Gizlilik | GV-05 | Geçti |
| NFR-06 Güvenli sorgu | GV-01 – GV-04, UY-12, UY-16, UY-25 | GV-01 dışında geçti (arama ekranı yok) |
| NFR-07 Kurulabilirlik | KR-01 – KR-03 | Geçti; README 5. adım güncellenmeli (#21) |
| NFR-09 Karakter kodlaması | DB-14, TR-01, UY-20 | Kısmen: Türkçe karakterler bozulmuyor; ı/I karşılaştırması bilinen sınır |

## 9. Açık noktalar

- **Katı mod (DB-02, DB-24):** Uygulama için çözüldü (`src/db.php`, PR #11); örnek veri için de çözüldü (`seed.sql` başındaki katı mod satırı, PR #19, Issue #16 kapatıldı, KR-03). phpMyAdmin'den elle yazılan SQL hâlâ varsayılan modla çalışır; bu yüzden DB-02 ve DB-24 o modda "Kaldı" olarak kalır.
- **DB-23:** Negatif düzey iki modda da 1264 koduyla reddedildi (Bölüm 2'deki "önce 0'a çekilir" tahmini gerçekleşmedi; kayıt saklanmıyor). Ancak `src/hata.php` 1264 kodunu tanımıyor ve kullanıcıya genel mesaj gösteriyor. Öğrenci ve yetkinlik formlarında düzey/sınıf alanları için anlaşılır mesaj gerekir. → Issue #15
- **DB-14 (Türkçe ı/I):** `utf8mb4_unicode_ci` "YAZILIM" ile "Yazılım"ı farklı sayıyor; aynı sektör iki kez eklenebiliyor. Ekip bunu bilinen sınır olarak kabul etti (`docs/sema-v1.md` karar 3); bu yüzden Bölüm 4'teki "kalan her test için issue" ölçütüne istisna olarak ayrı issue açılmadı. Aynı sınır Yetkinlik ekranında da görüldü: "TAKIM ÇALIŞMASI" ikinci kayıt olarak eklenebiliyor (UY-20). Sektör ve yetkinlik formlarında uygulama katmanında Türkçe kurala göre küçük harfe çevirerek kontrol yapılabilir.
- **Yinelenen kayıt mesajı:** Firma formu aynı ad için "… adıyla kayıtlı bir firma zaten var" diyor; Yetkinlik formu `src/hata.php`'nin genel "Bu kayıt zaten var" mesajını gösteriyor. İkisi de anlaşılır (AC-04.4 karşılanıyor); ekranlar arasında birlik için yetkinlik mesajı da ada özel yapılabilir. Hata değil, öneri.
- Boş metin ve e-posta biçimi veri tabanında yakalanmadığı için uygulama katmanı doğrulaması (UY-01, UY-02) zorunludur.
- **Kurulum:** #17 düzeltildi (README ve bağlantı testi artık `schema.sql`'i gösteriyor). README 5. adım `seed.sql`'den söz etmiyor → Issue #21.
- **Menü:** Öğrenciler ve Sektörler sayfaları yok, menü bağlantıları 404 veriyor → Issue #22.
- Öğrenci ve sektör ekranları ile öğrenci–yetkinlik / staj–yetkinlik atama ekranları yazıldıkça UY-01 – UY-03, UY-05, UY-06 ve GV-01 çalıştırılacaktır (Hafta 3).

## 10. Kaynaklar

- Proje 2 Teknik Proje Dokümanı, bölüm 5, 8, 12.
- Dört Haftalık Eylem Planı, P2-13, P2-14, P2-15, P2-16 ve Bölüm 5 (izlenebilirlik örneği).
- `sql/schema.sql` (şema v1), [`sema-v1.md`](sema-v1.md), `sql/test-kisit.sql`, [`gereksinimler.md`](gereksinimler.md) ve [`veri-sozlugu.md`](veri-sozlugu.md) (sürüm 1.1), `sql/seed.sql`, README "Kurulum", GitHub Issue #1, #13, #15, #16, #17, #21, #22.

## 11. Sürüm geçmişi

| Sürüm | Değişiklik |
|---|---|
| 1.0 | İlk iskelet: test ortamı, test türleri, giriş/çıkış ölçütleri, ön veri, 28 DB testi ve 12 uygulama/güvenlik test fikri, izlenebilirlik matrisi taslağı. |
| 1.1 | DB-01 – DB-28 `sql/schema.sql` üzerinde iki modda çalıştırıldı (Bölüm 6.0; `sql/test-kisit.sql`). Firma ekranı testleri UY-07 – UY-17 eklendi ve çalıştırıldı. UY-04, GV-02 – GV-05, TR-01 sonuçları yazıldı. Bulgular için #15, #16, #17 açıldı; açık noktalar güncellendi. |
| 1.2 | `schema.sql` + `seed.sql` ile DB testleri yeniden çalıştırıldı (sonuç aynı). Yetkinlik ekranı (UY-18 – UY-27), staj detay ve ana sayfa (UY-28 – UY-31), kurulum (KR-01 – KR-03) testleri eklendi ve çalıştırıldı. #16 ve #17 doğrulandı; yeni bulgular için #21 ve #22 açıldı. GV-04 Hafta 2 ekranlarının tümünü kapsıyor. İzlenebilirlik matrisine sonuçlar ve NFR-07 eklendi. |
