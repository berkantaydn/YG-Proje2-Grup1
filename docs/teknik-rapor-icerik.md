
# Staj ve Sektör Yetkinlik Haritası — Teknik Rapor

**Proje:** Yazılım Geliştirme 1 – Proje 2 / Grup 1  
**Ekip:** Berkant Aydın (Lider), Hilal Akça (Analist), Selin Özbay (Test/Kalite), Çağrı Aydemir (Dokümantasyon/Sunum)  
**İçerik:** Hilal Akça — P2-18a (Issue #34)  
**Düzenleme ve PDF:** Çağrı Aydemir — P2-18 (Issue #36)  
**Hafta:** 4  
**Belge durumu:** Teslim sürümü

## 1. Projenin Amacı ve Kapsamı

Staj ve Sektör Yetkinlik Haritası projesinin amacı,
öğrencilerin sahip oldukları yetkinlikler ile firmaların,
stajların ve sektörlerin beklentilerini karşılaştıran
veritabanı tabanlı bir sistem geliştirmektir.

Sistem; öğrenci, firma, sektör, staj ve yetkinlik
bilgilerinin ilişkisel bir veritabanında yönetilmesini
hedeflemektedir.

Proje kapsamında CRUD işlemleri, yetkinlik karşılaştırması,
staj filtreleme, yetkinlik boşluğu analizi ve raporlama
işlevleri ele alınmaktadır.

Gerçek kişisel veriler yerine sentetik veriler
kullanılmaktadır.

## 2. Paydaşlar ve Kullanıcı Senaryoları

Projenin analiz aşamasında üç temel kullanıcı personası
tanımlanmıştır.

| Persona | Paydaş | Temel ihtiyaç |
|---|---|---|
| P-01 – Deniz | Öğrenci | Yetkinliklerini ve staj beklentilerini karşılaştırmak |
| P-02 – Ece | Firma ve sektör temsilcisi | Staj beklentilerini tanımlamak |
| P-03 – Mert | Koordinatör / Danışman | Yetkinlik taleplerini ve öğrenci eksiklerini incelemek |

Bu personalar analiz amacıyla oluşturulmuş kurgusal
kullanıcılardır. Ayrı kullanıcı hesapları veya yetkilendirme
mekanizmaları tanımlandığı anlamına gelmemektedir.

### 2.1. Kullanıcı hikâyeleri

| Kimlik | Kullanıcı hikâyesi |
|---|---|
| US-01 | Öğrenci profili yönetimi |
| US-02 | Öğrenci yetkinliklerinin yönetilmesi |
| US-03 | Sektör ve firma bilgilerinin yönetilmesi |
| US-04 | Staj bilgilerinin yönetilmesi |
| US-05 | Staj yetkinlik beklentilerinin belirlenmesi |
| US-06 | Yetkinlik boşluklarının analiz edilmesi |
| US-07 | Stajların filtrelenmesi |
| US-08 | Talep edilen yetkinliklerin raporlanması |
| US-09 | Öğrenci yetkinlik eksiklerinin raporlanması |
| US-10 | Yetkinlik sözlüğünün yönetilmesi |

## 3. Sistem Gereksinimleri

Gereksinimler, fonksiyonel ve fonksiyonel olmayan
gereksinimler şeklinde iki grupta ele alınmıştır.

### 3.1. Fonksiyonel gereksinimler (FR)

| Kimlik | Gereksinim | Açıklama |
|---|---|---|
| FR-01 | Öğrenci profili yönetimi | Öğrenci kayıtlarının CRUD işlemleri |
| FR-02 | Öğrenci yetkinlik yönetimi | Yetkinliklerin 1–5 düzeyinde atanması ve güncellenmesi |
| FR-03 | Profil özeti | Öğrencinin yetkinliklerinin görüntülenmesi |
| FR-04 | Yetkinlik sözlüğü | Yetkinlik kayıtlarının yönetilmesi |
| FR-05 | Sektör yönetimi | Sektör kayıtlarının yönetilmesi |
| FR-06 | Firma yönetimi | Sektöre bağlı firma kayıtlarının yönetilmesi |
| FR-07 | Staj yönetimi | Firmalara ait staj kayıtlarının yönetilmesi |
| FR-08 | Staj yetkinlik yönetimi | Stajların minimum yetkinlik beklentilerinin belirlenmesi |
| FR-09 | Yetkinlik boşluğu analizi | Öğrenci ile staj beklentilerinin karşılaştırılması |
| FR-10 | Filtreleme | Stajların yetkinlik, alan, firma, sektör ve minimum düzeye göre filtrelenmesi |
| FR-11 | Yetkinlik talep raporu | Yetkinliklerin talep eden farklı staj sayısına göre sıralanması |
| FR-12 | Öğrenci-yetkinlik boşlukları raporu | Seçilen staj için öğrenci yetkinlik eksiklerinin toplu gösterilmesi |
| FR-13 | Sektör bazlı karşılaştırma | Öğrenci yetkinliklerinin sektör beklentileriyle karşılaştırılması |

FR-13, gereksinim belgesinin 1.1 sürümünde ekip onayına
sunulan bir öneridir. Nihai uygulama durumu ekip
incelemesi sırasında doğrulanmalıdır.

### 3.2. Fonksiyonel olmayan gereksinimler (NFR)

| Kimlik | Gereksinim |
|---|---|
| NFR-01 | Veri bütünlüğünün korunması |
| NFR-02 | İlişkisel silme ve güncelleme kurallarının uygulanması |
| NFR-03 | Sorgu performansı ve sonuç doğruluğu |
| NFR-04 | Kullanıcı girdilerinin doğrulanması ve geri bildirim |
| NFR-05 | Sentetik veri kullanımı ve kişisel veri güvenliği |
| NFR-06 | Hazırlanmış SQL sorgularının kullanılması |
| NFR-07 | Tekrarlanabilir kurulum |
| NFR-08 | Üçüncü normal forma uygun veri modeli |
| NFR-09 | Türkçe karakter desteği |

NFR-06 ile NFR-09 arasındaki maddeler revize gereksinim
belgesinde ekip onayına sunulan ek gereksinimlerdir.

Performans hedefi (sayfaların 2 saniye içinde açılması) final testlerinde ölçülmüştür: 100 öğrenci, 50 staj ve 1000 ilişkiyle en yavaş sayfa 0,04 saniyede açılmıştır (Bölüm 8.1).

## 4. Veri Modeli

Veritabanı şeması 7 tablo ve toplam 33 sütundan
oluşmaktadır.

### 4.1. Tablolar

| Tablo | Sütun sayısı | Görevi |
|---|---:|---|
| sektor | 3 | Sektör bilgilerinin saklanması |
| yetkinlik | 4 | Ortak yetkinlik sözlüğünün saklanması |
| ogrenci | 7 | Öğrenci profil bilgilerinin saklanması |
| firma | 5 | Sektörlere bağlı firmaların saklanması |
| staj | 8 | Firmaların staj fırsatlarının saklanması |
| ogrenci_yetkinlik | 3 | Öğrencilerin yetkinlik ve düzeylerinin saklanması |
| staj_yetkinlik | 3 | Stajların minimum yetkinlik beklentilerinin saklanması |
| Toplam | 33 | |

### 4.2. Tablo ilişkileri

Şekil 1, varlıkları ve ilişkileri kavramsal düzeyde (Chen gösterimi) gösterir. Tablo, anahtar ve kardinalite düzeyindeki mantıksal diyagram `docs/er/er-diyagrami-v1.md` belgesindedir.

![Şekil 1 — Kavramsal ER diyagramı](er/er-kavramsal-chen.drawio.svg)


- Sektör – Firma: Bire çok (1:N)
- Firma – Staj: Bire çok (1:N)
- Öğrenci – Yetkinlik: Çoktan çoğa (N:M)
- Staj – Yetkinlik: Çoktan çoğa (N:M)

Çoktan çoğa ilişkiler ogrenci_yetkinlik ve
staj_yetkinlik ara tabloları üzerinden kurulmaktadır.

Bu ara tablolarda bileşik birincil anahtar kullanılarak
aynı yetkinliğin aynı öğrenciye veya staja birden fazla
kez atanması engellenmektedir.

### 4.3. Veri bütünlüğü

Veritabanı şemasında aşağıdaki kısıtlar bulunmaktadır:

- 7 PRIMARY KEY
- 6 FOREIGN KEY
- 5 UNIQUE
- 5 CHECK
- 2 bileşik birincil anahtar

Öğrenci numarası, e-posta, sektör adı, firma adı ve
yetkinlik adı için benzersizlik kısıtları tanımlanmıştır.

Yetkinlik düzeyleri 1–5 arasında sınırlandırılmıştır.
Öğrenci sınıf bilgisi boş bırakılabilir veya 1–6 arasında
bir değer alabilir.

Staj durumu yalnızca acik veya kapali değerini alabilir.
Her iki tarih girildiğinde bitiş tarihi başlangıç
tarihinden önce olamaz.

## 5. Normalizasyon Analizi

Veritabanı tasarımı, veri tekrarını azaltmak ve veri
bütünlüğünü korumak amacıyla 1NF, 2NF ve 3NF kurallarına
göre değerlendirilmiştir.

### 5.1. Birinci normal form (1NF)

Her sütunda tek bir değer tutulmaktadır. Tekrarlayan
alanlar ve çok değerli sütunlar kullanılmamaktadır.

Öğrencilerin birden fazla yetkinliği ayrı satırlar
halinde ogrenci_yetkinlik tablosunda saklanmaktadır.

### 5.2. İkinci normal form (2NF)

Anahtar dışındaki alanlar birincil anahtarın tamamına
bağımlıdır.

ogrenci_yetkinlik tablosundaki duzey alanı,
ogrenci_id ve yetkinlik_id alanlarının birleşimine
bağlıdır.

Benzer şekilde staj_yetkinlik tablosundaki min_duzey
alanı, staj_id ve yetkinlik_id alanlarının birleşimine
bağlıdır.

Bu nedenle bileşik anahtarlı tablolarda kısmi bağımlılık
bulunmamaktadır.

### 5.3. Üçüncü normal form (3NF)

Anahtar dışındaki alanlar arasında geçişli bağımlılık
oluşturulmaması hedeflenmiştir.

Örneğin sektör adı firma tablosunda tekrar saklanmak
yerine sektor tablosunda tutulmakta ve sektor_id
üzerinden ilişkilendirilmektedir.

Tanımlanan fonksiyonel bağımlılıklar kapsamında yedi
tablonun 3NF koşullarını karşıladığı değerlendirilmiştir.

Serbest metin olarak tutulan kategori, bölüm, şehir ve
alan bilgilerinde farklı yazımlar oluşabilir. Bu durum
doğrudan bir 3NF ihlali değildir ancak filtreleme
tutarlılığı açısından gelecekte iyileştirilebilir.

## 6. Önemli SQL Sorguları

### 6.1. Sektöre göre staj filtreleme

```sql
SELECT s.baslik, f.ad AS firma_ad,
       sk.ad AS sektor_ad, s.alan
FROM staj s
JOIN firma f ON f.firma_id = s.firma_id
JOIN sektor sk ON sk.sektor_id = f.sektor_id
WHERE sk.ad = 'Yazılım';
```

Bu sorgu staj, firma ve sektör tablolarını JOIN
işlemleriyle birleştirerek yazılım sektöründeki
stajları listeler.

Belgelenen test sonucunda 4 staj listelenmiştir.

### 6.2. Sektör ve alan filtreleme

```sql
SELECT s.baslik, f.ad AS firma_ad,
       sk.ad AS sektor_ad, s.alan
FROM staj s
JOIN firma f ON f.firma_id = s.firma_id
JOIN sektor sk ON sk.sektor_id = f.sektor_id
WHERE sk.ad = 'Yazılım'
AND s.alan = 'backend';
```

Birden fazla filtre AND mantığıyla uygulanmaktadır.

Belgelenen test sonucunda 2 staj listelenmiştir.

### 6.3. Yetkinlik ve minimum düzey filtreleme

```sql
SELECT s.baslik, y.ad, sy.min_duzey
FROM staj s
JOIN staj_yetkinlik sy
    ON sy.staj_id = s.staj_id
JOIN yetkinlik y
    ON y.yetkinlik_id = sy.yetkinlik_id
WHERE y.ad = 'SQL'
AND sy.min_duzey >= 3;
```

Bu sorgu SQL yetkinliğini minimum 3 ve üzeri düzeyde
talep eden stajları listeler.

Yetkinlik ve minimum düzey koşulları aynı yetkinlik
kaydı üzerinde değerlendirilmektedir.

Belgelenen test sonucunda 4 staj listelenmiştir.

### 6.4. Yetkinlik talep raporu

```sql
SELECT y.yetkinlik_id, y.ad, y.kategori,
       COUNT(DISTINCT sy.staj_id) AS staj_sayisi
FROM yetkinlik y
LEFT JOIN staj_yetkinlik sy
    ON sy.yetkinlik_id = y.yetkinlik_id
GROUP BY y.yetkinlik_id, y.ad, y.kategori
ORDER BY staj_sayisi DESC, y.ad ASC;
```

COUNT(DISTINCT) ile her yetkinliği talep eden farklı
stajların sayısı hesaplanmaktadır.

LEFT JOIN sayesinde talep edilmeyen yetkinliklerin de
raporda yer alması sağlanmaktadır.

Sonuçlar talep sayısına göre azalan, eşitlik durumunda
yetkinlik adına göre alfabetik olarak sıralanmaktadır.

Sentetik verilerle gerçekleştirilen testte 12 yetkinlik
listelenmiş ve SQL yetkinliğinin 5 farklı staj
tarafından talep edildiği doğrulanmıştır.

Bu sorgular sabit değerli SQL test örnekleridir.
Uygulamada kullanıcı girdileri PDO parametreleri
üzerinden sorgulara aktarılmalıdır.

### 6.5. Yetkinlik boşluğu analizi

Gereksinim belgesinde öğrenci ve staj yetkinliklerinin
karşılaştırılması için üç durum tanımlanmıştır:

- Karşılanan: Öğrenci düzeyi minimum beklentiye eşit
  veya daha yüksektir.
- Yetersiz: Öğrencinin yetkinlik kaydı vardır ancak
  düzeyi minimum beklentinin altındadır.
- Bulunmayan: Öğrencinin ilgili yetkinlik kaydı yoktur.

Örnek karşılaştırma:

| Yetkinlik | Beklenen düzey | Öğrenci düzeyi | Durum |
|---|---:|---:|---|
| SQL | 4 | 2 | Yetersiz |
| PHP | 3 | 3 | Karşılanan |
| Docker | 2 | Kayıt yok | Bulunmayan |

Bu tablo karşılaştırma mantığını açıklayan örnek bir
senaryodur; nihai uygulama test sonucu değildir.

## 7. Teknoloji ve Tasarım Kararları

### 7.1. Kullanılan teknolojiler

| Katman | Teknoloji |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Veritabanı hedefi | MySQL 8 |
| Yerel veritabanı | MariaDB |
| Veritabanı bağlantısı | PHP PDO |
| Yerel geliştirme | XAMPP |
| Veritabanı yönetimi | phpMyAdmin |
| Sürüm kontrolü | Git ve GitHub |

### 7.2. Neden PHP, PDO ve MariaDB?

Projenin temel odağı veri modeli, CRUD işlemleri,
ilişkisel sorgular ve raporlamadır.

PHP, sunucu tarafındaki işlemlerin sade bir yapıda
gerçekleştirilmesine olanak sağlamaktadır.

PDO, prepare() ve execute() yöntemleriyle parametreli
sorguların kullanılmasını sağlayarak SQL enjeksiyonu
riskinin azaltılmasına yardımcı olmaktadır.

XAMPP; Apache, PHP, MariaDB ve phpMyAdmin araçlarını
tek geliştirme ortamında sunarak ekip üyelerinin
kurulum sürecini kolaylaştırmaktadır.

SQL dosyaları MySQL 8 ve MariaDB uyumluluğu hedeflenerek
hazırlanmıştır. Veritabanında InnoDB motoru,
utf8mb4 karakter kümesi ve utf8mb4_unicode_ci
karşılaştırma düzeni kullanılmaktadır.

### 7.3. Neden yedi tablo?

Beş temel varlık ayrı tablolarda saklanmaktadır:

- Öğrenci
- Yetkinlik
- Sektör
- Firma
- Staj

Öğrenci–yetkinlik ve staj–yetkinlik arasındaki çoktan
çoğa ilişkileri yönetmek için iki ara tablo eklenmiştir.

Bu tasarım veri tekrarını azaltmakta, ilişkisel veri
bütünlüğünü desteklemekte ve yetkinlik düzeylerinin
bağımsız olarak yönetilmesini sağlamaktadır.

### 7.4. ON DELETE kararları

| Üst tablo | Bağlı tablo | Silme kuralı |
|---|---|---|
| sektor | firma | RESTRICT |
| firma | staj | CASCADE |
| ogrenci | ogrenci_yetkinlik | CASCADE |
| staj | staj_yetkinlik | CASCADE |
| yetkinlik | ogrenci_yetkinlik | RESTRICT |
| yetkinlik | staj_yetkinlik | RESTRICT |

CASCADE, üst kayda bağımlı olan kayıtların üst kayıt
silindiğinde otomatik olarak kaldırılmasını sağlar.

RESTRICT, ilişkili kayıtlar bulunduğunda üst kaydın
silinmesini engeller.

Bir sektörün bağlı firmaları veya bir yetkinliğin
bağlı öğrenci ve staj kayıtları varsa silme işlemi
engellenmektedir.

Firma silindiğinde bağlı stajlar ve bu stajların
yetkinlik beklentileri de silinmektedir. Bu nedenle
firma silme işlemi öncesinde kullanıcıya sonuçların
bildirilmesi önemlidir.

Tüm yabancı anahtarlarda ON UPDATE CASCADE
tanımlanmıştır.

### 7.5. Güvenlik kararları

- PDO prepare() ve execute() kullanılması.
- Kullanıcı girdilerinin doğrulanması.
- Geçersiz filtre değerlerinin reddedilmesi.
- Kullanıcı girdilerinin doğrudan SQL metnine eklenmemesi.
- Gerçek kişisel veriler yerine sentetik veri kullanılması.
- .env dosyasının sürüm kontrolüne dahil edilmemesi.
- Veritabanı kısıtlarıyla veri bütünlüğünün korunması.

## 8. Belgelenmiş Test Sonuçları

P2-11 (Issue #27) kapsamında gerçekleştirilen filtreleme
testlerinin sonuçları aşağıda verilmiştir.

| Test | Beklenen | Gerçekleşen | Durum |
|---|---|---|---|
| Filtresiz listeleme | 8 staj | 8 staj | Başarılı |
| Yazılım sektörü | 4 staj | 4 staj | Başarılı |
| Yazılım ve backend | 2 staj | 2 staj | Başarılı |
| SQL ve minimum düzey 3 | 4 staj | 4 staj | Başarılı |
| Beş filtrenin birlikte kullanılması | 1 staj | 1 staj | Başarılı |
| Uyumsuz firma ve sektör | Sonuç bulunamadı | Sonuç bulunamadı | Başarılı |
| Geçersiz firma kimliği | Hata mesajı | Geçersiz filtre değeri | Başarılı |
| Filtreleri temizleme | 8 staj | 8 staj | Başarılı |
| Staj detay bağlantısı | Detay sayfası | Detay sayfası | Başarılı |

sorgu-ornekleri.md belgesinde kayıtlı dokuz filtreleme
testinin tamamı başarılı olarak raporlanmıştır.

Bu sonuçlar ilgili görev kapsamında gerçekleştirilen
testlere aittir ve projenin bütün işlevlerinin nihai
olarak doğrulandığı anlamına gelmemektedir.

### 8.1. Final test sonuçları (P2-16)

Final testleri 08.12.2026'da, depo boş bir klasöre klonlanıp veritabanı `sql/schema.sql` ve `sql/seed.sql` ile sıfırdan kurularak yapılmıştır. Ayrıntılar ve her gereksinimin hangi testlerle doğrulandığı `izlenebilirlik-matrisi.md` belgesindedir.

| Test grubu | Kapsam | Sonuç |
|---|---|---|
| Gereksinim kabul kriterleri | 13 fonksiyonel gereksinimin 42 kabul kriteri | **42 / 42 geçti** |
| Fonksiyonel olmayan gereksinimler | 9 NFR | 7 geçti, 2 kısmen geçti (NFR-01, NFR-09; ikisi de ı/I sınırı) |
| Temiz kurulum (KR-04) | 7 tablo, örnek veri 4/12/9/6/8/31/27, 25 sayfanın hepsi açılıyor | Geçti |
| Veritabanı kısıtları (`sql/test-kisit.sql`) | 30 kontrol, iki SQL modunda | Uygulama modunda 29 / 30; phpMyAdmin modunda 27 / 30 |
| Ekran testleri | Hafta 2–3: 41 test; Hafta 4: 34 test, çoğu birden fazla girdiyle | Hafta 2–3: 40 / 41; Hafta 4: 33 / 34 (kalan ikisi ı/I sınırı: UY-20, UY-51b) |
| Raporların bağımsız doğrulaması | 324 rapor kontrolü, 19.110 filtre kombinasyonu, talep raporu | 0 fark |
| Performans | 100 öğrenci, 50 staj, 30 yetkinlik, 1000 ilişki | En yavaş sayfa 0,04 sn (hedef 2 sn) |
| Güvenli sorgu incelemesi | 39 PHP dosyası | Kullanıcı girdisi hiçbir yerde SQL metnine eklenmiyor |
| Geliştiricilerin otomatik testleri | Öğrenci ve sektör ekranları (45 kontrol, PR #38); yetkinlik atama ekranları (64 kontrol, PR #37) | Hepsi geçti |

**Bilinen sınır:** `utf8mb4_unicode_ci` harmanlaması Türkçe "ı" ile "I" harflerini aynı saymaz; bu yüzden "Yazılım" varken "YAZILIM" ayrı kayıt olarak eklenebilir (DB-14, UY-20, UY-51b). Diğer büyük/küçük harf ve ç/c, ş/s, ö/o farkları doğru biçimde aynı sayılır. Ekip kararıyla (`sema-v1.md`, karar 3) bu sınır kabul edilmiştir.

**Testlerde bulunan ve düzeltilen hatalar:** Final testlerinde bulunan üç hata PR #44 ile düzeltilmiş, Test/Kalite rolü tarafından yeniden test edilerek doğrulanmıştır (`izlenebilirlik-matrisi.md` v1.1, `test-plani.md` v1.5). Açık hata kaydı kalmamıştır.

- **#31** (UY-41): `public/staj-filtre.php` ve `src/staj_filtre.php` `<?php` etiketinden önce boş satırla başlıyordu. Boş satırlar kaldırıldı; çıktı tamponu kapalı sunucuda yanıt artık `<!DOCTYPE` ile başlıyor.
- **#43** (UY-68): Öğrenci ad, soyad ve bölüm alanları rakam ve işaret kabul ediyordu. Ad ve soyad artık harfle başlamalı ve yalnızca harf, boşluk, tire, kesme işareti ve nokta içerebilir; bölümde rakam kullanılamaz. Yeniden testte 12 hatalı girdi reddedildi, Türkçe adlar dahil 14 geçerli girdi kabul edildi. Firma şehrindeki aynı sorun (UY-67) PR #42 ile düzeltilmiştir.
- **#40:** Bu raporun eski taslağında Bölüm 9 iki kez yazılmıştı; tekrar kaldırıldı.

## 9. Bireysel Katkılar

Her üye esas rolünün yanında geliştirici olarak kod ve SQL katkısı vermiştir. Bütün katkılar GitHub'da issue, commit ve onaylı pull request (PR) olarak izlenebilir; `main` dalına yalnızca en az bir onay almış PR'lar birleştirilmiştir.

### 9.1. Berkant Aydın — Lider

Ekibin lideri olarak görevleri issue'lara böldüm, depoyu ve "her değişiklik PR ile, en az bir onayla" kuralını kurdum ve PR'ları inceleyip birleştirdim. Birinci hafta P2-05 kapsamında proje iskeletini, teknoloji kararını ve şema taslağını hazırladım. İkinci hafta P2-06 (Issue #10) kapsamında şema v1'i ve karar belgesini yazdım; bütün sayfaların kullandığı ortak şablonu, veritabanı hatalarını anlaşılır mesaja çeviren `src/hata.php` dosyasını ve katı SQL modunu ekledim, staj CRUD sayfalarını kodladım. Üçüncü hafta P2-12 (Issue #25) kapsamında öğrenci–staj eşleştirme, öğrenci–sektör karşılaştırma ve staj boşluk raporu ekranlarını yazdım; test sırasında bulunan menü ve README sorunlarını (Issue #21, #22) giderdim. P2-20 (Issue #33) kapsamında stajların beklediği ve öğrencilerin sahip olduğu yetkinliklerin uygulama içinden yönetildiği atama ekranlarını geliştirip 64 otomatik kontrolle test ettim. Son haftada final testlerinde bulunan üç hatayı (#31, #40, #43) düzelttim (PR #44). Birleştirme sırasında çıkan belge çakışmalarını iki tarafın içeriğini koruyarak çözdüm.

### 9.2. Hilal Akça — Analist

Projenin analist rolünde kullanıcı ihtiyaçlarının belirlenmesi, gereksinimlerin tanımlanması ve teknik dokümantasyon çalışmalarında görev aldım. Birinci hafta P2-01, P2-02 ve P2-03 (Issue #2) kapsamında kullanıcı senaryolarını, gereksinimleri, kabul kriterlerini ve veri sözlüğünü hazırladım. İkinci hafta P2-07 kapsamında veritabanı şemasını 1NF, 2NF ve 3NF kurallarına göre değerlendirdim; P2-08 ve P2-09 kapsamında `seed.sql` dosyası ve Yetkinlik CRUD işlemleri üzerinde çalıştım. DB-23 hata düzeltmesi kapsamında 1264 hata kodu desteğinin eklenmesine katkı sağladım. Üçüncü hafta P2-11 (Issue #27) kapsamında JOIN sorguları, staj filtreleme ve yetkinlik talep raporu üzerinde çalıştım; filtreleme testlerinin sonuçlarını ve ilgili güvenlik kurallarını `sorgu-ornekleri.md` dosyasında belgeledim. Dördüncü hafta P2-18a (Issue #34) kapsamında analiz, veri modeli, normalizasyon, sorgu örnekleri ve tasarım kararlarını bu raporun içeriğinde bir araya getirdim.

### 9.3. Selin Özbay — Test/Kalite

Projede test ve kalite sorumlusu olarak çalıştım. Hafta 1'de test planının iskeletini ve ilk negatif test fikirlerini hazırladım (Issue #1). Hafta 2'de 28 veri tabanı kısıt testini phpMyAdmin'de tek tıkla çalışan bir betiğe (`sql/test-kisit.sql`) dönüştürüp iki SQL modunda çalıştırdım, Firma ekranlarını yazdım ve bütün ekranları test ettim (Issue #13, #16, PR #18, #23). Hafta 3'te ekibin rapor ve filtre ekranlarını, onların sorgularını kullanmadan bağımsız olarak doğruladım (324 rapor kontrolü, 19.110 filtre kombinasyonu) ve 28 PHP dosyasını güvenli sorgu açısından inceleyip veri güvenliği notunu yazdım (Issue #28, PR #32). Hafta 4'te uygulamayı sıfırdan kurup bütün ekranları yeniden test ettim, performansı hedef veri hacmiyle ölçtüm ve izlenebilirlik matrisini hazırladım (Issue #35). Bulduğum hataları issue olarak açtım (#15, #16, #17, #21, #22, #31, #40, #43) ve düzeltildikten sonra yeniden test ederek kapattım. Ekip arkadaşlarımın PR'larını test sonuçlarıyla birlikte inceledim.

*(Metin: `izlenebilirlik-matrisi.md`, Bölüm 5.)*

### 9.4. Çağrı Aydemir — Dokümantasyon/Sunum

Dokümantasyon ve sunum rolünde belgelerin yanı sıra kod ve test katkısı da verdim. Birinci hafta (Issue #3) README'yi ve kurulum bölümünü yazdım; tablo başına yedi CSV'den oluşan sentetik örnek veriyi şemanın kısıtlarına karşı test ederek hazırladım, bu veri daha sonra `seed.sql`'in temeli oldu. İkinci hafta (Issue #14, #17) ana sayfayı ve stajın firmasını, sektörünü ve beklenen yetkinliklerini gösteren staj detay sayfasını kodladım; kullanım akışı ve hata mesajları belgelerini yazdım ve kurulumu README'yi izleyerek sıfırdan XAMPP üzerinde doğruladım. Üçüncü hafta (Issue #29) sektör ve öğrenci CRUD sayfalarını yazdım; firması olan sektörün silinememesini ve tekrar eden öğrenci numarası ile e-postanın anlaşılır mesajla engellenmesini sağladım, bu ekranları 45 otomatik kontrolle test ettim. Öğrenci ve sektör listelerine eşleştirme ekranlarına giden kısayollar ekleyerek ekranları birbirine bağladım (P2-15). Dördüncü hafta (Issue #36) README'nin son hâlini, 20 ekranı kapsayan kullanıcı kılavuzunu, bu raporun PDF sürümünü ve sunumu hazırladım. Ayrıca ekip arkadaşlarımın PR'larını yerelde deneyerek inceledim ve onayladım.

### 9.5. Katkı kanıtları (birleştirilmiş PR'lar)

| Üye | Pull Request | Katkı |
|---|---|---|
| Berkant Aydın | — (doğrudan, Hafta 1) | P2-05: Proje iskeleti, teknoloji kararı, şema taslağı |
| | [PR #11](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/11) | P2-06, P2-09: Şema v1, ortak şablon, hata mesajları, staj CRUD |
| | [PR #26](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/26) | P2-12: Eşleştirme, sektör karşılaştırma, boşluk raporu; menü ve README düzeltmeleri |
| | [PR #37](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/37) | P2-20: Staj ve öğrenci yetkinlik atama ekranları |
| | [PR #44](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/44) | Final test hatalarının düzeltilmesi (#31, #40, #43) |
| Hilal Akça | [PR #6](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/6) | P2-01, P2-02, P2-03: Kullanıcı senaryoları, gereksinimler, veri sözlüğü |
| | [PR #19](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/19) | P2-07, P2-08, P2-09: Normalizasyon, `seed.sql`, Yetkinlik CRUD |
| | [PR #24](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/24) | DB-23: 1264 hata kodu desteği |
| | [PR #30](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/30) | P2-11: JOIN sorguları, staj filtreleme, talep raporu |
| | [PR #39](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/39) | P2-18a: Teknik rapor içeriği |
| Selin Özbay | [PR #7](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/7) | P2-04: Test planı iskeleti |
| | [PR #8](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/8) | P2-04: Kavramsal ve mantıksal ER diyagramı v1 |
| | [PR #18](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/18) | P2-08, P2-09: Şema kısıt testleri, Firma CRUD |
| | [PR #23](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/23) | P2-13: Hafta 2 ekran, örnek veri ve kurulum testleri |
| | [PR #32](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/32) | P2-13, P2-14: Eşleştirme, filtre, rapor testleri; veri güvenliği notu |
| | [PR #41](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/41) | P2-16: Final testleri ve izlenebilirlik matrisi |
| | [PR #42](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/42) | Firma şehri doğrulaması (UY-67) |
| | [PR #45](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/45) | Arayüz: hat haritası tasarımı ve gündüz/gece teması |
| | [PR #46](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/46) | P2-16: PR #44 düzeltmelerinin yeniden testi |
| Çağrı Aydemir | [PR #5](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/5) | P2-17: README ve kurulum bölümü |
| | [PR #9](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/9) | README'ye ER ve belge bağlantıları; sentetik örnek veri (7 CSV) |
| | [PR #20](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/20) | P2-10: Ana sayfa, staj detay, kullanım akışı, hata mesajları, kurulum düzeltmesi |
| | [PR #38](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/38) | P2-10, P2-15: Öğrenci ve sektör CRUD, entegrasyon, belge güncellemeleri |
| | [PR #47](https://github.com/berkantaydn/YG-Proje2-Grup1/pull/47) | P2-17, P2-18, P2-19: README son hâli, kullanıcı kılavuzu, teknik rapor PDF'i, sunum |

## 10. Sonuç

Proje kapsamında öğrenci yetkinlikleri ile staj ve
sektör beklentilerinin karşılaştırılmasını destekleyen
ilişkisel bir veri modeli tasarlanmıştır.

Yedi tablodan oluşan veritabanı şeması normalizasyon,
ilişkisel bütünlük ve veri kısıtları açısından
değerlendirilmiştir.

Uygulama; beş temel kayıt türü için CRUD ekranlarını, öğrenci ve staj yetkinliklerinin atanmasını, öğrenci–staj eşleştirmeyi, öğrenci–sektör karşılaştırmayı, staj boşluk raporunu, staj filtrelemeyi ve yetkinlik talep raporunu içermektedir. Arayüz, uygulamanın kayıt → atama → rapor akışını üç hatlı bir harita olarak gösterir; gündüz ve gece görünümü vardır (PR #45). Bütün sorgular PDO hazırlanmış sorgularıyla çalışmakta, kullanıcı girdisi SQL metnine eklenmemektedir.

Final testlerinde 13 fonksiyonel gereksinimin 42 kabul kriterinin tamamı geçmiş, raporlar bağımsız hesaplamayla doğrulanmış ve en yavaş sayfa 0,04 saniyede açılmıştır. Testlerde bulunan hatalar (#31, #40, #43) düzeltilip yeniden test edilmiş, açık hata kaydı kalmamıştır. Tek bilinen sınır, uygulamanın işlevini engellemeyen Türkçe "ı/I" karşılaştırmasıdır (Bölüm 8.1).

Uygulamanın kurulumu README'de, ekranların kullanımı kullanıcı kılavuzunda (`docs/kullanici-kilavuzu.md`, PDF sürümü `docs/teslim/kullanici-kilavuzu.pdf`) anlatılmıştır.

## 11. Kaynaklar

- docs/gereksinimler.md
- docs/kullanici-senaryolari.md
- docs/normalizasyon.md
- docs/sema-v1.md
- docs/sorgu-ornekleri.md
- docs/teknoloji-karari.md
- sql/schema.sql
- docs/test-plani.md
- docs/izlenebilirlik-matrisi.md
- docs/veri-guvenligi.md
- docs/eslestirme-raporlari.md
- docs/hata-mesajlari.md
- docs/kullanici-kilavuzu.md
- docs/er/er-diyagrami-v1.md
- GitHub Issue #2, #10, #13, #25, #27, #28, #29, #31, #33, #34, #35, #36, #40, #43; PR #44, #45, #46
