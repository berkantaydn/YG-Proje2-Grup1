# Staj ve Sektör Yetkinlik Haritası

## Veri Güvenliği ve Veri Minimizasyonu Notu

**Görev:** Issue #28 (P2-14), Issue #35 (P2-16) · **Rol:** Test/Kalite · **Hazırlayan:** Selin Özbay  
**Sürüm:** 1.2 (Hafta 4, 08.12.2026: öğrenci, sektör ve atama ekranları; yeni arayüz)

Bu not üç soruyu cevaplar: sistem hangi kişisel verileri tutuyor ve neden, örnek verinin gerçek kişilere ait olmadığı nasıl biliniyor ve kullanıcı verisinin SQL metnine doğrudan birleştirilmediği nasıl doğrulandı. Kısa cevap: tek kişisel veri tablosu `ogrenci`'dir; tüm veriler sentetiktir; 39 PHP dosyasının hepsi incelendi ve kullanıcı verisinin SQL metnine eklendiği bir yer bulunmadı.

## 1. Tutulan kişisel veriler ve gerekçesi

Kişisel veri yalnızca `ogrenci` tablosunda ve öğrenciye bağlı `ogrenci_yetkinlik` tablosunda bulunur. `firma`, `staj`, `sektor` ve `yetkinlik` kurum ve içerik bilgisidir, bir kişiyi tanımlamaz.

| Alan | Zorunlu mu? | Neden gerekli? | Ekranda nerede görünür? |
|---|---|---|---|
| `ogrenci_no` | Evet (UNIQUE) | Öğrenciyi adından bağımsız, tekil olarak ayırt etmek (FR-01, AC-01.4) | Öğrenci listesi ve formu; eşleştirme, sektör karşılaştırma, boşluk raporu ve öğrenci yetkinlikleri ekranındaki öğrenci seçimi |
| `ad`, `soyad` | Evet | Danışmanın raporda öğrenciyi tanıması (FR-01, FR-12) | Aynı ekranlar |
| `email` | Evet (UNIQUE) | FR-01'de zorunlu iletişim bilgisi; ikinci tekillik kontrolü | **Yalnızca öğrenci yönetim ekranında** (öğrenci listesi ve formu; FR-01 kaydı yönetmeyi gerektirir). Raporlarda, eşleştirme ve atama ekranlarında gösterilmez |
| `bolum` | Hayır | Profil bilgisi (AC-01.2) | Öğrenci listesi ve formu |
| `sinif` | Hayır (1–6) | Profil bilgisi | Öğrenci listesi ve formu |
| `ogrenci_yetkinlik.duzey` | Evet (1–5) | Eşleştirmenin kendisi: öğrencinin yetkinlik düzeyi (FR-02, FR-09) | Eşleştirme ve raporlar |

**Tutulmayanlar (veri minimizasyonu):** T.C. kimlik numarası, telefon, adres, doğum tarihi, fotoğraf, not ortalaması, sağlık veya aile bilgisi yoktur. Sistemde kullanıcı hesabı ve şifre de yoktur (giriş ekranı kapsam dışı). Eşleştirme için gereken en az bilgi tutulur: kimi (no, ad), hangi yetkinlikte, hangi düzeyde.

## 2. Örnek veri sentetiktir (NFR-05, GV-05)

| Kontrol | Sonuç |
|---|---|
| E-posta adresleri | 9 adresin hepsi `@example.com` (yalnızca örnek kullanım için ayrılmış alan adı) |
| Firma web siteleri | 6 adresin hepsi `.example` uzantılı (gerçek bir alan adı olamaz) |
| Öğrenci adları | Soyadları açıkça kurgusal: Örnek, Deneme, Kurgu, Taslak, Model, Prototip, Pilot, Sentetik, Demo |
| Öğrenci numaraları | `S0001` – `S0009`; kurumun gerçek numara biçimine benzemez |
| `sql/seed.sql` | `data/seed-taslak/` CSV'leriyle satır satır aynı (KR-02); ayrı bir gerçek veri kaynağı yok |
| Ekran görüntüleri | `docs/ekran-goruntuleri/` altındakilerin hepsi bu sentetik veriyle alındı |

## 3. Kullanıcı verisi SQL metnine birleştirilmiyor (P2-14, GV-04)

