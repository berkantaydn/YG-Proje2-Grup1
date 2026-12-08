# Staj ve Sektör Yetkinlik Haritası

## P2-10 — Hata Mesajları

**Görev:** Issue #14 · **Rol:** Dokümantasyon/Sunum · **Hazırlayan:** Çağrı Aydemir
**Sürüm:** 1.0 — `src/hata.php`, `src/staj.php` ve `public/staj*.php` dosyalarındaki mesajlar temel alınmıştır

## 1. Amaç

Bu belge, uygulamanın ekranlarında görülebilecek bütün hata ve uyarı mesajlarını listeler. Her mesaj için **hangi durumda çıktığı** ve **kullanıcının ne yapması gerektiği** yazılmıştır. Mesaj metinleri koddakiyle birebir aynıdır.

Yeni bir ekran veya mesaj eklendiğinde bu belge de güncellenmelidir.

## 2. Mesajlar nasıl gösterilir?

| Tür | Görünüm | Ne zaman? |
|---|---|---|
| Form hatası | Formun üstünde **kırmızı kutu**; birden fazla hata varsa alt alta listelenir | Kaydet'e basıldığında girilen bilgi kurallara uymuyorsa. Form boşaltılmaz, kullanıcı yalnızca hatalı alanı düzeltir. |
| İşlem sonucu | Sayfanın üstünde **yeşil** (başarılı) veya **kırmızı** (başarısız) kutu | Ekleme, güncelleme veya silme sonrası başka sayfaya yönlendirildiğinde. Sayfa yenilenince kaybolur. |
| Onay penceresi | Tarayıcının açılır penceresi (Tamam / İptal) | Silme düğmesine basıldığında, kayıt silinmeden önce. |
| Bilgi | Düz metin | Liste boşsa veya bir bölüm henüz hazır değilse. |

**Güvenlik notu:** Veritabanının teknik hata metni (tablo adı, SQL ayrıntısı) kullanıcıya gösterilmez. `src/hata.php` teknik ayrıntıyı sunucu günlüğüne yazar (XAMPP: `C:\xampp\apache\logs\error.log`), kullanıcıya ise aşağıdaki anlaşılır mesajı verir. Tek istisna, kurulum aracı olan bağlantı testi sayfasıdır (Bölüm 6).

## 3. Veritabanı hata mesajları (`src/hata.php`)

Bu mesajlar bütün ekranlarda ortaktır. Uygulamanın kendi denetimleri (Bölüm 4) çoğu hatayı daha veritabanına gitmeden yakalar; bu mesajlar ikinci güvenlik katmanıdır.

| Kod | Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|---|
| 1062 | Bu kayıt zaten var; aynı değer ikinci kez girilemez. | Benzersiz olması gereken bir değer tekrar girildi: aynı firma, sektör veya yetkinlik adı; aynı öğrenci numarası veya e-posta; bir öğrenciye aynı yetkinliğin ikinci kez eklenmesi. Büyük/küçük harf ve ç/c, ş/s, ö/o farkları aynı sayılır ("SQL" = "sql", "Ödeme" = "odeme"). **Dikkat:** ı ile i farklı sayılır; "Yazılım" varken "Yazilim" ayrı bir kayıt olarak eklenebilir. | Listede o kaydın zaten olup olmadığına bakın. Varsa yenisini eklemek yerine mevcut kaydı düzenleyin; yoksa farklı bir ad girin. |
| 1451 | Bu kayıt başka kayıtlarla ilişkili olduğu için silinemez. Önce bağlı kayıtları kaldırın. | Kullanımdaki bir kayıt silinmek istendi: firması olan bir **sektör** ya da bir öğrenciye veya staja bağlı bir **yetkinlik**. | Önce bağlı kayıtları kaldırın ya da başka bir kayda bağlayın (ör. firmaları başka sektöre taşıyın), sonra silmeyi tekrar deneyin. |
| 1452 | Seçilen bağlı kayıt bulunamadı (geçersiz ilişki). | Formda seçilen firma, sektör veya yetkinlik bu arada başka biri tarafından silinmiş. | Sayfayı yenileyin ve açılır listeden güncel bir kayıt seçin. |
| 1048 / 1364 | Zorunlu bir alan boş bırakılamaz. | `*` işaretli zorunlu bir alan boş gönderildi. | `*` işaretli bütün alanları doldurun. |
| 1406 | Girilen değer alan için çok uzun. | Bir metin, alanın izin verdiği uzunluğu aştı. | Metni kısaltın. Sınırlar Bölüm 4'teki tabloda ve [veri sözlüğünde](veri-sozlugu.md) yazılıdır. |
| 3819 / 4025 | Girilen değer izin verilen aralığın dışında. | Bir kısıt kuralı bozuldu: düzey 1–5 dışında, sınıf 1–6 dışında, durum açık/kapalı dışında ya da bitiş tarihi başlangıçtan önce. (3819 MySQL'in, 4025 MariaDB'nin kodudur.) | Değeri izin verilen aralıkta girin. |
| Diğer | Veritabanı işlemi tamamlanamadı. Bilgileri kontrol edip tekrar deneyin. | Yukarıdakilerin dışındaki her durum. En sık nedeni **veritabanına hiç bağlanılamamasıdır**: MySQL çalışmıyor, şema içe aktarılmamış ya da `.env` bilgileri yanlış. | Önce sayfayı yenileyin. Hata sürerse ana sayfadaki **bağlantı testi** sayfasını açın (Bölüm 6) ve README'deki [Sık karşılaşılan hatalar](../README.md#sık-karşılaşılan-hatalar) bölümüne bakın. |

