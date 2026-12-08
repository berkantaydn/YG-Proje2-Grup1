-- =====================================================================
-- Staj ve Sektör Yetkinlik Haritası — VERİ TABANI KISIT TESTLERİ
-- Görev: Issue #13 (P2-08 şema kısıtlarının doğrulanması, P2-13 hazırlığı)
-- Test tanımları: docs/test-plani.md Bölüm 6.1–6.5 (DB-01 … DB-28)
--
-- Kullanım: schema.sql kurulduktan sonra (örnek veri yüklü olsa da olur)
--   phpMyAdmin > sol menüden staj_yetkinlik > SQL sekmesi > bu dosyanın
--   tamamını yapıştır > Git   (veya aynı yerde İçe Aktar > bu dosya).
--   Veri tabanı seçmeden çalıştırılırsa ilk satırda zararsız bir
--   "#1046 No database selected" notu görünebilir; testler yine çalışır.
-- Sonuç: Sonda tek bir tablo döner. Her test için beklenen sonuç ve iki
-- moddaki gerçek sonuç (Geçti/Kaldı + MariaDB hata kodu) yazılır.
--
-- Nasıl çalışır?
--   * phpMyAdmin bir sorgu hata verince sonrakileri çalıştırmaz. Bu yüzden
--     her test bir saklı yordam (procedure) içinde çalıştırılır; yordam hatayı
--     yakalar (HANDLER), hata kodunu kaydeder ve sıradaki teste geçer.
--   * Testler kendi ön verisini ekler ("Test ..." adlı kayıtlar) ve tümü bir
--     işlem (transaction) içinde çalışıp sonunda ROLLBACK edilir. Her test de
--     kendi SAVEPOINT'ine geri alınır; yani her test aynı başlangıç verisiyle
--     çalışır ve veri tabanında iz kalmaz.
--   * Testler iki kez çalıştırılır:
--       varsayilan → sunucunun varsayılan sql_mode'u (phpMyAdmin böyle çalışır;
--                    XAMPP'ta katı mod kapalıdır)
--       kati       → src/db.php'nin uygulamada açtığı katı mod
--   * Yordamlar dosyanın sonunda silinir.
--
-- Sonuçta görülen MariaDB hata kodları:
--   1048 zorunlu alan NULL          1062 tekrar eden değer (UNIQUE)
--   1452 olmayan kayda bağlanma (FK) 1451 bağlı kaydı olan satırı silme (FK)
--   4025 CHECK kuralı ihlali (ör. düzey 6, sınıf 0, ters tarih)
--   1264 sayı sütun aralığı dışında (ör. işaretsiz sütuna -1)
--   1364 değeri hiç yazılmamış zorunlu alan (yalnızca katı modda hata)
--   1406 sütundan uzun metin (yalnızca katı modda hata; değilse 1265 uyarısıyla kesilir)
-- Yazan: Selin Özbay (Test/Kalite, PR #18).
-- =====================================================================

USE staj_yetkinlik;

DROP PROCEDURE IF EXISTS kisit_test_calistir;
DROP PROCEDURE IF EXISTS kisit_testleri;
DROP TEMPORARY TABLE IF EXISTS kisit_test_sonuc;

-- Sonuç tablosu. MEMORY motoru işlemlere (transaction) katılmaz, bu yüzden
-- ROLLBACK sonuçları silmez. TEMPORARY olduğu için oturum kapanınca kaybolur.
CREATE TEMPORARY TABLE kisit_test_sonuc (
    sira     INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    kimlik   VARCHAR(10)  NOT NULL,
    test     VARCHAR(100) NOT NULL,
    mod_adi  VARCHAR(10)  NOT NULL,
    beklenen VARCHAR(30)  NOT NULL,
    gercek   VARCHAR(30)  NOT NULL,
    gecti    TINYINT      NOT NULL,
    notlar   VARCHAR(255) NULL
) ENGINE=MEMORY;

DELIMITER $$

-- ---------------------------------------------------------------------
-- Tek bir testi çalıştırır ve sonucunu kisit_test_sonuc tablosuna yazar.
--   p_sql            : Denenecek SQL. {sektor} {firma} {staj} {ogrenci}
--                      {y1} {y2} yer tutucuları ön verinin kimlikleriyle değişir.
--   p_beklenen       : Beklenen MariaDB hata kodları (ör. '1048' veya
--                      '1264,4025'); kabul edilmesi bekleniyorsa '0'.
--   p_kontrol        : (İsteğe bağlı) Testten sonra çalışan, tek değer döndüren
--                      kontrol sorgusu (ör. kaydedilen değer, kalan satır sayısı).
--   p_kontrol_beklen : (İsteğe bağlı) Kontrol sorgusunun beklenen değeri.
-- ---------------------------------------------------------------------
CREATE PROCEDURE kisit_test_calistir(
    IN p_kimlik VARCHAR(10), IN p_test VARCHAR(100), IN p_mod VARCHAR(10),
    IN p_sql TEXT, IN p_beklenen VARCHAR(30),
    IN p_kontrol TEXT, IN p_kontrol_beklen VARCHAR(100))
BEGIN
    DECLARE v_kod   INT DEFAULT 0;   -- hata kodu (0 = hata yok, kayıt kabul edildi)
    DECLARE v_say   INT DEFAULT 0;   -- uyarı sayısı
    DECLARE v_uyari INT DEFAULT 0;   -- ilk uyarının kodu
    DECLARE v_gecti TINYINT DEFAULT 0;
    DECLARE v_kontrol VARCHAR(255) DEFAULT NULL;
    -- Ön veri kimlikleri metin olarak. Yerel değişkenler veri tabanının
    -- karşılaştırma kuralını (collation) kullanır; böylece REPLACE içinde
    -- bağlantının kuralıyla çakışmaz (aksi hâlde hata 1270 çıkar).
    DECLARE v_sektor  VARCHAR(20) DEFAULT @kt_sektor;
    DECLARE v_firma   VARCHAR(20) DEFAULT @kt_firma;
    DECLARE v_staj    VARCHAR(20) DEFAULT @kt_staj;
    DECLARE v_ogrenci VARCHAR(20) DEFAULT @kt_ogrenci;
    DECLARE v_y1      VARCHAR(20) DEFAULT @kt_y1;
    DECLARE v_y2      VARCHAR(20) DEFAULT @kt_y2;

    -- Hata olursa çalışmayı durdurma; kodunu v_kod'a yaz ve devam et.
    DECLARE CONTINUE HANDLER FOR SQLEXCEPTION
        GET DIAGNOSTICS CONDITION 1 v_kod = MYSQL_ERRNO;

    -- Modu ayarla (yordam bitince oturumun eski modu kendiliğinden geri gelir).
    IF p_mod = 'kati' THEN
        SET SESSION sql_mode = 'STRICT_ALL_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION';
    ELSE
        SET SESSION sql_mode = @@GLOBAL.sql_mode;
    END IF;

    SAVEPOINT test_oncesi;

    -- Test SQL'ini çalıştır (dinamik SQL: PREPARE + EXECUTE).
    SET @kt_sql = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(p_sql,
        '{sektor}', v_sektor), '{firma}', v_firma), '{staj}', v_staj),
        '{ogrenci}', v_ogrenci), '{y1}', v_y1), '{y2}', v_y2);
    PREPARE kt_ifade FROM @kt_sql;
    EXECUTE kt_ifade;
    GET DIAGNOSTICS v_say = NUMBER;
    IF v_kod = 0 AND v_say > 0 THEN
        GET DIAGNOSTICS CONDITION 1 v_uyari = MYSQL_ERRNO;
    END IF;
    DEALLOCATE PREPARE kt_ifade;

    -- Kontrol sorgusu (ör. hata yoksa ne kaydedildi?)
    SET @kt_kontrol = NULL;
    IF p_kontrol IS NOT NULL THEN
        SET @kt_sql = CONCAT('SELECT (', REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(p_kontrol,
            '{sektor}', v_sektor), '{firma}', v_firma), '{staj}', v_staj),
            '{ogrenci}', v_ogrenci), '{y1}', v_y1), '{y2}', v_y2), ') INTO @kt_kontrol');
        PREPARE kt_ifade FROM @kt_sql;
        EXECUTE kt_ifade;
        DEALLOCATE PREPARE kt_ifade;
        SET v_kontrol = @kt_kontrol;
    END IF;

    -- Test geçti mi? Hata kodu beklenenlerden biri olmalı; kontrol varsa o da tutmalı.
    IF FIND_IN_SET(v_kod, p_beklenen) > 0
       AND (p_kontrol_beklen IS NULL OR v_kontrol = p_kontrol_beklen) THEN
        SET v_gecti = 1;
    END IF;

    INSERT INTO kisit_test_sonuc (kimlik, test, mod_adi, beklenen, gercek, gecti, notlar)
    VALUES (p_kimlik, p_test, p_mod,
            IF(p_beklenen = '0', 'Kabul', CONCAT('Red (', REPLACE(p_beklenen, ',', ' / '), ')')),
            IF(v_kod = 0, 'Kabul', CONCAT('Red (', v_kod, ')')),
            v_gecti,
            NULLIF(CONCAT_WS('; ',
                IF(v_uyari > 0, CONCAT('uyarı ', v_uyari), NULL),
                v_kontrol), ''));

    -- Testin yaptığı değişikliği geri al; sıradaki test aynı veriyle başlasın.
    ROLLBACK TO SAVEPOINT test_oncesi;