**Yöntem (08.12.2026):** `src/` (14) ve `public/` (25) altındaki 39 PHP dosyasının hepsi incelendi. Hafta 3'te 28 dosya incelenmişti; Hafta 4'te PR #37 (yetkinlik atama) ve PR #38 (öğrenci ve sektör) ile gelen 11 dosya eklendi ve inceleme bütün dosyalarda yeniden yapıldı. Her dosyada `prepare()`, `execute()`, `query()` ve `exec()` çağrıları sayıldı; SQL metnine değişken giren her satır ve ekrana kaçışlamadan yazılan her ifade ayrı ayrı kontrol edildi. Sonra kullanıcı girdisi (`$_GET`, `$_POST`) taşıyan her satırın SQL'e nasıl ulaştığı izlendi.

| Dosya | SQL çağrıları | Kullanıcı girdisi SQL'e nasıl ulaşıyor? | Sonuç |
|---|---|---|---|
| `src/db.php` | 1 `exec` | Yok (yalnızca sabit `SET SESSION sql_mode`) | Güvenli |
| `src/staj.php` | 4 prepare/execute, 2 query | Formdan gelenler `:firma_id`, `:baslik`… parametreleriyle; `query()`'ler sabit metin | Güvenli |
| `src/firma.php` | 5 prepare/execute, 2 query | Aynı biçimde parametreli; `query()`'ler sabit metin | Güvenli |
| `src/yetkinlik.php` | 4 prepare/execute, 1 query | Parametreli; `query()` sabit metin | Güvenli |
| `src/staj_detay.php` | 2 prepare/execute | `:id` parametresi | Güvenli |
| `src/staj_filtre.php` | 1 prepare/execute | SQL yalnızca koddaki sabit parçalardan kurulur (`s.alan = :alan` gibi); değerler yalnızca parametre olarak bağlanır | Güvenli |
| `src/yetkinlik_raporu.php` | 1 prepare/execute | Kullanıcı girdisi yok | Güvenli |
| `src/eslestirme.php` (PR #26) | 7 prepare/execute, 3 query | `:ogrenci`, `:staj`, `:sektor` parametreleri; `query()`'ler sabit liste sorguları | Güvenli |
| `src/ogrenci.php` (PR #38) | 6 prepare/execute, 1 query | Formdan gelenler `:ogrenci_no`, `:email`… parametreleriyle; tekrar denetimi de parametreli; `query()` sabit liste sorgusu | Güvenli |
| `src/sektor.php` (PR #38) | 5 prepare/execute, 1 query | `:ad`, `:aciklama`, `:id` parametreleri; `query()` sabit liste sorgusu | Güvenli |
| `src/yetkinlik_atama.php` (PR #37) | 12 prepare/execute | Her işlem için ayrı, sabit sorgu; `:ogrenci`, `:staj`, `:yetkinlik`, `:duzey` parametreleri; düzey önce 1–5 tam sayı olarak doğrulanır | Güvenli |
| `public/index.php` | 1 query | Sorgudaki tablo adı (`{$tablo}`) kullanıcıdan değil, koddaki sabit 5 elemanlı listeden gelir | Güvenli |
| `public/baglanti-testi.php` | 2 query | Yok (`SELECT VERSION()`, `SHOW TABLES`) | Güvenli |
| `public/staj-filtre.php` | 4 prepare/execute | Seçenek listeleri sabit sorgular; filtre değerleri `src/staj_filtre.php`'ye doğrulanmış olarak gider | Güvenli |
| Diğer 22 `public/*.php` (Hafta 4'te gelen 8 sayfa dahil) | SQL yok | Yalnızca `src/` fonksiyonlarını çağırır | Güvenli |
| `src/config.php`, `src/hata.php`, `src/layout.php` | SQL yok | — | Güvenli |

**Girdi doğrulama:** Kimlik ve sayı parametrelerinin hepsi `filter_var(..., FILTER_VALIDATE_INT)` ile pozitif tam sayıya çevrilir. Filtredeki `alan`, veri tabanındaki mevcut değerler listesiyle karşılaştırılır (izinli liste). Formlarda uzunluk ve zorunluluk kontrolü yapılır. Silme işlemleri yalnızca POST ile yapılır.

**Çıktı kaçışlama (XSS):** Ekrana yazılan her metin `e()` (`htmlspecialchars`, `ENT_QUOTES`, UTF-8) ile kaçışlanır. Kaçışlanmadan yazılan ifadelerin hepsi sayı (`(int)`, `count()`) veya koddaki sabit metindir.

**Hata mesajları:** Veri tabanı hataları kullanıcıya `src/hata.php` üzerinden anlaşılır bir cümle olarak gösterilir; teknik ayrıntı (tablo, sütun, SQL) yalnızca sunucu günlüğüne yazılır.

**Yeni arayüz (PR #45, #49):** Yeni PHP dosyası eklenmedi ve SQL değişmedi. Ekrana kaçışlanmadan yazılan yeni ifadelerin hepsi sayıdır ya da kendi içinde `e()` ile kaçışlanmış HTML'dir (`duzey_hatti()`, talep çubuğunun oranı). Gündüz/gece tercihi yalnızca tarayıcıda (`localStorage`, değer `gunduz` ya da `gece`) saklanır; sunucuya gönderilmez ve kişisel veri değildir.

**Gizli bilgiler:** Bağlantı bilgileri `.env` dosyasındadır ve `.gitignore` ile GitHub'a gönderilmez. `.env.example` şifre içermez.

## 4. Denenen saldırılar (test sonuçları)

| Test | Girdi | Sonuç |
|---|---|---|
| GV-01 Filtrede SQL enjeksiyonu | `alan=' OR '1'='1`, `sektor_id=1 OR 1=1`, `yetkinlik_id=1;DROP TABLE staj`, `firma_id=1' --` | Hepsi "Geçersiz filtre değeri / Geçersiz alan." ile reddedildi; `staj` tablosu 8 satır, değişmedi |
| GV-01 Raporlarda SQL enjeksiyonu | `ogrenci_id=1 OR 1=1`, `staj_id=1' OR '1'='1`, `1;DROP TABLE staj` | Hepsi "Geçersiz seçim." ile reddedildi |
| GV-02 Formda SQL enjeksiyonu | Firma, yetkinlik ve (Hafta 4) öğrenci adı `'; DROP TABLE ogrenci; --` | Düz metin olarak saklandı; tablolar yerinde. PR #44'ten (#43) sonra öğrenci adında bu girdi doğrulamada reddediliyor |
| Atama ekranlarında enjeksiyon (Hafta 4) | `ogrenci_id=1 OR 1=1`, `staj_id=1;DROP TABLE staj`, listede olmayan yetkinlik, bilinmeyen işlem | Hepsi anlaşılır mesajla reddedildi; 7 tablo yerinde (UY-58, UY-63) |
| GV-03 HTML/JS girdisi | Firma, yetkinlik, staj başlığı, staj alanı ve (Hafta 4) öğrenci soyadında `<script>`, `<b>`, `<i>` | Hepsi düz metin olarak göründü, çalışmadı |
| GV-05 Veri gizliliği | Örnek veri ve ekran görüntüleri | Gerçek kişi verisi yok (Bölüm 2) |

Ayrıntılar: [`test-plani.md`](test-plani.md) Bölüm 6.6, 6.11, 6.12, 6.14, 6.15.

## 5. Bilinen sınırlar ve öneriler

- **Kimlik doğrulama yok.** Uygulamayı açan herkes kayıtları görebilir ve değiştirebilir. Ders projesinde giriş ekranı kapsam dışıdır; gerçek kullanımda eklenmesi gerekir.
- **CSRF koruması yok.** Silme ve kaydetme formlarında oturuma bağlı bir doğrulama anahtarı (token) bulunmuyor. Yerel ve tek kullanıcılı demo için risk düşüktür; gerçek kullanımda eklenmelidir.
- **`baglanti-testi.php` teknik bilgi gösterir** (sunucu sürümü, tablo adları, bağlantı hatası). Kurulum için bilinçli olarak böyle; uygulama dışarıya açılırsa bu sayfa kaldırılmalıdır.
- **XAMPP'ın `root` kullanıcısı şifresizdir.** Yalnızca yerel geliştirme içindir; `.env` ile başka kullanıcı ve şifre verilebilir.
- **Türkçe ı/I karşılaştırması** (`utf8mb4_unicode_ci`): "YAZILIM" ve "Yazılım" farklı sayılır (DB-14, UY-20, UY-51b). Güvenlik değil, veri tutarlılığı sınırıdır; `docs/sema-v1.md` karar 3.

## 6. Kaynaklar

- `sql/schema.sql`, `sql/seed.sql`, `data/seed-taslak/`, `src/`, `public/` (`main`, commit `7c6c11f`, 08.12.2026); PR #26, #37, #38.
- [`gereksinimler.md`](gereksinimler.md) FR-01, NFR-05, NFR-06; [`veri-sozlugu.md`](veri-sozlugu.md); [`test-plani.md`](test-plani.md).
- Dört Haftalık Eylem Planı, P2-14: "Kullanıcı verisi SQL metnine doğrudan birleştirilmiyor; gerçek kişi verisi kullanılmıyor."