## 4. Staj ekranları

### 4.1. Staj formu (`staj-form.php`) — form denetimleri

Kaynak: `src/staj.php` içindeki `staj_dogrula()`.

| Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|
| Firma seçmelisiniz. | Firma listesinde "— Firma seçin —" seçili bırakıldı. | Listeden bir firma seçin. |
| Başlık boş bırakılamaz. | Başlık alanı boş ya da yalnızca boşluk. | Pozisyon başlığını yazın (ör. "Backend Stajyeri"). |
| Başlık en fazla 150 karakter olabilir. | Başlık 150 karakteri aştı. | Başlığı kısaltın; ayrıntıları Açıklama alanına yazın. |
| Alan en fazla 80 karakter olabilir. | Alan 80 karakteri aştı. | Kısa bir alan adı yazın (ör. backend, veri, mobil). |
| Başlangıç tarihi geçerli bir tarih olmalıdır. | Tarih takvimde olmayan bir gün ya da YYYY-AA-GG dışında bir biçim. | Tarihi takvim düğmesinden seçin. |
| Bitiş tarihi geçerli bir tarih olmalıdır. | Aynı durum, bitiş tarihi için. | Tarihi takvim düğmesinden seçin. |
| Bitiş tarihi başlangıç tarihinden önce olamaz. | İki tarih de dolu ve bitiş, başlangıçtan önce. | Tarihleri kontrol edin; bitiş, başlangıçla aynı gün veya sonrası olmalı. |
| Durum açık veya kapalı olmalıdır. | Durum listesinde geçersiz bir değer gönderildi (normal kullanımda çıkmaz). | Sayfayı yenileyip Durum listesinden seçim yapın. |

Tarihler isteğe bağlıdır; boş bırakılırsa hata vermez.

### 4.2. Staj formu — sayfa düzeyindeki mesajlar

| Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|
| Staj eklemek için önce bir firma eklemelisiniz. *(Firmalar sayfasına git)* | Veritabanında hiç firma yok; form gösterilmez. | Bağlantıya tıklayıp önce bir firma ekleyin. |
| Staj kaydı bulunamadı. | Düzenlenmek istenen staj artık yok (silinmiş ya da adresteki `id` yanlış). Kullanıcı Stajlar listesine yönlendirilir. | Listeden güncel bir kaydı seçin. |
| ✅ Staj eklendi. / ✅ Staj güncellendi. | İşlem başarılı. | — |

### 4.3. Staj silme (`staj-sil.php`)

| Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|
| *Onay penceresi:* Bu staj kaydı ve bağlı yetkinlik beklentileri silinecek. Emin misiniz? | Listede **Sil** düğmesine basıldı. Staj silinirse ona bağlı beklenen yetkinlikler de silinir. | Emin değilseniz **İptal**'e basın. |
| Geçersiz kayıt. | Silme isteği geçerli bir staj kimliği içermiyor (normal kullanımda çıkmaz). | Stajlar listesinden tekrar deneyin. |
| Silinecek kayıt bulunamadı. | Staj zaten silinmiş (ör. iki sekmeden aynı anda silindi). | Listeyi yenileyin. |
| ✅ Staj silindi. | İşlem başarılı. | — |

### 4.4. Staj listesi ve detayı (`staj.php`, `staj-detay.php`)

| Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|
| Henüz staj kaydı yok. | Veritabanında staj yok. | **+ Yeni staj** ile kayıt ekleyin ya da örnek veriyi yükleyin. |
| Geçersiz kayıt. | Detay adresindeki `id` sayı değil. Kullanıcı Stajlar listesine yönlendirilir. | Listeden bir staja tıklayın. |
| Staj kaydı bulunamadı. | Detayı açılmak istenen staj yok. Kullanıcı Stajlar listesine yönlendirilir. | Listeden güncel bir staja tıklayın. |
| Bu staj için henüz beklenen yetkinlik tanımlanmamış. | Stajın `staj_yetkinlik` kaydı yok. Hata değil, bilgidir. | — |

## 5. Firma ekranları