END$$

-- ---------------------------------------------------------------------
-- Ön veriyi ekler, DB-01 … DB-28'i verilen modda çalıştırır, sonunda
-- her şeyi geri alır (ROLLBACK).
-- ---------------------------------------------------------------------
CREATE PROCEDURE kisit_testleri(IN p_mod VARCHAR(10))
BEGIN
    START TRANSACTION;

    -- Test ön verisi (docs/test-plani.md Bölüm 5). Örnek veriyle çakışmasın diye
    -- adlar "Test" ile başlar; kimlikler değişkenlere alınır.
    INSERT INTO sektor (ad) VALUES ('Test Yazılım');
    SET @kt_sektor = LAST_INSERT_ID();
    INSERT INTO yetkinlik (ad, kategori) VALUES ('Test SQL', 'Veri tabanı');
    SET @kt_y1 = LAST_INSERT_ID();
    INSERT INTO yetkinlik (ad, kategori) VALUES ('Test PHP', 'Backend');
    SET @kt_y2 = LAST_INSERT_ID();
    INSERT INTO ogrenci (ogrenci_no, ad, soyad, email) VALUES ('T0001', 'Ada', 'Örnek', 't1@example.com');
    SET @kt_ogrenci = LAST_INSERT_ID();
    INSERT INTO firma (ad, sektor_id) VALUES ('Test Yazılım A.Ş.', @kt_sektor);
    SET @kt_firma = LAST_INSERT_ID();
    INSERT INTO staj (firma_id, baslik) VALUES (@kt_firma, 'Test Backend Stajyeri');
    SET @kt_staj = LAST_INSERT_ID();
    INSERT INTO ogrenci_yetkinlik (ogrenci_id, yetkinlik_id, duzey) VALUES (@kt_ogrenci, @kt_y1, 3);
    INSERT INTO staj_yetkinlik (staj_id, yetkinlik_id, min_duzey) VALUES (@kt_staj, @kt_y1, 4);

    -- 6.1 Boş zorunlu alan
    CALL kisit_test_calistir('DB-01', 'Öğrenci adı NULL', p_mod,
        "INSERT INTO ogrenci (ogrenci_no, ad, soyad, email) VALUES ('T0002', NULL, 'Test', 't2@example.com')",
        '1048', NULL, NULL);
    CALL kisit_test_calistir('DB-02', 'Öğrenci soyadı hiç yazılmamış', p_mod,
        "INSERT INTO ogrenci (ogrenci_no, ad, email) VALUES ('T0003', 'Ada', 't3@example.com')",
        '1364', "SELECT CONCAT('kaydedilen soyad=[', soyad, ']') FROM ogrenci WHERE ogrenci_no = 'T0003'", NULL);
    CALL kisit_test_calistir('DB-03', 'Öğrenci adı boş metin', p_mod,
        "INSERT INTO ogrenci (ogrenci_no, ad, soyad, email) VALUES ('T0004', '', 'Test', 't4@example.com')",
        '0', NULL, NULL);
    CALL kisit_test_calistir('DB-04', 'Firmanın sektörü NULL', p_mod,
        "INSERT INTO firma (ad, sektor_id) VALUES ('Deneme Ltd.', NULL)",
        '1048', NULL, NULL);
    CALL kisit_test_calistir('DB-05', 'Staj başlığı NULL', p_mod,
        "INSERT INTO staj (firma_id, baslik) VALUES ({firma}, NULL)",
        '1048', NULL, NULL);

    -- 6.2 Geçersiz yabancı anahtar
    CALL kisit_test_calistir('DB-06', 'Olmayan sektöre firma', p_mod,
        "INSERT INTO firma (ad, sektor_id) VALUES ('Hayalet A.Ş.', 999999)",
        '1452', NULL, NULL);
    CALL kisit_test_calistir('DB-07', 'Olmayan firmaya staj', p_mod,
        "INSERT INTO staj (firma_id, baslik) VALUES (999999, 'Frontend Stajyeri')",
        '1452', NULL, NULL);
    CALL kisit_test_calistir('DB-08', 'Olmayan öğrenciye yetkinlik', p_mod,
        "INSERT INTO ogrenci_yetkinlik VALUES (999999, {y1}, 3)",
        '1452', NULL, NULL);
    CALL kisit_test_calistir('DB-09', 'Staja olmayan yetkinlik', p_mod,
        "INSERT INTO staj_yetkinlik VALUES ({staj}, 999999, 3)",
        '1452', NULL, NULL);

    -- 6.3 Tekrar eden kayıt
    CALL kisit_test_calistir('DB-10', 'Aynı öğrenci numarası', p_mod,
        "INSERT INTO ogrenci (ogrenci_no, ad, soyad, email) VALUES ('T0001', 'Can', 'Deneme', 't9@example.com')",
        '1062', NULL, NULL);
    CALL kisit_test_calistir('DB-11', 'Aynı e-posta, büyük harf', p_mod,
        "INSERT INTO ogrenci (ogrenci_no, ad, soyad, email) VALUES ('T0009', 'Can', 'Deneme', 'T1@EXAMPLE.COM')",
        '1062', NULL, NULL);
    CALL kisit_test_calistir('DB-12', 'Aynı yetkinlik adı, küçük harf', p_mod,
        "INSERT INTO yetkinlik (ad) VALUES ('test sql')",
        '1062', NULL, NULL);
    CALL kisit_test_calistir('DB-13', 'Aynı firma adı', p_mod,
        "INSERT INTO firma (ad, sektor_id) VALUES ('Test Yazılım A.Ş.', {sektor})",
        '1062', NULL, NULL);
    CALL kisit_test_calistir('DB-14', 'Türkçe büyük harfle aynı sektör', p_mod,
        "INSERT INTO sektor (ad) VALUES ('TEST YAZILIM')",
        '1062', "SELECT CONCAT('Test Yazılım benzeri sektör sayısı=', COUNT(*)) FROM sektor WHERE ad IN ('Test Yazılım', 'TEST YAZILIM')", NULL);
    CALL kisit_test_calistir('DB-15', 'Aynı öğrenci–yetkinlik çifti', p_mod,
        "INSERT INTO ogrenci_yetkinlik VALUES ({ogrenci}, {y1}, 5)",
        '1062', NULL, NULL);
    CALL kisit_test_calistir('DB-16', 'Aynı staj–yetkinlik çifti', p_mod,
        "INSERT INTO staj_yetkinlik VALUES ({staj}, {y1}, 2)",
        '1062', NULL, NULL);

    -- 6.4 Değer aralığı ve iş kuralları (CHECK)
    CALL kisit_test_calistir('DB-17a', 'Öğrenci düzeyi 0', p_mod,
        "INSERT INTO ogrenci_yetkinlik VALUES ({ogrenci}, {y2}, 0)",
        '4025', NULL, NULL);
    CALL kisit_test_calistir('DB-17b', 'Öğrenci düzeyi 6', p_mod,
        "INSERT INTO ogrenci_yetkinlik VALUES ({ogrenci}, {y2}, 6)",
        '4025', NULL, NULL);
    CALL kisit_test_calistir('DB-18', 'Düzey güncellemesi 9', p_mod,
        "UPDATE ogrenci_yetkinlik SET duzey = 9 WHERE ogrenci_id = {ogrenci} AND yetkinlik_id = {y1}",
        '4025', "SELECT CONCAT('duzey=', duzey) FROM ogrenci_yetkinlik WHERE ogrenci_id = {ogrenci} AND yetkinlik_id = {y1}", 'duzey=3');
    CALL kisit_test_calistir('DB-19', 'Minimum düzey 6', p_mod,
        "INSERT INTO staj_yetkinlik VALUES ({staj}, {y2}, 6)",
        '4025', NULL, NULL);
    CALL kisit_test_calistir('DB-20a', 'Sınıf 7', p_mod,
        "INSERT INTO ogrenci (ogrenci_no, ad, soyad, email, sinif) VALUES ('T0005', 'Ali', 'Test', 't5@example.com', 7)",
        '4025', NULL, NULL);
    CALL kisit_test_calistir('DB-20b', 'Sınıf 0', p_mod,
        "INSERT INTO ogrenci (ogrenci_no, ad, soyad, email, sinif) VALUES ('T0005', 'Ali', 'Test', 't5@example.com', 0)",
        '4025', NULL, NULL);
    CALL kisit_test_calistir('DB-21', 'Geçersiz staj durumu', p_mod,
        "INSERT INTO staj (firma_id, baslik, durum) VALUES ({firma}, 'Test Stajı', 'beklemede')",
        '4025', NULL, NULL);
    CALL kisit_test_calistir('DB-22', 'Ters tarih aralığı', p_mod,
        "INSERT INTO staj (firma_id, baslik, baslangic_tarihi, bitis_tarihi) VALUES ({firma}, 'Yaz Stajı', '2027-08-15', '2027-06-15')",
        '4025', NULL, NULL);
    CALL kisit_test_calistir('DB-23', 'Negatif düzey', p_mod,
        "INSERT INTO ogrenci_yetkinlik VALUES ({ogrenci}, {y2}, -1)",
        '1264,4025', "SELECT CONCAT('kayıt sayısı=', COUNT(*)) FROM ogrenci_yetkinlik WHERE ogrenci_id = {ogrenci} AND yetkinlik_id = {y2}", 'kayıt sayısı=0');
    CALL kisit_test_calistir('DB-24', 'Sütundan uzun öğrenci no (21 karakter)', p_mod,
        "INSERT INTO ogrenci (ogrenci_no, ad, soyad, email) VALUES ('T00000000000000000001', 'Uzun', 'Test', 't6@example.com')",
        '1406', "SELECT CONCAT('kaydedilen no=', ogrenci_no, ' (', CHAR_LENGTH(ogrenci_no), ' karakter)') FROM ogrenci WHERE email = 't6@example.com'", NULL);

    -- 6.5 Silme davranışı
    CALL kisit_test_calistir('DB-25', 'Firması olan sektörü silme', p_mod,
        "DELETE FROM sektor WHERE sektor_id = {sektor}",
        '1451', NULL, NULL);
    CALL kisit_test_calistir('DB-26', 'Kullanımdaki yetkinliği silme', p_mod,
        "DELETE FROM yetkinlik WHERE yetkinlik_id = {y1}",
        '1451', NULL, NULL);
    CALL kisit_test_calistir('DB-27', 'Öğrenci silinince yetkinlikleri', p_mod,
        "DELETE FROM ogrenci WHERE ogrenci_id = {ogrenci}",
        '0', "SELECT CONCAT('kalan ogrenci_yetkinlik=', COUNT(*)) FROM ogrenci_yetkinlik WHERE ogrenci_id = {ogrenci}", 'kalan ogrenci_yetkinlik=0');
    CALL kisit_test_calistir('DB-28', 'Firma silinince staj ve beklentileri', p_mod,
        "DELETE FROM firma WHERE firma_id = {firma}",
        '0', "SELECT CONCAT('kalan staj=', (SELECT COUNT(*) FROM staj WHERE firma_id = {firma}), ', kalan staj_yetkinlik=', (SELECT COUNT(*) FROM staj_yetkinlik WHERE staj_id = {staj}))", 'kalan staj=0, kalan staj_yetkinlik=0');

    ROLLBACK;
