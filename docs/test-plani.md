# Staj ve Sektör Yetkinlik Haritası

## Test Planı

**Görev:** Issue #1 (iskelet), Issue #13 (şema testleri), Issue #28 (P2-13, P2-14), Issue #35 (P2-16) · **Rol:** Test/Kalite · **Hazırlayan:** Selin Özbay  
**Sürüm:** 1.6 — Hafta 4: final testleri, izlenebilirlik matrisi, PR #44 doğrulaması ve yeni arayüz sonrası regresyon

## 1. Amaç ve kapsam

Bu belge, sistemin veri bütünlüğünü, CRUD işlevlerini, raporlarını ve güvenli sorgu kullanımını nasıl test edeceğimizi tanımlar. Hafta 1'de iskelet ve ilk negatif test fikirleri hazırlanmıştır. Hafta 2'de DB testleri `sql/schema.sql` (şema v1) üzerinde çalıştırılmış, sonuçlar Bölüm 6'ya işlenmiş; Firma (Bölüm 6.7), Yetkinlik (6.8), staj detay ve ana sayfa (6.9) ekranları ile kurulum adımları (6.10) test edilmiştir. Hafta 3'te eşleştirme ve boşluk raporları (6.11), staj filtresi ve talep raporu (6.12) test edilmiş; geçersiz FK, boş zorunlu alan ve tekrar veri testleri bir arada özetlenmiş (6.13) ve bütün kod güvenli sorgu açısından incelenmiştir ([`veri-guvenligi.md`](veri-guvenligi.md)). Hafta 4'te öğrenci ve sektör ekranları (6.14) ile yetkinlik atama ekranları (6.15) test edilmiş; uygulama sıfırdan kurularak bütün testler yeniden çalıştırılmış ve performans ölçülmüştür (6.16). Gereksinim–test eşleşmesi [`izlenebilirlik-matrisi.md`](izlenebilirlik-matrisi.md) belgesindedir.

Belge ileride şu görevlerin temelini oluşturur:

