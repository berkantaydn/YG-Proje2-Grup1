# Staj ve Sektör Yetkinlik Haritası

**Yazılım Geliştirme — Proje 2 · Grup 1**

Öğrencilerin yetkinliklerini, firmaların staj pozisyonlarında beklediği yetkinliklerle karşılaştıran web uygulaması. Projenin odağı arayüz değil; doğru veri modeli, veri bütünlüğü, CRUD işlemleri, JOIN sorguları ve karar vermeyi destekleyen raporlardır.

---

## İçindekiler

- [Proje amacı](#proje-amacı)
- [Ekip ve roller](#ekip-ve-roller)
- [Kullanılan teknolojiler](#kullanılan-teknolojiler)
- [Klasör yapısı](#klasör-yapısı)
- [Kurulum](#kurulum)
  - [Sık karşılaşılan hatalar](#sık-karşılaşılan-hatalar)
- [Uygulama ekranları](#uygulama-ekranları)
- [Veritabanı özeti](#veritabanı-özeti)
- [ER diyagramı](#er-diyagramı)
- [Örnek veri](#örnek-veri)
- [Teslim belgeleri](#teslim-belgeleri)
- [Belgeler](#belgeler)
- [Çalışma kuralları](#çalışma-kuralları)

---

## Proje amacı

Sistem üç tür kullanıcının ihtiyacına cevap verir:

| Kullanıcı | İhtiyaç |
|---|---|
| Öğrenci | Kendi yetkinliklerini ve düzeylerini kaydetmek, staj beklentileriyle karşılaştırmak |
| Staj koordinatörü / danışman | Öğrencilerin güçlü ve eksik oldukları yetkinlikleri toplu olarak görmek |
| Firma / sektör temsilcisi | Bir staj pozisyonu için beklenen yetkinlikleri ve minimum düzeyleri tanımlamak |

Temel işlevler:

- Öğrenci, firma, sektör, staj ve yetkinlik kayıtları için CRUD
- Öğrenci yetkinlikleri ve staj pozisyonlarının beklediği yetkinlikler (1–5 düzey)
- **Yetkinlik boşluğu analizi:** seçilen öğrenci ile pozisyon karşılaştırılır; eşleşen ve eksik yetkinlikler listelenir
- Teknoloji, alan, firma, yetkinlik ve düzeye göre filtreleme
- Raporlar (ör. en çok talep edilen yetkinlikler, öğrenci–yetkinlik boşlukları)

## Ekip ve roller

Tüm üyeler esas rollerinin yanında geliştiricidir ve kod/SQL katkısı üretir.

| Üye | Esas rol | Sorumluluk |
|---|---|---|
| Berkant Aydın | Lider | Kapsam, issue/PR yönetimi, koordinasyon, teslim |
| Hilal Akça | Analist | Paydaş analizi, gereksinimler, veri sözlüğü, kabul kriterleri |
| Selin Özbay | Test/Kalite | Test planı, veri bütünlüğü testleri, negatif testler |
| Çağrı Aydemir | Dokümantasyon/Sunum | ER, kurulum kılavuzu, teknik rapor, kullanıcı kılavuzu, demo |

## Kullanılan teknolojiler

| Katman | Teknoloji |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Veritabanı | MySQL 8 / MariaDB (XAMPP) |
| Veritabanı bağlantısı | PHP PDO (hazırlanmış sorgular) |
| Yerel geliştirme | XAMPP (Apache + PHP + MariaDB) |
| Veritabanı yönetimi | phpMyAdmin |

Seçimlerin gerekçesi için: [docs/teknoloji-karari.md](docs/teknoloji-karari.md)

## Klasör yapısı

```
.
├── docs/
│   ├── teslim/                  Teslim edilen PDF'ler
│   │   ├── kullanici-kilavuzu.pdf
│   │   ├── teknik-rapor.pdf
│   │   └── sunum.pdf
│   ├── kullanici-kilavuzu.md    Her ekranın amacı ve kullanımı (PDF'in kaynağı)
│   ├── teknik-rapor-icerik.md   Teknik rapor (PDF'in kaynağı)
│   ├── sunum-ve-demo.md         Sunum akışı, canlı demo adımları, olası sorular
│   ├── kullanim-akisi.md        Senaryolarla adım adım kullanım
│   ├── hata-mesajlari.md        Ekranlardaki mesajlar ve çözümleri
│   ├── teknoloji-karari.md      Teknoloji seçimi ve çalışma kuralları
│   ├── kullanici-senaryolari.md Personalar, kullanıcı hikâyeleri, senaryolar
│   ├── gereksinimler.md         Fonksiyonel / fonksiyonel olmayan gereksinimler
│   ├── veri-sozlugu.md          Tablolar, alanlar, kısıtlar
│   ├── normalizasyon.md         1NF, 2NF, 3NF analizi
│   ├── sema-v1.md               Şema v1 karar kaydı
│   ├── sorgu-ornekleri.md       JOIN sorguları ve filtre testleri
│   ├── eslestirme-raporlari.md  Eşleştirme ve rapor ekranlarının kuralları
│   ├── test-plani.md            Test planı ve test sonuçları
│   ├── izlenebilirlik-matrisi.md Gereksinim–test matrisi, final testleri
│   ├── veri-guvenligi.md        Güvenli sorgu incelemesi, veri minimizasyonu
│   ├── ekran-goruntuleri/       Belgelerdeki ekran görüntüleri (kilavuz/ alt klasörü dahil)
│   └── er/
│       ├── er-diyagrami-v1.md           ER açıklaması + mantıksal ER (Mermaid)
│       └── er-kavramsal-chen.drawio.svg Kavramsal ER (Chen) görseli
├── sql/
│   ├── schema.sql           Veritabanı şeması (7 tablo)
│   ├── seed.sql             Sentetik örnek veri
│   └── test-kisit.sql       Şema kısıt testleri (test planı)
├── src/                     PHP kodları (tarayıcıdan doğrudan açılmaz)
│   ├── config.php           Ayarları .env dosyasından okur
│   ├── db.php               PDO bağlantısı: db() fonksiyonu, katı SQL modu
│   ├── layout.php           Ortak sayfa şablonu, menü, mesaj kutuları
│   ├── hata.php             Veritabanı hatalarını anlaşılır mesaja çevirir
│   ├── ogrenci.php          Öğrenci CRUD sorguları ve form denetimi
│   ├── yetkinlik.php        Yetkinlik CRUD sorguları ve form denetimi
│   ├── sektor.php           Sektör CRUD sorguları ve form denetimi
│   ├── firma.php            Firma CRUD sorguları ve form denetimi
│   ├── staj.php             Staj CRUD sorguları ve form denetimi
│   ├── staj_detay.php       Staj detayı: firma, sektör, beklenen yetkinlikler
│   ├── yetkinlik_atama.php  Öğrenci yetkinlikleri ve staj beklentileri
│   ├── eslestirme.php       Eşleştirme, sektör karşılaştırma, boşluk raporu sorguları
│   ├── staj_filtre.php      Staj filtreleme sorguları
│   └── yetkinlik_raporu.php Yetkinlik talep raporu sorgusu
├── public/                  Tarayıcıdan erişilen sayfalar
│   ├── index.php            Ana sayfa
│   ├── css/stil.css         Ortak arayüz stili (hat haritası, gündüz/gece)
│   ├── ogrenci.php, ogrenci-form.php, ogrenci-sil.php        Öğrenciler
│   ├── yetkinlik.php, yetkinlik-form.php, yetkinlik-sil.php  Yetkinlikler
│   ├── sektor.php, sektor-form.php, sektor-sil.php           Sektörler
│   ├── firma.php, firma-form.php, firma-sil.php              Firmalar
│   ├── staj.php, staj-form.php, staj-sil.php, staj-detay.php Stajlar
│   ├── ogrenci-yetkinlik.php, staj-yetkinlik.php             Yetkinlik atama
│   ├── eslestirme.php, sektor-karsilastirma.php, bosluk-raporu.php  Eşleştirme ve raporlar
│   ├── staj-filtre.php, talep-raporu.php                     Filtre ve talep raporu
│   └── baglanti-testi.php   Veritabanı bağlantı testi
├── data/
│   └── seed-taslak/         Örnek verinin tablo başına CSV sürümü
├── .env.example             Ayar şablonu
└── .gitignore
```

## Kurulum

Adımları sırayla uygulayın. Toplam süre yaklaşık 10 dakikadır.

### Gereksinimler

- [XAMPP](https://www.apachefriends.org/) (Apache, PHP 8 ve MariaDB içerir). Varsayılan yer olan `C:\xampp` klasörüne kurun.
  Komut satırından kurmak için (yönetici PowerShell): `winget install --id ApacheFriends.Xampp.8.2 -e`. `C:\xampp` klasörü eski bir kurulumdan kalmışsa kurulumdan önce adını değiştirin (ör. `C:\xampp-eski`), içindeki projeyi kurulumdan sonra yeni `htdocs` klasörüne taşıyın.
- Git veya GitHub Desktop

### 1. XAMPP'ı başlatın

XAMPP Control Panel'i açın ve **Apache** ile **MySQL** satırlarında **Start**'a basın. İki satırın adı da yeşil görünmelidir. Biri kırmızı kalıyorsa: [Sık karşılaşılan hatalar](#sık-karşılaşılan-hatalar).

### 2. Projeyi `htdocs` klasörüne klonlayın

Apache yalnızca XAMPP'ın `htdocs` klasöründeki dosyaları sunar. Projeyi oraya klonlayın:

```
C:\xampp\htdocs\YG-Proje2-Grup1
```

GitHub Desktop ile: **File → Clone repository → URL** sekmesine `https://github.com/berkantaydn/YG-Proje2-Grup1` yazın, **Local path** alanını `C:\xampp\htdocs\YG-Proje2-Grup1` yapın ve **Clone**'a basın.

Komut satırıyla:

```bash
cd C:\xampp\htdocs
git clone https://github.com/berkantaydn/YG-Proje2-Grup1.git
```

### 3. `.env` dosyasını oluşturun

Proje kökündeki `.env.example` dosyasını kopyalayın ve kopyanın adını `.env` yapın. XAMPP varsayılan ayarlarıyla (kullanıcı `root`, şifre boş) içeriği değiştirmeye gerek yoktur.

```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=staj_yetkinlik
DB_USER=root
DB_PASS=
```

> Windows dosya uzantılarını gizliyorsa kopyanın adı yanlışlıkla `.env.txt` olabilir. Dosya Gezgini'nde **Görünüm → Dosya adı uzantıları** seçeneğini açıp adı kontrol edin.
>
> `.env` dosyası `.gitignore` içinde yer alır ve GitHub'a gönderilmez. Gerçek şifreler asla commit'lenmez.

### 4. Veritabanı şemasını içe aktarın

1. Tarayıcıda `http://localhost/phpmyadmin` adresini açın.
2. Sol menüden **herhangi bir veritabanı seçmeden**, üst menüdeki **İçe Aktar (Import)** sekmesine girin.
3. **Dosya seç** ile `sql/schema.sql` dosyasını seçin ve sayfanın altındaki **İçe Aktar**'a basın.

Dosya `staj_yetkinlik` veritabanını kendisi oluşturur ve 7 tabloyu kurar. Sol menüde `staj_yetkinlik` görünmelidir.

> **Uyarı:** Şema dosyası tabloları silip yeniden kurar. Tekrar içe aktarmak içlerindeki bütün verileri siler; ardından 5. adım da tekrarlanmalıdır.

### 5. Örnek veriyi yükleyin

Örnek veri tek dosyadadır. 4. adımdaki gibi **İçe Aktar** ile `sql/seed.sql` dosyasını yükleyin:

1. phpMyAdmin'de yine **herhangi bir veritabanı seçmeden** **İçe Aktar** sekmesine girin.
2. **Dosya seç** ile `sql/seed.sql` dosyasını seçin ve **İçe Aktar**'a basın.

Beklenen kayıt sayıları: 4 sektör, 12 yetkinlik, 9 öğrenci, 6 firma, 8 staj, 31 öğrenci–yetkinlik ve 27 staj–yetkinlik kaydı. Tüm veriler sentetiktir.

> Aynı veri `data/seed-taslak/` klasöründe tablo başına birer CSV olarak da durur. Tek tek CSV yüklemek zorunlu değildir; ayrıntı isteyenler için: [data/seed-taslak/README.md](data/seed-taslak/README.md)

### 6. Bağlantıyı test edin

Tarayıcıda şu adresi açın:

```
http://localhost/YG-Proje2-Grup1/public/baglanti-testi.php
```

Kurulum doğruysa yeşil kutuda **"Veritabanı bağlantısı başarılı."** yazar ve 7 tablo listelenir. Kırmızı kutu çıkarsa içindeki metni aşağıdaki tabloda arayın.

### 7. Uygulamayı açın

```
http://localhost/YG-Proje2-Grup1/public/
```

Ana sayfada beş bölüm ve kayıt sayıları görünür (örnek veriyle: 9 öğrenci, 12 yetkinlik, 4 sektör, 6 firma, 8 staj). Uygulamanın adım adım kullanımı için: [docs/kullanim-akisi.md](docs/kullanim-akisi.md)

### Sık karşılaşılan hatalar

| Belirti | Neden | Çözüm |
|---|---|---|
| XAMPP'ta **Apache** başlamıyor, kırmızı kalıyor; günlükte `Port 80 in use` veya `blocked port` | **Port çakışması:** 80 (veya 443) numaralı portu başka bir program kullanıyor. Sık rastlananlar: Skype, IIS, "World Wide Web Publishing Service", başka bir web sunucusu. | O programı kapatın (Windows Hizmetler'den durdurun). Kapatamıyorsanız XAMPP'ta Apache satırında **Config → httpd.conf** açın, `Listen 80` satırını `Listen 8080` yapın, kaydedip Apache'yi yeniden başlatın. Bundan sonra adreslere port ekleyin: `http://localhost:8080/YG-Proje2-Grup1/public/` |
| XAMPP'ta **MySQL** başlamıyor; günlükte `Port 3306 in use` | **Port çakışması:** Bilgisayarda başka bir MySQL/MariaDB çalışıyor. | Diğer MySQL hizmetini Windows Hizmetler'den durdurun. Ya da XAMPP'ta MySQL satırında **Config → my.ini** içinde `port=3306` satırlarını `port=3307` yapın ve `.env` içinde `DB_PORT=3307` yazın. |
| Bağlantı testi: `Access denied for user 'root'@'localhost'` | MySQL `root` kullanıcısının şifresi var (ör. daha önce başka bir proje için şifre koyulmuş), ama `.env` içinde boş. | `.env` dosyasında `DB_PASS=` satırına o şifreyi yazın (ör. `DB_PASS=sifreniz`). phpMyAdmin de şifre soruyorsa aynı şifredir. |
| Bağlantı testi: `Unknown database 'staj_yetkinlik'` | Şema içe aktarılmamış ya da yanlış dosya seçilmiş. | 4. adımı `sql/schema.sql` ile tekrarlayın. |
| Bağlantı testi: `Connection refused` veya `No such file or directory` | MySQL çalışmıyor. | XAMPP Control Panel'den MySQL'i başlatın. |
| Bağlantı testi yeşil ama tablo sayısı 0 | Bağlantı var, şema kurulmamış. | 4. adımı uygulayın. |
| Tarayıcıda `Not Found` / `Object not found!` | Proje `htdocs` altında değil ya da adresteki klasör adı farklı. | `C:\xampp\htdocs` içindeki klasör adını kontrol edin ve adreste aynısını kullanın. |
| **Türkçe karakterler bozuk:** listelerde `Ã¶`, `Ä±`, `Ã‡` gibi işaretler ya da `?` görünüyor | Dosya phpMyAdmin'e `utf-8` dışında bir karakter kümesiyle yüklenmiş ya da `seed.sql`/CSV dosyası Excel veya Not Defteri'nde açılıp başka bir kodlamayla kaydedilmiş. | Şemayı (4. adım) ve örnek veriyi (5. adım) yeniden yükleyin; yüklerken **Dosyanın karakter kümesi: utf-8** seçili olsun. Bu dosyaları Excel'de açıp kaydetmeyin; düzenlemek gerekirse VS Code kullanın ve sağ alttaki kodlamanın **UTF-8** olduğunu kontrol edin. |
| phpMyAdmin içe aktarmada `#2006 - MySQL server has gone away` (çoğu zaman yeşil "… sorgu çalıştırıldı" mesajıyla birlikte) | phpMyAdmin uzun süre açık kaldı ya da MySQL arada yeniden başladı; eski bağlantı koptu. | XAMPP'ta MySQL'in yeşil olduğunu kontrol edin, phpMyAdmin'i yenileyin ve aynı dosyayı yeniden içe aktarın. Yalnızca yeşil mesaj çıkmalı. |
| Sayfalarda `Veritabanı işlemi tamamlanamadı...` | Veritabanına bağlanılamıyor; uygulama güvenlik için teknik ayrıntıyı göstermez. | `baglanti-testi.php` sayfasını açın; oradaki teknik mesajı bu tabloda arayın. |
| Ana sayfada bir bölümde "Bu bölüm hazırlanıyor." | Hata değil: o bölümün sayfası henüz yazılmadı. | — |

Ekranlarda görülen bütün mesajların anlamı ve ne yapılması gerektiği: [docs/hata-mesajlari.md](docs/hata-mesajlari.md)

## Uygulama ekranları

Uygulamada 20 ekran vardır. Hepsi soldaki menüden açılır (üç hat: Kayıtlar, Atamalar, Raporlar); her birinin amacı, kullanımı ve ekran görüntüsü [kullanıcı kılavuzunda](docs/kullanici-kilavuzu.md) ([PDF](docs/teslim/kullanici-kilavuzu.pdf)) anlatılır.

| Grup | Ekranlar | Ne işe yarar? |
|---|---|---|
| Kayıt yönetimi | Öğrenciler, Yetkinlikler, Sektörler, Firmalar, Stajlar (liste, form), staj detayı | Kayıtları ekleme, düzenleme, silme; silme kurallarını uygular |
| Yetkinlik atama | Öğrenci yetkinlikleri, Staj beklentileri | Öğrencinin yetkinliklerini ve stajın beklediği minimum düzeyleri (1–5) yönetir |
| Analiz ve raporlar | Öğrenci–staj eşleştirme, Sektör karşılaştırma, Boşluk raporu, Staj filtre, Talep raporu | Karşılanan / yetersiz / bulunmayan yetkinlikleri ve talebi gösterir; veri değiştirmez |
| Diğer | Ana sayfa, Bağlantı testi | Genel bakış ve kurulum kontrolü |

Senaryolarla adım adım kullanım: [docs/kullanim-akisi.md](docs/kullanim-akisi.md)

## Veritabanı özeti

Şema `sql/schema.sql` dosyasındadır (v1, Hafta 2). Silme kuralları, kısıtlar ve verilen kararların gerekçeleri: [docs/sema-v1.md](docs/sema-v1.md)

| Tablo | Açıklama | İlişkiler |
|---|---|---|
| `sektor` | Sektörler (ör. Yazılım, Finans) | — |
| `yetkinlik` | Yetkinlik / teknoloji sözlüğü | — |
| `ogrenci` | Öğrenci profili | — |
| `firma` | Staj veren firmalar | `sektor`'e bağlı (N:1) |
| `staj` | Firmanın açtığı staj pozisyonu | `firma`'ya bağlı (N:1) |
| `ogrenci_yetkinlik` | Öğrencinin yetkinlikleri ve düzeyi (1–5) | `ogrenci` ↔ `yetkinlik` **çoktan çoğa** |
| `staj_yetkinlik` | Pozisyonun beklediği yetkinlikler ve minimum düzey (1–5) | `staj` ↔ `yetkinlik` **çoktan çoğa** |

Veri bütünlüğü kısıtlardan bazıları:

- Tüm tablolarda birincil anahtar; ilişkilerde yabancı anahtar (FK)
- Sektör, yetkinlik ve firma adları, öğrenci numarası ve e-posta tekrarlanamaz (`UNIQUE`)
- Yetkinlik düzeyleri 1–5 arasında olmak zorundadır (`CHECK`)
- Staj bitiş tarihi başlangıç tarihinden önce olamaz
- Kullanımdaki bir yetkinlik veya sektör silinemez (`ON DELETE RESTRICT`); bir firma silindiğinde stajları da silinir (`ON DELETE CASCADE`)

## ER diyagramı

Kavramsal ER diyagramı (Chen gösterimi):

![Kavramsal ER diyagramı](docs/er/er-kavramsal-chen.drawio.svg)

Tablo, anahtar ve kardinalite düzeyindeki **mantıksal ER diyagramı** (kaz ayağı gösterimi), iki diyagram arasındaki dönüşüm kuralları ve anahtar adayları için: [docs/er/er-diyagrami-v1.md](docs/er/er-diyagrami-v1.md)

## Örnek veri

`data/seed-taslak/` klasöründe her tablo için bir CSV dosyası vardır: 4 sektör, 12 yetkinlik, 9 öğrenci, 6 firma ve 8 staj. Tüm kayıtlar sentetiktir; gerçek kişi veya firma verisi içermez. Veri, kullanıcı senaryolarındaki yetkinlik boşluğu örneğini (KS-03) ve raporları gösterebilecek şekilde tasarlanmıştır.

Verinin hangi durumları test ettiği ve CSV sürümü: [data/seed-taslak/README.md](data/seed-taslak/README.md)

Kurulumda kullanılan tek dosyalık sürüm: `sql/seed.sql` (CSV'lerle birebir aynı veri).

## Teslim belgeleri

| Belge | Dosya | Kaynak |
|---|---|---|
| Kullanıcı kılavuzu | [docs/teslim/kullanici-kilavuzu.pdf](docs/teslim/kullanici-kilavuzu.pdf) | [kullanici-kilavuzu.md](docs/kullanici-kilavuzu.md) |
| Teknik rapor | [docs/teslim/teknik-rapor.pdf](docs/teslim/teknik-rapor.pdf) | [teknik-rapor-icerik.md](docs/teknik-rapor-icerik.md) |
| Sunum | [docs/teslim/Sunum.pdf](docs/teslim/Sunum.pdf) | Akış ve demo adımları: [sunum-ve-demo.md](docs/sunum-ve-demo.md) |

## Belgeler

| Belge | İçerik | Görev |
|---|---|---|
| [Teknoloji kararı](docs/teknoloji-karari.md) | Seçilen teknolojiler, gerekçeler, çalışma kuralları | P2-05 |
| [Kullanıcı senaryoları](docs/kullanici-senaryolari.md) | Personalar, kullanıcı hikâyeleri, temel senaryolar | P2-01 |
| [Gereksinimler](docs/gereksinimler.md) | Fonksiyonel ve fonksiyonel olmayan gereksinimler, kabul kriterleri | P2-02 |
| [Veri sözlüğü](docs/veri-sozlugu.md) | Tablolar, alanlar, veri tipleri, kısıtlar, ilişkiler | P2-03 |
| [ER diyagramı v1](docs/er/er-diyagrami-v1.md) | Kavramsal ve mantıksal ER, kardinaliteler, anahtar adayları | P2-04 |
| [Şema v1 kararları](docs/sema-v1.md) | Silme kuralları, kısıtlar, bilinen sınırlar | P2-06 |
| [Test planı](docs/test-plani.md) | Test türleri, veri tabanı kısıt testleri, negatif testler | P2-04 |
| [Kullanım akışı](docs/kullanim-akisi.md) | Öğrenci, firma temsilcisi ve koordinatör senaryoları, adım adım ekran görüntüleriyle | P2-10 |
| [Kullanıcı kılavuzu](docs/kullanici-kilavuzu.md) | Her ekranın amacı, kullanımı ve kuralları | P2-18 |
| [Teknik rapor](docs/teknik-rapor-icerik.md) | Gereksinimler, veri modeli, normalizasyon, sorgular, kararlar, testler, katkılar | P2-18 |
| [Sunum ve demo](docs/sunum-ve-demo.md) | 5–7 dakikalık sunum akışı, canlı demo adımları | P2-19 |
| [Hata mesajları](docs/hata-mesajlari.md) | Ekranlardaki mesajlar: ne zaman çıkar, kullanıcı ne yapmalı | P2-10 |
| [Normalizasyon](docs/normalizasyon.md) | 1NF, 2NF, 3NF analizi | P2-07 |
| [Sorgu örnekleri](docs/sorgu-ornekleri.md) | JOIN sorguları, filtreleme, talep raporu, testleri | P2-11 |
| [Eşleştirme ve raporlar](docs/eslestirme-raporlari.md) | Eşleştirme, sektör karşılaştırma ve boşluk raporunun kuralları | P2-12 |
| [Veri güvenliği](docs/veri-guvenligi.md) | Güvenli sorgu incelemesi, veri minimizasyonu | P2-14 |
| [İzlenebilirlik matrisi](docs/izlenebilirlik-matrisi.md) | Her gereksinimin testleri, final test sonuçları, bulgular | P2-16 |
| [Örnek veri](data/seed-taslak/README.md) | Sentetik veri, test edilen durumlar | #3 |

## Çalışma kuralları

1. Herkes kendi dalında (`feature/...`) çalışır ve Pull Request ile `main`'e birleştirir.
2. Her commit mesajında görev kodu ve issue numarası olur. Örnek: `P2-03: veri sözlüğü eklendi (#2)`
3. `.env` dosyası asla commit'lenmez; şablon `.env.example`'dır.
4. Kullanıcıdan gelen veri SQL metnine doğrudan eklenmez; PDO `prepare()` + `execute()` kullanılır.
5. Gerçek kişi verisi kullanılmaz; tüm örnek veriler sentetik/anonimdir.