END$$

DELIMITER ;

-- Testleri iki modda çalıştır
CALL kisit_testleri('varsayilan');
CALL kisit_testleri('kati');

-- Yordamları sil (veri tabanında iz kalmasın)
DROP PROCEDURE kisit_test_calistir;
DROP PROCEDURE kisit_testleri;

-- Sonuç tablosu: her test bir satır, iki mod yan yana. TOPLAM satırı en üstte,
-- çünkü phpMyAdmin bir sayfada 25 satır gösterir (tabloda 31 satır var).
SELECT kimlik AS `Kimlik`, test AS `Test`, beklenen AS `Beklenen`,
       varsayilan AS `phpMyAdmin (varsayılan mod)`, kati AS `Uygulama (katı mod)`, notlar AS `Not`
FROM (
    SELECT MIN(sira) AS sira, kimlik, test, MIN(beklenen) AS beklenen,
           MAX(IF(mod_adi = 'varsayilan', CONCAT(IF(gecti, 'Geçti', 'KALDI'), ' — ', gercek), NULL)) AS varsayilan,
           MAX(IF(mod_adi = 'kati',       CONCAT(IF(gecti, 'Geçti', 'KALDI'), ' — ', gercek), NULL)) AS kati,
           CONCAT_WS(' | ',
               MAX(IF(mod_adi = 'varsayilan' AND notlar IS NOT NULL, CONCAT('varsayılan: ', notlar), NULL)),
               MAX(IF(mod_adi = 'kati'       AND notlar IS NOT NULL, CONCAT('katı: ', notlar), NULL))) AS notlar
    FROM kisit_test_sonuc
    GROUP BY kimlik, test
    UNION ALL
    SELECT 0, 'TOPLAM', '', '',
           CONCAT(SUM(mod_adi = 'varsayilan' AND gecti), ' / ', SUM(mod_adi = 'varsayilan'), ' geçti'),
           CONCAT(SUM(mod_adi = 'kati' AND gecti), ' / ', SUM(mod_adi = 'kati'), ' geçti'),
           ''
    FROM kisit_test_sonuc
) AS ozet
ORDER BY sira;