Firma ekranları Selin Özbay'ın PR #18'iyle (Issue #13) eklenmiştir. Kaynak: `src/firma.php`, `public/firma*.php`.

| Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|
| Firma adı boş bırakılamaz. | Ad alanı boş. | Firma adını yazın. |
| Firma adı en fazla 150 karakter olabilir. | Ad 150 karakteri aştı. | Adı kısaltın. |
| Sektör seçmelisiniz. | Sektör seçilmedi. | Listeden bir sektör seçin. |
| Şehir en fazla 80 karakter olabilir. | Şehir 80 karakteri aştı. | Şehir adını kısaltın. |
| Web sitesi en fazla 200 karakter olabilir. | Adres 200 karakteri aştı. | Daha kısa bir adres girin. |
| Web sitesi http:// veya https:// ile başlayan geçerli bir adres olmalıdır. | Adres `http://` veya `https://` ile başlamıyor ya da geçersiz. | Adresi `https://` ile başlayacak şekilde yazın. |
| Firma eklemek için önce bir sektör eklemelisiniz. *(Sektörler sayfasına git)* | Veritabanında hiç sektör yok. | Önce bir sektör ekleyin. |
| Firma kaydı bulunamadı; silinmiş olabilir. | Düzenlenmek istenen firma yok. | Listeden güncel bir kaydı seçin. |
| Bu kayıt zaten var; aynı değer ikinci kez girilemez. | Aynı adla ikinci firma eklendi (Bölüm 3, kod 1062). | Mevcut firmayı düzenleyin ya da farklı ad girin. |
| *Onay penceresi* (bağlı staj sayısını gösterir) | Firma **Sil** düğmesine basıldı. Firma silinirse **bağlı bütün stajlar da silinir** (CASCADE). | Pencerede yazan staj sayısını kontrol edin. |
| ✅ Firma silindi. / ✅ Firma ve bağlı N staj silindi. | İşlem başarılı; ikincisi bağlı stajlar da silindiyse çıkar. | — |

## 6. Ana sayfa ve bağlantı testi

| Ekran | Mesaj | Hangi durumda çıkar? | Kullanıcı ne yapmalı? |
|---|---|---|---|
| Ana sayfa | Veritabanı işlemi tamamlanamadı... Kurulumu kontrol etmek için bağlantı testi sayfasını açın. | Kayıt sayıları okunamadı; genellikle veritabanına bağlanılamıyor. | Bağlantıya tıklayıp bağlantı testini açın. |
| Ana sayfa | Bu bölüm hazırlanıyor. | Bölümün sayfası henüz yazılmamış. Hata değil, bilgidir. | — |
| Bağlantı testi | Bağlantı hatası: *(teknik metin)* | Veritabanına bağlanılamadı. Bu sayfa kurulum aracı olduğu için teknik metni gösterir. | Metne göre README'deki [Sık karşılaşılan hatalar](../README.md#sık-karşılaşılan-hatalar) tablosuna bakın. |
| Bağlantı testi | Henüz tablo yok. `sql/schema.sql` dosyasını phpMyAdmin'den içe aktarın. | Bağlantı var ama şema kurulmamış. | README'deki kurulum adımı 4'ü uygulayın. |

## 7. Henüz belgelenmeyen ekranlar

Aşağıdaki ekranlar hazırlandıkça mesajları bu belgeye eklenecektir. Hepsi Bölüm 3'teki ortak veritabanı mesajlarını kullanır.

- Yetkinlik ekranları (Issue #12): kullanımdaki bir yetkinliği silme denemesi kod 1451 mesajını verir.
- Öğrenci ve sektör ekranları.

## 8. Sürüm geçmişi

| Sürüm | Değişiklik |
|---|---|
| 1.0 | İlk sürüm: ortak veritabanı mesajları, staj ekranları, staj detay, firma ekranları, ana sayfa ve bağlantı testi. |

## 9. Yetkinlik atama ekranları (FR-02, FR-08)

Ekranlar: `public/staj-yetkinlik.php` (stajın beklediği yetkinlikler) ve `public/ogrenci-yetkinlik.php` (öğrencinin yetkinlikleri). Bunlar projedeki çoktan çoğa ilişkilerin (staj_yetkinlik, ogrenci_yetkinlik) uygulama içinden yönetildiği yerlerdir.

| Durum | Kullanıcıya gösterilen mesaj |
|---|---|
| Düzey boş | Düzey boş bırakılamaz; 1 ile 5 arasında bir sayı girin. |
| Düzey 1–5 dışında / sayı değil | Düzey 1 ile 5 arasında bir tam sayı olmalıdır. |
| Aynı yetkinlik ikinci kez eklenmek istenirse | Bu yetkinlik zaten ekli; ikinci kez eklenemez. Düzeyini aşağıdaki listeden güncelleyebilirsiniz. |
| Yetkinlik seçilmedi | Eklemek için bir yetkinlik seçmelisiniz. |
| Olmayan staj/öğrenci | Staj (Öğrenci) kaydı bulunamadı. |
| Olmayan yetkinlik | Seçilen bağlı kayıt bulunamadı (geçersiz ilişki). |
| Başarılı işlemler | Yetkinlik beklentisi eklendi / Minimum düzey güncellendi / Yetkinlik beklentisi kaldırıldı (öğrencide: atandı / Düzey güncellendi / atama kaldırıldı). |

Değişiklikler yalnızca POST ile yapılır, işlemden sonra sayfa yeniden açılır (PRG). Testler: 64 otomatik kontrol, AC-02.1–02.4 ve AC-08.1–08.4 dahil.