| Görev | Hafta | Bu belgedeki karşılığı |
|---|---|---|
| P2-13 Veri doğrulama ve referans bütünlüğü | 3 | Bölüm 6'daki DB testlerinin çalıştırılıp sonuçlarının yazılması |
| P2-14 Güvenli sorgu ve hassas veri | 3 | Bölüm 6.6 güvenlik testleri |
| P2-15 Entegrasyon ve hata düzeltme | 3 | En az 5 işlevsel testin çalıştırılması, hataların issue olarak açılması |
| P2-16 Gereksinim–test izlenebilirliği | 4 | Bölüm 6.14 – 6.16 ve [`izlenebilirlik-matrisi.md`](izlenebilirlik-matrisi.md) |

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
| UY-01 | Boş zorunlu alan | Öğrenci formunda ad alanı boş veya yalnızca boşluk | Kayıt yapılmaz; hangi alanın eksik olduğu anlaşılır biçimde yazılır | NFR-04 | Geçti (08.12.2026, Öğrenci formu): "Ad boş bırakılamaz."; kayıt oluşmadı. Firma (UY-07), Yetkinlik (UY-18) ve Sektör (UY-51) formlarında da geçti |
| UY-02 | Hatalı e-posta | `ada.example.com` | Kayıt yapılmaz; e-posta biçim hatası gösterilir | NFR-04 | Geçti (08.12.2026): "E-posta geçerli bir adres olmalıdır (ör. ad.soyad@example.com)." |
| UY-03 | Formdan geçersiz düzey | Öğrenci yetkinlik ekranında düzey 0, 6, -1, `abc`, 2.5 ve boş | Kayıt yapılmaz; 1–5 aralığı hatırlatılır | AC-02.4, NFR-04 | Geçti (08.12.2026): altısı da "Düzey 1 ile 5 arasında bir tam sayı olmalıdır." / "Düzey boş bırakılamaz…" ile reddedildi, kayıt yok. Kanıt: [düzey hatası](ekran-goruntuleri/final-ogrenci-duzey-hatasi.png) |
| UY-04 | Formdan ters tarih | Bitiş tarihi başlangıçtan önce | Kayıt yapılmaz; açıklayıcı mesaj gösterilir | AC-07.3, NFR-04 | Geçti (Staj formu, 28.11.2026): "Bitiş tarihi başlangıç tarihinden önce olamaz." |
| UY-05 | Tekrar kayıt mesajı | Var olan öğrenci numarası (`S0001` ve `s0001`) ve büyük harfle yazılmış var olan e-posta | Teknik hata (SQLSTATE, tablo adı) yerine kullanıcı dostu mesaj | AC-01.4, NFR-04 | Geçti (08.12.2026): "… numaralı bir öğrenci zaten var", "… e-posta adresi başka bir öğrencide kayıtlı"; iki hata birlikte gösteriliyor. Kanıt: [aynı no ve e-posta](ekran-goruntuleri/final-ogrenci-ayni-no-eposta.png) |
| UY-06 | Bağlı kaydı silme mesajı | Firması olan sektörü ekrandan silme (Yazılım, 3 firma) | Silinmez; neden silinemediği açıklanır | AC-05.2 | Geçti (08.12.2026): "Bu sektöre bağlı 3 firma olduğu için silinemez. Önce bu firmaları başka bir sektöre taşıyın veya silin." Kanıt: [sektör silinemez](ekran-goruntuleri/final-sektor-silinemez.png) |
| GV-01 | SQL enjeksiyonu (arama/filtre) | `' OR '1'='1` | Tüm kayıtlar dönmez; sorgu yapısı bozulmaz | NFR-06 | Geçti (08.12.2026, staj filtresi ve üç rapor ekranı): `' OR '1'='1`, `1 OR 1=1`, `1;DROP TABLE staj`, `1' --` reddedildi, tablolar değişmedi (Bölüm 6.11, 6.12) |
| GV-02 | SQL enjeksiyonu (form) | `'; DROP TABLE ogrenci; --` | Metin olduğu gibi saklanır veya reddedilir; tablo silinmez | NFR-06 | Geçti (Firma ve Yetkinlik formları): metin olduğu gibi saklandı, `ogrenci` ve `staj` tabloları yerinde |
| GV-03 | HTML/JS girdisi | Firma adı: `<script>alert(1)</script>` | Listede metin olarak görünür, betik çalışmaz (`htmlspecialchars`) | NFR-06 | Geçti (Firma, Yetkinlik, Staj listeleri, staj detay, eşleştirme ve boşluk raporu başlıkları, filtre alan değeri): metin olarak göründü, betik çalışmadı |
| GV-04 | Kod incelemesi | `src/` ve `public/` altındaki tüm SQL'ler | Kullanıcı girdisi SQL metnine birleştirilmemiş; `prepare()` + `execute()` kullanılmış | NFR-06 | Geçti (08.12.2026, P2-14): 28 PHP dosyasının hepsi incelendi (PR #26 dahil). **Yeniden (08.12.2026, Hafta 4):** PR #37 ve #38 ile gelen 11 dosya dahil 39 dosya; sonuç aynı. Kullanıcı girdisi her yerde doğrulanıp parametre olarak bağlanıyor; SQL'e değişken giren yerlerin hepsi koddaki sabitler. Dosya dosya tablo: [`veri-guvenligi.md`](veri-guvenligi.md) Bölüm 3 |
| GV-05 | Veri gizliliği | Seed ve demo verileri | Gerçek ad, öğrenci no veya kişisel e-posta yok | NFR-05 | Geçti (`data/seed-taslak/` ve aynı veriyi taşıyan `sql/seed.sql`): e-postalar yalnızca `@example.com`, web adresleri `.example`; adlar sentetik. E-posta yalnızca öğrenci yönetim ekranında (liste ve form) görünür; raporlarda ve eşleştirme ekranlarında görünmez (Hafta 4'te güncellendi). Ayrıntı: [`veri-guvenligi.md`](veri-guvenligi.md) |
| TR-01 | Türkçe karakter | `Işık Ölçüm Çözümleri` ekle, listele, güncelle, ara | Karakterler bozulmaz; aramada bulunur | NFR-09 | Geçti (ekle, listele, güncelle): Firma (UY-13), Öğrenci (`Işıl Örnekçi`, UY-42), Sektör (`Test Ölçüm Çözümleri`, UY-49). Arama ekranı yok; filtrede Türkçe alan adları doğru seçiliyor (UY-38). Büyük harf karşılaştırmasındaki ı/I sınırı ayrıca DB-14'te |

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
| UY-67 | Şehir alanında rakam ve işaret (Hafta 4'te eklendi) | Şehir `12345`, `34`, `Ankara1`, `06 Ankara`, `!!!`; var olan firmanın şehrini `34` yapma; `İstanbul`, `Afyon-Karahisar`, `K. Maraş`, boş | Rakam ve işaret reddedilir; Türkçe şehir adları ve boş değer kabul edilir | AC-06.1, NFR-04 | **Önce kaldı:** `12345` şehir olarak kaydedildi (yalnızca uzunluk denetleniyordu). Düzeltme PR #42 (`src/firma.php`); PR #42 dalında yeniden test: Geçti (fonksiyon 20/20, ekran 15/15; örnek verideki 6 firma değişmeden kaydedilebiliyor). `main`'e PR #42 birleşince geçerli |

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
| UY-31 | Ana sayfa ve menü | `index.php`, üst menü | Kayıt sayıları doğru; sayfası olmayan bölüm kırık bağlantı vermez | NFR-04 | Ana sayfa geçti (9/12/4/6/8, eksik iki bölümde "hazırlanıyor"). **Kaldı:** üst menüdeki Öğrenciler ve Sektörler bağlantıları 404 veriyor → Issue #22. **Yeniden test (08.12.2026, PR #26):** kırık bağlantı kalmadı; iki bölüm "(hazırlanıyor)" yazıyor, diğer 7 bağlantı 200 döndü |

### 6.10 Kurulum testleri (KR)

README "Kurulum" adımları izlenerek boş veri tabanında yapıldı. Tarih: 01.12.2026.

| Kimlik | Test | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|
| KR-01 | README ile kurulum: `schema.sql`, örnek veri, bağlantı testi, ana sayfa | Her adım hatasız; bağlantı testinde 7 tablo | NFR-07 | Geçti (`schema.sql` + `seed.sql` hatasız, bağlantı testi başarılı). **Not:** README 5. adım hâlâ CSV yüklemeyi anlatıyor, `seed.sql`'den söz etmiyor → Issue #21. **Yeniden test (08.12.2026, PR #26):** 5. adım artık `sql/seed.sql`'i anlatıyor |
| KR-02 | `seed.sql` verisi CSV'lerle aynı mı? | 7 tabloda satır satır aynı | P2-08 | Geçti: 4/12/9/6/8/31/27, fark yok |
| KR-03 | `seed.sql` katı modu (Issue #16 doğrulaması) | Hatalı bir değer içe aktarmayı durdurur, yarım veri kalmaz | Issue #16 | Geçti: 21 karakterlik öğrenci no ile 1406 hatası, 7 tabloda 0 satır. Katı mod satırı silinince aynı değer sessizce 20 karaktere kesildi; yani satır gerçekten işe yarıyor. Issue #16 kapatıldı |
| KR-04 | Final temiz kurulum (08.12.2026, `main` `7c6c11f`): boş klasöre klon, `.env.example` → `.env`, veri tabanı silinip `schema.sql` + `seed.sql` | Hatasız; 7 tablo; 4/12/9/6/8/31/27; bütün sayfalar açılır | NFR-07 | Geçti: bağlantı testinde 7 tablo; 25 sayfanın hepsi açıldı (silme sayfaları GET isteğinde 302 ile listeye döner), hiçbirinde PHP uyarısı yok; menüdeki 13 bağlantının hepsi çalışıyor |

### 6.11 Eşleştirme ve boşluk raporları (PR #26, Issue #28)

Ekranlar: `public/eslestirme.php` (FR-09), `public/sektor-karsilastirma.php` (FR-13), `public/bosluk-raporu.php` (FR-12); sorgular `src/eslestirme.php` (Berkant Aydın). PR #26'nın dalı güncel `main` ile birleştirilerek test edildi (çakışma yok; PR #26 08.12.2026'da birleşti); `schema.sql` + `seed.sql` kurulu. Tarih: 08.12.2026.

**RP kayıtlarının bağımsız doğrulaması.** `docs/eslestirme-raporlari.md` Bölüm 5'teki sonuçlar, rapor fonksiyonları kullanılmadan, ham tablolardan (her tablo ayrı `SELECT`, JOIN yok) PHP'de yeniden hesaplanıp karşılaştırıldı. **324 kontrol, 0 fark.**

| Kimlik | Ne doğrulandı | İlgili | Durum |
|---|---|---|---|
| RP-01 | S0001 × Backend Stajyeri: SQL (min 4, öğrenci 2) yetersiz, PHP (3, 3) karşılanan, Docker (2, kayıt yok) bulunmayan | AC-09.1, KS-03 | Geçti |
| RP-02 | 9 öğrenci × 8 staj = 72 eşleşmenin her satırı (min düzey, öğrenci düzeyi, durum), min düzeye göre azalan sıra, durum sayıları | FR-09, AC-09.2 | Geçti |
| RP-03 | 9 öğrenci × 4 sektör = 36 karşılaştırma: talep eden staj sayısı, sektör beklentisi (en yüksek minimum), durum | FR-13, AC-13.1 | Geçti |
| RP-04 | Sektör karşılaştırmasında talep sayısına göre azalan sıralama | FR-13 | Geçti |
| RP-05 | 8 stajın boşluk raporu: her yetkinlikte eksik öğrenci listesi; sayı = listedeki öğrenci sayısı; SQL ≥ 4 olan öğrenci eksik görünmez | FR-12, AC-12.1, AC-12.2 | Geçti |

**Ekran testleri (HTTP isteğiyle).**

| Kimlik | Test | Girdi | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|---|
| UY-32 | Eşleştirme (pozitif) | `eslestirme.php?ogrenci_id=1&staj_id=1` | SQL yetersiz, PHP karşılanan, Docker bulunmayan | AC-09.1 | Geçti |
| UY-33 | Eşleştirmede geçersiz seçim (negatif) | `ogrenci_id` = `abc`, `0`, `-5`, `1 OR 1=1`, `1;DROP TABLE staj`, `999999`; staj seçilmemiş | Hata sayfası yerine anlaşılır mesaj | NFR-04, NFR-06 | Geçti: "Geçersiz seçim…", "Seçilen öğrenci bulunamadı.", "…hem öğrenci hem staj seçmelisiniz." |
| UY-34 | Beklentisiz staj | Başlığı `<b>Beklentisiz</b> Staj` olan yeni staj; eşleştirme ve boşluk raporu | Açıklayıcı mesaj, tablo yok; başlık düz metin | AC-09.3, NFR-06 | Geçti |
| UY-35 | Sektör karşılaştırma (pozitif) | `sektor-karsilastirma.php?ogrenci_id=1&sektor_id=1` | 7 yetkinlik, talep sayısına göre sıralı, doğru durumlar | AC-13.1 | Geçti (RP-03 ile aynı değerler) |
| UY-36 | Stajsız sektör ve geçersiz sektör (negatif) | Stajı olmayan yeni sektör; `sektor_id=abc` | Açıklayıcı mesaj; "Geçersiz seçim…" | AC-13.2, NFR-04 | Geçti |
| UY-37 | Boşluk raporu | `bosluk-raporu.php?staj_id=1`; `staj_id=1' OR '1'='1` | Rapor açılır; enjeksiyon denemesi reddedilir | FR-12, NFR-06 | Geçti |

### 6.12 Staj filtresi ve talep raporu (PR #30, Issue #28)

Ekranlar: `public/staj-filtre.php` (FR-10), `public/talep-raporu.php` (FR-11); sorgular `src/staj_filtre.php`, `src/yetkinlik_raporu.php` (Hilal Akça). `main` üzerinde, `schema.sql` + `seed.sql` ile. Tarih: 08.12.2026.

| Kimlik | Test | Girdi | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|---|
| RP-10 | Filtrenin bütün kombinasyonları (bağımsız doğrulama) | 13 yetkinlik × 7 alan × 7 firma × 5 sektör × 6 düzey seçeneği = 19.110 kombinasyon | Her kombinasyonda sonuç, ham tablolardan hesaplananla aynı | FR-10, AC-10.1, AC-10.3 | Geçti: 0 fark |
| RP-11 | Talep raporu (bağımsız doğrulama) | 12 yetkinlik | Staj sayıları doğru; azalan sıra; eşitlikte ada göre | FR-11, AC-11.1, AC-11.2 | Geçti: SQL 5, Git 4, PHP 4, HTML/CSS 3, … |
| UY-38 | Filtre (pozitif) | Filtresiz; Yazılım; SQL + düzey ≥ 3; beş filtre birlikte | 8, 4, 4, 1 staj; "Filtreleri temizle" 8'e döner | AC-10.1 – AC-10.3 | Geçti |
| UY-39 | Filtre (negatif) | Uyumsuz firma + sektör; `firma_id=abc`; `min_duzey` 0 ve 6; listede olmayan alan; `alan[]=x` | "Sonuç bulunamadı."; "Geçersiz filtre değeri." / "Geçersiz alan." | AC-10.4, NFR-04 | Geçti |
| UY-40 | Talep raporu ekranı | `talep-raporu.php` | 12 satır, ilk sırada SQL 5 | FR-11 | Geçti |
| UY-41 | Sayfa çıktısının başı | `staj-filtre.php` yanıtının ilk baytları; çıktı tamponu kapalı sunucu | `<!DOCTYPE html>` ile başlar, PHP uyarısı yok | NFR-04 | **Kaldı:** iki dosya `<?php`'den önce boş satırla başlıyor; yanıt `\r\n\r\n<!DOCTYPE` ile başlıyor. XAMPP'ta (tampon açık) görünmüyor; tampon kapalıyken "headers already sent" uyarıları → Issue #31. **Yeniden test (08.12.2026, PR #44 dalı):** Geçti — tampon kapalı sunucuda yanıt `<!DOCTYPE` ile başlıyor, uyarı yok; `charset=UTF-8` başlığı ve oturum çerezi gönderiliyor. 39 PHP dosyasının hepsi `<?php` ile başlıyor |

### 6.13 P2-13 özeti: geçersiz FK, boş zorunlu alan, tekrar veri

Eylem planındaki P2-13 ölçütü üç durumun kontrol edilmesini ister. Her durum hem veri tabanı katmanında (DB) hem ekranlarda (UY) pozitif ve negatif testlerle sınanmıştır; beklenen ve gerçek sonuçlar ilgili bölümdeki tablolardadır.

| Durum | Negatif testler (reddedilmeli) | Pozitif testler (kabul edilmeli) | Sonuç |
|---|---|---|---|
| Geçersiz yabancı anahtar | DB-06 – DB-09 (1452); UY-08 (olmayan sektör); UY-29, UY-33 (olmayan staj / öğrenci kimliği); UY-58, UY-63 (olmayan öğrenci, staj veya yetkinlikle atama) | UY-13 (geçerli sektörle firma); UY-22 (yeni yetkinlik); UY-53, UY-59 (geçerli atama); DB-27, DB-28, UY-46, UY-66 (CASCADE ile silme) | Hepsi geçti |
| Boş zorunlu alan | DB-01, DB-04, DB-05 (1048); DB-02 (1364, uygulama modunda); UY-01, UY-07, UY-18, UY-51 (boş ad, seçilmemiş sektör); UY-03, UY-60 (boş düzey) | DB-03 (veri tabanı boş metni kabul eder, uygulama reddeder → UY-01, UY-07, UY-18, UY-51); UY-42, UY-49 (zorunlu alanları dolu kayıt) | Hepsi geçti; DB-02 yalnızca phpMyAdmin'in katı olmayan modunda kalır (Bölüm 2) |
| Tekrar veri | DB-10 – DB-16 (1062); UY-05, UY-09, UY-10, UY-19, UY-45, UY-51 (aynı no, e-posta veya ad; büyük/küçük harf farkı dahil); UY-54, UY-61 (aynı atama ikinci kez) | UY-13, UY-22, UY-42 (farklı değerle ekleme); UY-45b (kendi değeriyle güncelleme) | DB-14, UY-20 ve UY-51b dışında geçti (Türkçe ı/I bilinen sınırı) |

Hafta 4'te öğrenci, sektör ve atama ekranlarının testleri (UY-01 – UY-06, UY-42 – UY-66) tabloya eklendi.

### 6.14 Öğrenci ve sektör ekranları (PR #38, Issue #29)

Ekranlar: `public/ogrenci.php`, `ogrenci-form.php`, `ogrenci-sil.php`, `public/sektor.php`, `sektor-form.php`, `sektor-sil.php`; sorgular `src/ogrenci.php`, `src/sektor.php` (Çağrı Aydemir). Temiz kurulum üzerinde (KR-04), form ve adres çubuğu istekleri gönderilerek; her istekten sonra ekrandaki mesaj ve veri tabanındaki satırlar ayrı ayrı kontrol edildi. Tarih: 08.12.2026. Test sonunda eklenen kayıtlar silindi; satır sayıları başlangıçtaki gibi (VB-01). UY-01, UY-02, UY-05 ve UY-06 sonuçları Bölüm 6.6'dadır.

| Kimlik | Test | Girdi | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|---|
| UY-42 | Öğrenci ekle | `T9001`, `Işıl Örnekçi`, `isil.ornekci@example.com`, Bilgisayar Mühendisliği, 3 | "Öğrenci eklendi."; listede Türkçe karakterler bozulmadan | AC-01.1, NFR-09 | Geçti |
| UY-43 | Bölüm güncelle | Bölüm → Yazılım Mühendisliği | "Öğrenci güncellendi."; listede yeni bölüm | AC-01.2 | Geçti |
| UY-44 | Sınıf ve uzunluk sınırları | Sınıf 0, 7, `abc`, 2.5; 21 karakter no, 51 karakter ad ve soyad, 102 karakter e-posta, 101 karakter bölüm | Kayıt yok; her sınır ayrı mesajla | NFR-01, NFR-04 | Geçti: "Sınıf 1 ile 6 arasında bir sayı olmalıdır." ve beş ayrı uzunluk mesajı |
| UY-45 | Başka öğrencinin numarasına güncelleme | T9001'in numarası `S0002` yapılır | Güncellenmez; aynı numara mesajı | AC-01.4 | Geçti: "\"S0002\" numaralı bir öğrenci zaten var." |
| UY-45b | Kendi değerleriyle güncelleme | T9001 kendi numarası ve e-postasıyla kaydedilir | Kayıt kendisiyle çakışmış sayılmaz | AC-01.2 | Geçti: "Öğrenci güncellendi." |
| GV-02b | Öğrenci formunda SQL ve HTML | Ad `'; DROP TABLE ogrenci; --`, soyad `<script>alert(1)</script>` | Metin olduğu gibi saklanır; tablo silinmez; betik çalışmaz | NFR-06 | Geçti: 7 tablo yerinde; listede `&lt;script&gt;` olarak göründü. PR #44 (#43) sonrası bu girdiler ad doğrulamasında reddediliyor; iki sonuç da güvenli |
| UY-46 | Yetkinliği olan öğrenciyi silme | 2 yetkinliği olan T9001, POST ile | "Öğrenci ve 2 yetkinlik kaydı silindi."; listede yok; `ogrenci_yetkinlik` 0 | AC-01.3, NFR-02 | Geçti |
| UY-47 | Adres çubuğundan ve geçersiz kimlikle silme | `ogrenci-sil.php?ogrenci_id=…` (GET); POST `abc`, `999999` | Silinmez; "Geçersiz kayıt." / "Silinecek kayıt bulunamadı." | NFR-04, NFR-06 | Geçti |
| UY-48 | Olmayan öğrenciyi düzenleme | `ogrenci-form.php?id=999999` | "Öğrenci kaydı bulunamadı; silinmiş olabilir." | NFR-04 | Geçti |
| UY-49 | Sektör ekle ve açıklama güncelle | `Test Ölçüm Çözümleri`; açıklama `Güncel açıklama: ğüşiöç` | "Sektör eklendi.", "Sektör güncellendi."; karakterler bozulmadan | AC-05.1, NFR-09 | Geçti |
| UY-50 | Firması olmayan sektörü silme | UY-49'daki sektör | "Sektör silindi."; listede yok | AC-05.3 | Geçti |
| UY-51 | Sektör formunda hatalı girdi | Boş ad; `yazılım` (var olan, küçük harf); 101 karakter ad, 256 karakter açıklama | Kayıt yok; anlaşılır mesaj | NFR-04, AC-05 | Geçti: "Sektör adı boş bırakılamaz.", "\"yazılım\" adıyla kayıtlı bir sektör zaten var…", iki uzunluk mesajı |
| UY-51b | Türkçe büyük harfle aynı sektör | `YAZILIM` | Reddedilmeli | NFR-09 | **Kaldı (bilinen sınır):** ikinci kayıt oluştu. DB-14 ve UY-20 ile aynı ı/I sınırı; Bölüm 9 |
| UY-52 | Sektörde geçersiz istekler | GET ile silme; `sektor_id` = `abc`, `999999`; `sektor-form.php?id=999999` | Silinmez; anlaşılır mesajlar | NFR-04, NFR-06 | Geçti |
| UY-68 | Öğrenci adında rakam ve işaret | Ad `12345`, soyad `!!!`, bölüm `999` | Reddedilmeli (UY-67 ile aynı kural) | NFR-04 | **Kaldı:** hata yok, kayıt yapılıyor (yalnızca boşluk ve uzunluk denetleniyor) → Issue #43. **Yeniden test (08.12.2026, PR #44 dalı):** Geçti — 12 hatalı girdi (`12345`, `!!!`, `Ali1`, `<script>`, `Bilgisayar 2`…) reddedildi, 14 geçerli girdi (`Ayşe Nur`, `O'Brien`, `Çağrı`, `Işıl`, `Öztürk-Kaya`, `Elektrik-Elektronik Mühendisliği (İngilizce)`, boş bölüm…) kabul edildi; örnek verideki 9 öğrenci yeni kurala uyuyor |

### 6.15 Yetkinlik atama ekranları (PR #37, Issue #33)

Ekranlar: `public/ogrenci-yetkinlik.php` (FR-02, FR-03), `public/staj-yetkinlik.php` (FR-08); sorgular `src/yetkinlik_atama.php` (Berkant Aydın). Ortam ve yöntem 6.14 ile aynı. Açılır liste zaten atanmış yetkinlikleri göstermediği için "ikinci kez ekleme" ve "listede olmayan değer" denemeleri istek elle gönderilerek yapıldı. UY-03 sonucu Bölüm 6.6'dadır.

| Kimlik | Test | Girdi | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|---|
| UY-53 | Öğrenciye yetkinlik ata ve güncelle | T9001'e SQL düzey 2, sonra 4 | "Yetkinlik öğrenciye atandı.", "Düzey güncellendi."; ekranda 4 | AC-02.1 | Geçti |
| UY-54 | Aynı yetkinliği ikinci kez atama | SQL düzey 3 yeniden | Reddedilir; düzey değişmez | AC-02.3 | Geçti: "Bu yetkinlik zaten ekli; ikinci kez eklenemez…"; düzey 4 kaldı; açılır listede SQL yok. Kanıt: [ikinci kez ekleme](ekran-goruntuleri/final-ayni-yetkinlik-ikinci-kez.png) |
| UY-55 | Atamayı kaldır | PHP ataması | "Yetkinlik ataması kaldırıldı."; tabloda yok | AC-02.2 | Geçti |
| UY-56 | Profil özeti | SQL 4 ve PHP 3 kayıtlı öğrenci | İki yetkinlik doğru düzeyleriyle | AC-03.1 | Geçti (en yüksek düzey üstte) |
| UY-57 | Yetkinliği olmayan öğrenci | Yeni eklenen T9001 | Açıklayıcı mesaj | AC-03.2 | Geçti: "Bu öğrenciye henüz yetkinlik atanmamış. Aşağıdan ekleyebilirsiniz." |
| UY-58 | Öğrenci atamasında geçersiz istekler | `ogrenci_id` = `abc`, `1 OR 1=1`, `999999`; olmayan yetkinlik `999999`; yetkinlik seçilmemiş; `islem=sil`; olmayan atamayı güncelle ve kaldır; olmayan öğrenciye ekleme | Her biri anlaşılır mesajla reddedilir; veri değişmez | NFR-04, NFR-06 | Geçti: 9/9 ("Geçersiz kayıt.", "Öğrenci kaydı bulunamadı.", "Seçilen bağlı kayıt bulunamadı…", "Atamak için bir yetkinlik seçmelisiniz.", "Geçersiz işlem.", "Güncellenecek / Kaldırılacak kayıt bulunamadı.") |
| UY-59 | Staja beklenti ekle ve güncelle | Frontend Stajyeri'ne SQL min 3, sonra 4 | "Yetkinlik beklentisi eklendi.", "Minimum düzey güncellendi."; staj detayında 4 | AC-08.1 | Geçti |
| UY-60 | Geçersiz minimum düzey | Güncellemede 6, 0, -2, `x`, boş; eklemede 6 | Reddedilir; değer değişmez; kayıt oluşmaz | AC-08.2, NFR-04 | Geçti: 6/6 |
| UY-61 | Aynı yetkinliği staja ikinci kez ekleme | SQL min 2 yeniden | Reddedilir; değer değişmez | AC-08.4 | Geçti |
| UY-62 | Beklentiyi kaldır | SQL beklentisi | "Yetkinlik beklentisi kaldırıldı."; tabloda yok | AC-08.3 | Geçti |
| UY-63 | Staj beklentisinde geçersiz istekler | `staj_id` = `abc`, `1;DROP TABLE staj`, `999999`; olmayan yetkinlik; yetkinlik seçilmemiş; olmayan atamayı güncelleme; olmayan staja ekleme | Anlaşılır mesaj; tablolar yerinde | NFR-04, NFR-06 | Geçti: 7/7; 7 tablo yerinde |

### 6.16 Final testleri: temiz kurulum, regresyon, performans (Issue #35)

`main` (`7c6c11f`) boş bir klasöre klonlandı, veri tabanı silinip README adımlarıyla yeniden kuruldu (KR-04) ve bütün testler bu kurulumda çalıştırıldı. Tarih: 08.12.2026.

**DB testlerinin tekrarı:** `sql/test-kisit.sql` temiz kurulumda yeniden çalıştırıldı. Sonuç Hafta 2 ile aynı: uygulama modunda **29 / 30**, phpMyAdmin modunda **27 / 30**; kalanlar yine DB-02, DB-14, DB-24 (Bölüm 6.0). Çalıştırmadan sonra satır sayıları değişmedi.

| Kimlik | Test | Girdi | Beklenen sonuç | İlgili | Durum |
|---|---|---|---|---|---|
| UY-64 | Staj ekle, durumu kapalı yap | `Test Kalite Stajyeri`, sonra durum `kapali` | "Staj eklendi.", "Staj güncellendi."; listede | AC-07.1 | Geçti |
| UY-65 | Geçersiz staj durumu | Durum `beklemede` (istek elle) | "Durum açık veya kapalı olmalıdır."; durum değişmez | AC-07.4 | Geçti |
| UY-66 | Beklentisi olan stajı silme | UY-64'teki staj, bir beklentiyle | "Staj silindi."; listede yok; `staj_yetkinlik` kaydı da silinir | AC-07.2, NFR-02 | Geçti |
| RG-01 | Eski ekran testlerinin tekrarı | UY-04, UY-07, UY-08, UY-09, UY-19, UY-24, UY-29, UY-33, UY-39, RP-01 | Hafta 1–3 ile aynı sonuç | Regresyon | Geçti: 10/10 |
| RG-02 | Rapor doğrulamalarının tekrarı | RP-01 – RP-05 (324 kontrol), RP-10 (19.110 kombinasyon), RP-11 | 0 fark | FR-09 – FR-13 | Geçti: 0 fark |
| RG-03 | Arayüz değişikliği sonrası regresyon | Yeni arayüz (PR #45: ortak stil dosyası, menü, düzey hattı, gündüz/gece; PR #49: renkler) birleştikten sonra Hafta 4 final test seti ve bütün sayfalar | Sonuç değişmez; hiçbir sayfada PHP uyarısı yok | Regresyon | Geçti: 35/36 (kalan yine bilinen ı/I sınırı UY-51b); 25 sayfa açılıyor; tema geçişi iki yönde çalışıyor ve tercih korunuyor |
| PF-01 | Performans | Ayrı bir veri tabanında 100 öğrenci, 50 staj, 30 yetkinlik, 12 firma, 1000 ilişki (700 öğrenci–yetkinlik, 300 staj–yetkinlik). 9 sayfa (öğrenci ve staj listesi, eşleştirme, sektör karşılaştırma, boşluk raporu, filtre üç biçimde, talep raporu) × 5 deneme | Her denemede 2 sn'nin altında | NFR-03 | Geçti: en yavaş deneme 0,037 sn; PHP uyarısı yok |
| PF-02 | Büyük veride doğruluk | PF-01 verisinde bağımsız yeniden hesaplama | Kontrol hesabıyla aynı | NFR-03 | Geçti: 16.150 rapor kontrolü (5000 eşleşme, 400 sektör karşılaştırması, 50 boşluk raporu) ve 108.810 filtre kombinasyonu, 0 fark. (Belgedeki sabit örnek RP-01 bu veride yok, sayılmadı.) |
| NR-01 | Normalizasyon incelemesi | [`normalizasyon.md`](normalizasyon.md) ve `sql/schema.sql` | Her tablo için 1NF–3NF değerlendirmesi; şema ile uyumlu | NFR-08 | Geçti: 7 tablonun hepsi 3NF; çoktan çoğa ilişkiler ara tablolarla; serbest metin alanları açık nokta olarak yazılmış |
| VB-01 | Test sonunda veri | Satır sayıları | Başlangıçla aynı | NFR-01 | Geçti: 4/12/9/6/8/31/27 |

## 7. Hata kaydı

Kalan her test için GitHub'da issue açılır. Başlık biçimi: `[Hata] DB-xx: kısa açıklama`. Issue gövdesinde test kimliği, adımlar, beklenen ve gerçekleşen sonuç, hata kodu veya ekran görüntüsü yer alır. Düzeltme PR'ı ilgili issue'ya bağlanır ve test yeniden çalıştırılır.

**Açılan hata kayıtları:**

| Issue | Bulgu | Durum (08.12.2026) |
|---|---|---|
| #15 | DB-23: `src/hata.php` 1264 kodunu tanımıyor | Düzeltildi (PR #24, Hilal); 1264 ve diğer 8 hata kodunun mesajı karşılaştırılarak doğrulandı (regresyon yok); kapatıldı |
| #16 | DB-02/DB-24: `seed.sql` katı mod olmadan yükleniyordu | Düzeltildi (PR #19), doğrulandı (KR-03), kapatıldı |
| #17 | README ve bağlantı testi silinen şema dosyasını gösteriyordu | Düzeltildi (PR #20), doğrulandı (KR-01), kapandı |
| #21 | KR-01: README 5. adım `seed.sql`'den söz etmiyor | Düzeltildi (PR #26), doğrulandı (KR-01 yeniden test); PR #26 birleşti, kapandı |
| #22 | UY-31: menüdeki Öğrenciler ve Sektörler bağlantıları 404 | Düzeltildi (PR #26), doğrulandı (UY-31 yeniden test); PR #26 birleşti, kapandı |
| #31 | UY-41: `staj-filtre.php` ve `src/staj_filtre.php` `<?php`'den önce boş satırla başlıyor | Düzeltildi (PR #44, Berkant), doğrulandı (UY-41 yeniden test, tampon kapalı sunucu); PR #44 birleşti, kapandı |
| #40 | `docs/teknik-rapor-icerik.md` Bölüm 9 başlığı üç, içeriği iki kez yazılmış (belge incelemesi, Hafta 4) | Düzeltildi (PR #44), doğrulandı: Bölüm 9 ve 9.1 birer kez, PR tablosu yerinde; PR #44 birleşti, kapandı |
| #43 | UY-68: Öğrenci formunda ad, soyad ve bölüm rakam ve işaret kabul ediyor | Düzeltildi (PR #44), doğrulandı (UY-68 yeniden test, 26/26); PR #44 birleşti, kapandı |

## 8. İzlenebilirlik matrisi (P2-16)

Kabul kriteri düzeyindeki tam matris, kanıtlar ve bireysel katkı özeti ayrı belgededir: [`izlenebilirlik-matrisi.md`](izlenebilirlik-matrisi.md). Özet:

| FR / NFR | Testler | Sonuç (08.12.2026) |
|---|---|---|
| FR-01 Öğrenci profili | UY-01, UY-02, UY-05, UY-42 – UY-48, DB-10, DB-11, DB-27 | Geçti |
| FR-02 Öğrenci yetkinlik | UY-03, UY-53 – UY-55, UY-58, DB-15, DB-17, DB-18, DB-23 | Geçti |
| FR-03 Profil özeti | UY-56, UY-57 | Geçti |
| FR-04 Yetkinlik sözlüğü | UY-18 – UY-27, DB-12, DB-26 | Geçti; UY-20 bilinen ı/I sınırı |
| FR-05 Sektör | UY-06, UY-49 – UY-52, DB-25 | Geçti; UY-51b bilinen ı/I sınırı |
| FR-06 Firma | UY-07 – UY-17, UY-67, DB-04, DB-06, DB-13, DB-28 | Geçti (UY-67 düzeltmesi PR #42) |
| FR-07 Staj | UY-04, UY-28, UY-29, UY-64 – UY-66, DB-05, DB-07, DB-21, DB-22 | Geçti |
| FR-08 Staj yetkinlik | UY-28, UY-30, UY-59 – UY-63, DB-09, DB-16, DB-19 | Geçti |
| FR-09 Öğrenci–staj boşluk analizi | RP-01, RP-02, UY-32 – UY-34 | Geçti |
| FR-10 Filtreleme | RP-10, UY-38, UY-39, UY-41 | Geçti (UY-41 PR #44 ile düzeldi) |
| FR-11 Talep raporu | RP-11, UY-40 | Geçti |
| FR-12 Staj boşluk raporu | RP-05, UY-34, UY-37 | Geçti |
| FR-13 Sektör karşılaştırma | RP-03, RP-04, UY-35, UY-36 | Geçti |
| NFR-01 Veri bütünlüğü | DB-01 – DB-24, UY-11, UY-21, UY-44, VB-01 | Kısmen: uygulama modunda DB-14 dışında geçti |
| NFR-02 İlişkisel silme | DB-25 – DB-28, UY-06, UY-15, UY-24, UY-46, UY-66 | Geçti |
| NFR-03 Performans ve doğruluk | PF-01, PF-02 | Geçti |
| NFR-04 Girdi doğrulama | UY-01 – UY-68 | Geçti: UY-67 PR #42 ile, UY-41 (#31) ve UY-68 (#43) PR #44 ile düzeldi ve yeniden test edildi |
| NFR-05 Gizlilik | GV-05 | Geçti |
| NFR-06 Güvenli sorgu | GV-01 – GV-04, GV-02b, UY-58, UY-63 | Geçti (39 dosya) |
| NFR-07 Kurulabilirlik | KR-01 – KR-04 | Geçti |
| NFR-08 Normalizasyon | NR-01 | Geçti |
| NFR-09 Karakter kodlaması | TR-01, UY-42, UY-49, DB-14, UY-20, UY-51b | Kısmen: karakterler bozulmuyor; ı/I karşılaştırması bilinen sınır |

## 9. Açık noktalar

- **Katı mod (DB-02, DB-24):** Uygulama için çözüldü (`src/db.php`, PR #11); örnek veri için de çözüldü (`seed.sql` başındaki katı mod satırı, PR #19, Issue #16 kapatıldı, KR-03). phpMyAdmin'den elle yazılan SQL hâlâ varsayılan modla çalışır; bu yüzden DB-02 ve DB-24 o modda "Kaldı" olarak kalır.
- **DB-23:** Negatif düzey iki modda da 1264 koduyla reddedildi (Bölüm 2'deki "önce 0'a çekilir" tahmini gerçekleşmedi; kayıt saklanmıyor). `src/hata.php` 1264 kodunu tanımıyordu (Issue #15); PR #24 ile düzeltildi ve doğrulandı.
- **DB-14 (Türkçe ı/I):** `utf8mb4_unicode_ci` "YAZILIM" ile "Yazılım"ı farklı sayıyor; aynı sektör iki kez eklenebiliyor. Ekip bunu bilinen sınır olarak kabul etti (`docs/sema-v1.md` karar 3); bu yüzden Bölüm 4'teki "kalan her test için issue" ölçütüne istisna olarak ayrı issue açılmadı. Aynı sınır Yetkinlik ekranında ("TAKIM ÇALIŞMASI", UY-20) ve Hafta 4'te Sektör ekranında ("YAZILIM", UY-51b) da görüldü. Sektör ve yetkinlik formlarında uygulama katmanında Türkçe kurala göre küçük harfe çevirerek kontrol yapılabilir.
- **Yinelenen kayıt mesajı:** Firma formu aynı ad için "… adıyla kayıtlı bir firma zaten var" diyor; Yetkinlik formu `src/hata.php`'nin genel "Bu kayıt zaten var" mesajını gösteriyor. İkisi de anlaşılır (AC-04.4 karşılanıyor); ekranlar arasında birlik için yetkinlik mesajı da ada özel yapılabilir. Hata değil, öneri.
- Boş metin ve e-posta biçimi veri tabanında yakalanmadığı için uygulama katmanı doğrulaması (UY-01, UY-02) zorunludur.
- **Kurulum ve menü:** #17 düzeltildi; #21 (README 5. adım) ve #22 (menüde 404) PR #26 ile düzeltildi, doğrulandı ve kapandı.
- **Baştaki boş satır (UY-41):** `staj-filtre.php` ve `src/staj_filtre.php` → Issue #31; PR #44 ile düzeldi, doğrulandı.
- **Serbest metin alanlarında harf denetimi (UY-67, UY-68):** Firma şehri `12345` gibi değerleri kabul ediyordu; Firma ekranı Test/Kalite rolünün kodu olduğu için doğrudan düzeltildi (PR #42). Aynı sorun öğrenci ad, soyad ve bölüm alanlarında da vardı → Issue #43; PR #44 ile düzeldi, doğrulandı. Staj alanı (`alan`) bilinçli olarak serbest bırakıldı; "3D modelleme" gibi rakam içeren alan adları anlamlı olabilir.
- **Güvenlik sınırları:** Kimlik doğrulama ve CSRF koruması yok; `baglanti-testi.php` teknik bilgi gösteriyor. Ders kapsamında bilinçli; ayrıntı ve öneriler [`veri-guvenligi.md`](veri-guvenligi.md) Bölüm 5.
- **Hafta 4:** Öğrenci ve sektör ekranları (#29) ile yetkinlik atama ekranları (#33) geldi; UY-01 – UY-06, FR-03 ve atama testleri çalıştırıldı (6.14, 6.15). Performans hedefi (NFR-03) ilk kez ölçüldü ve sağlandı (6.16).

## 10. Kaynaklar

- Proje 2 Teknik Proje Dokümanı, bölüm 5, 8, 12.
- Dört Haftalık Eylem Planı, P2-13, P2-14, P2-15, P2-16 ve Bölüm 5 (izlenebilirlik örneği).
- `sql/schema.sql` (şema v1), [`sema-v1.md`](sema-v1.md), `sql/test-kisit.sql`, [`gereksinimler.md`](gereksinimler.md) ve [`veri-sozlugu.md`](veri-sozlugu.md) (sürüm 1.1), `sql/seed.sql`, README "Kurulum", [`eslestirme-raporlari.md`](eslestirme-raporlari.md) (PR #26), [`sorgu-ornekleri.md`](sorgu-ornekleri.md), [`veri-guvenligi.md`](veri-guvenligi.md), [`izlenebilirlik-matrisi.md`](izlenebilirlik-matrisi.md), [`normalizasyon.md`](normalizasyon.md), GitHub Issue #1, #13, #15, #16, #17, #21, #22, #28, #29, #31, #33, #35, #40, #43; PR #42.

## 11. Sürüm geçmişi

| Sürüm | Değişiklik |
|---|---|
| 1.0 | İlk iskelet: test ortamı, test türleri, giriş/çıkış ölçütleri, ön veri, 28 DB testi ve 12 uygulama/güvenlik test fikri, izlenebilirlik matrisi taslağı. |
| 1.1 | DB-01 – DB-28 `sql/schema.sql` üzerinde iki modda çalıştırıldı (Bölüm 6.0; `sql/test-kisit.sql`). Firma ekranı testleri UY-07 – UY-17 eklendi ve çalıştırıldı. UY-04, GV-02 – GV-05, TR-01 sonuçları yazıldı. Bulgular için #15, #16, #17 açıldı; açık noktalar güncellendi. |
| 1.2 | `schema.sql` + `seed.sql` ile DB testleri yeniden çalıştırıldı (sonuç aynı). Yetkinlik ekranı (UY-18 – UY-27), staj detay ve ana sayfa (UY-28 – UY-31), kurulum (KR-01 – KR-03) testleri eklendi ve çalıştırıldı. #16 ve #17 doğrulandı; yeni bulgular için #21 ve #22 açıldı. GV-04 Hafta 2 ekranlarının tümünü kapsıyor. İzlenebilirlik matrisine sonuçlar ve NFR-07 eklendi. |
| 1.3 | Hafta 3 (Issue #28): eşleştirme ve boşluk raporları (RP-01 – RP-05 bağımsız doğrulama, UY-32 – UY-37), staj filtresi ve talep raporu (RP-10, RP-11, UY-38 – UY-41) eklendi ve çalıştırıldı. GV-01 ve GV-04 tamamlandı (28 dosya; `veri-guvenligi.md`). P2-13 özeti (6.13). #15 kapandı; #21 ve #22 PR #26'da doğrulandı; #31 açıldı. İzlenebilirlik matrisine FR-09 – FR-13 eklendi. |
| 1.4 | Hafta 4 (Issue #35): öğrenci ve sektör ekranları (UY-01 – UY-06, UY-42 – UY-52), yetkinlik atama ekranları (UY-53 – UY-63) ve ekrandan sınanmamış staj kriterleri (UY-64 – UY-66) eklendi ve çalıştırıldı. Temiz kurulum (KR-04), DB testlerinin, eski ekran testlerinin ve rapor doğrulamalarının tekrarı (RG-01, RG-02), performans (PF-01, PF-02) ve normalizasyon incelemesi (NR-01) eklendi. Serbest metin alanları için UY-67 (firma şehri, PR #42 ile düzeltildi) ve UY-68 (#43) eklendi. GV-04 39 dosyaya genişletildi. Bölüm 8 izlenebilirlik matrisine bağlandı. |
| 1.5 | PR #44 (Berkant) doğrulandı: UY-41 (#31) tampon kapalı sunucuda, UY-68 (#43) 26 girdiyle, #40 belge incelemesiyle yeniden test edildi; üçü de geçti. Final test seti ve rapor doğrulamaları PR #44 dalında tekrarlandı, sonuç değişmedi. GV-02b'ye #43 sonrası davranış eklendi. Hata kaydı ve izlenebilirlik özeti güncellendi. |
| 1.6 | #31, #40, #43 kapandı (PR #44 birleşti). Yeni arayüz sonrası regresyon (RG-03) eklendi. GV-04: arayüz değişikliğinde yeni PHP dosyası yok; eklenen çıktıların hepsi sayı ya da `e()` ile kaçışlanmış metin (`veri-guvenligi.md` 1.2). |
