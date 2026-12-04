# Selfie Smile Dental Clinic web sitesi

Onaylanan prototip 5'in tasarımıyla yapılmış gerçek site: PHP 8.2+ + MySQL, Hostinger için hazır.
Üç dil (İngilizce, Rusça, Türkçe) ve her yazının, görselin ve listenin düzenlenebildiği bir admin paneli var.

## Sayfalar

| Adres | Sayfa |
|---|---|
| `/en/` | Ana sayfa (prototip 5) |
| `/en/about` | Hakkımızda: Biz Kimiz |
| `/en/about/team` | Hakkımızda: Ekibimiz |
| `/en/about/clinic` | Hakkımızda: Klinik |
| `/en/treatments` ve `/en/treatments/hollywood-smile` | Tedaviler ve her tedavinin detay sayfası |
| `/en/packages` ve `/en/packages/hollywood-smile-24` | Paketler ve her paketin detay sayfası |
| `/en/contact` | İletişim (WhatsApp, telefon, e-posta, adres, harita; form yok) |
| `/admin` | Admin paneli |

Rusça için `/ru/...`, Türkçe için `/tr/...`. Ana adres (`/`) İngilizceye yönlenir.

## Siteyi düzenleme

- `/admin` adresinden giriş yapınca site **düzenleme modunda** açılır. Değiştirilebilen her yazının etrafında ince bir çerçeve olur.
- Bir yazıya tıkla, açılan kutuda değiştir, "Tamam"a bas. Fotoğrafa tıklayıp "Yeni fotoğraf seç" ile değiştir. Bitince en üstteki yeşil **Kaydet** butonuna bas.
- Üst çubuktaki **Sayfalar** menüsüyle sayfalar arasında gez. **Listeler** menüsünden tedavi, paket, ekip, yorum vb. ekleyip silebilir, sıralayabilirsin.
- "⋯" menüsünde: çerçevesiz önizleme, Ayarlar (telefon, WhatsApp, Claude API anahtarı), menü ve WhatsApp mesajları, gelişmiş panel ve çıkış.
- Düzenleme İngilizce sayfada yapılır; Rusça ve Türkçe kaydedince otomatik çevrilir.

## Diller nasıl çalışıyor

- Admin'de her şeyi **sadece İngilizce** yazarsın. Kaydettiğinde Rusça ve Türkçe **Claude** ile otomatik çevrilir.
- Her alanın altındaki "Rusça / Türkçe" kutusunu açıp çeviriyi elle düzeltebilirsin. Elle düzelttiğin çeviri **kilitlenir**: İngilizceyi sonradan değiştirsen bile üzerine yazılmaz, yanında "⚠ İngilizce değişti, kontrol et" uyarısı çıkar.
- Kilitli bir alanı tekrar otomatik çevirmek için "Kaydederken İngilizceden yeniden çevir" kutusunu işaretleyip kaydet.
- Çevirisi olmayan bir alan sitede İngilizce görünür, yani site hiçbir zaman boş kalmaz.
- Panel ana sayfasındaki "Eksik çevirileri şimdi tamamla" butonu tüm sitedeki eksik çevirileri tek seferde yapar.

## Hostinger'a kurulum

1. **PHP sürümü:** hPanel > Gelişmiş > PHP Yapılandırması > PHP 8.2 veya üstü seç (8.1 çalışmaz).
2. **Veritabanı:** hPanel > Veritabanları > MySQL Veritabanları. Yeni bir veritabanı ve kullanıcı oluştur; veritabanı adını, kullanıcı adını ve şifreyi not al.
3. **Dosyalar:** iki yol var.
   - **Git ile (önerilen):** hPanel > Gelişmiş > Git. Depo: `git@github.com:memogle/selfiesmile.git`, dal: `main`, klasör: boş `public_html`. Depo özel olduğu için Hostinger bir SSH anahtarı gösterir; onu GitHub'da depo > Settings > Deploy keys bölümüne ekle. Sonradan yapılan değişiklikler "Deploy" butonuyla siteye gelir.
   - **Elle:** GitHub'da Code > Download ZIP, sonra Hostinger Dosya Yöneticisi ile `public_html` içine yükleyip aç.
4. Tarayıcıda `siteadresin.com/install.php` adresini aç. Veritabanı bilgilerini ve admin kullanıcı adı/şifresini gir, "Kur"a bas.
5. Kurulum bitince `install.php` dosyasını Dosya Yöneticisi'nden sil.
6. `siteadresin.com/admin` ile giriş yap; site düzenleme modunda açılır.
7. **Otomatik çeviri için:** console.anthropic.com adresinden bir API anahtarı oluştur, admin > Ayarlar > "Claude API anahtarı" alanına yapıştırıp kaydet. Sonra Panel'de "Eksik çevirileri şimdi tamamla"ya bas.

### Videolar ve büyük dosyalar

Hosting'in yükleme limiti (genelde 128 MB) videolar için yetmezse, videoyu Dosya Yöneticisi ile `uploads/videos/` klasörüne yükleyip admin'de ilgili video kaydına `uploads/videos/dosya-adi.mp4` yolunu yazabilirsin.

## Teknik notlar

- `index.php` tüm sayfaları yönlendirir; görünümler `app/views/` içinde. Tasarım dosyası `assets/css/site.css` prototip 5'in CSS'inin birebir aynısıdır; yeni sayfalar için eklemeler `assets/css/pages.css` içinde.
- Düzenlenebilir her alan `app/schema.php` içinde tanımlı. Oraya eklenen bir alan admin'de otomatik olarak görünür.
- Sitede düzenleme: `app/inline.php` (giriş yapmış admin için yazıları tıklanabilir yapar), `assets/js/edit.js`, `assets/css/edit.css`. Fotoğraflar görünümlerde `edimg()` ile işaretlenir. Kaydetme admin'deki `inline_save` ile panelin aynı kaydetme kodunu kullanır.
- Başlangıç içeriği `app/seed.php` (prototip 5'teki metinler).
- Çeviri `app/translator.php`, Claude bağlantısı `app/ai.php` (resmi Anthropic PHP SDK). Varsayılan model `claude-opus-5-5`; Ayarlar'dan değiştirilebilir. İleride başka yapay zeka özellikleri `AI::text()` / `AI::json()` ile eklenebilir.
- `vendor/` klasörü depoya dahil edildi, böylece sunucuda Composer çalıştırmak gerekmez.
- Yerelde denemek için `config.php` içinde `'driver' => 'sqlite'` kullanılabilir.

## Sonraya bırakılanlar

- Logonun altındaki yasal kuruluş yazısı
- Açılışta gösterilecek yetki belgesi popup'ı (dile göre değişen)
