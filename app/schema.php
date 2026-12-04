<?php
declare(strict_types=1);

/**
 * Content schema: every editable piece of the site is declared here.
 * The admin panel builds its forms from this file, so adding a field here
 * makes it editable without writing any admin code.
 *
 * Field: [key, admin label (Turkish), type, options]
 * Types: text, textarea, lines (one item per line), image, video, url, number, toggle, select
 * text/textarea/lines are translated (EN -> RU, TR) unless options has 't' => false.
 */

const LANGS = ['en', 'ru', 'tr'];
const LANG_NAMES = ['en' => 'English', 'ru' => 'Русский', 'tr' => 'Türkçe'];
const ICONS = ['tooth', 'crown', 'spark', 'plane', 'globe', 'hotel', 'car', 'chat', 'camera', 'shield', 'clock', 'check', 'guide', 'phone', 'pin', 'mail'];

function f(string $key, string $label, string $type = 'text', array $opt = []): array
{
    return ['key' => $key, 'label' => $label, 'type' => $type] + $opt;
}

function field_translatable(array $f): bool
{
    return in_array($f['type'], ['text', 'textarea', 'lines'], true) && ($f['t'] ?? true);
}

function seo_fields(): array
{
    return [f('seo_title', 'Sayfa başlığı (Google / tarayıcı sekmesi)'), f('seo_desc', 'Sayfa açıklaması (Google)', 'textarea')];
}

function page_head_fields(): array
{
    return [f('pre', 'Üst küçük başlık (pembe)'), f('title', 'Başlık'), f('intro', 'Açıklama', 'textarea')];
}

/** Single (non-list) content groups. owner => [label, sections => [label => fields]] */
function schema_groups(): array
{
    return [
        'settings' => ['label' => 'Ayarlar', 'sections' => [
            'İletişim bilgileri' => [
                f('whatsapp', 'WhatsApp numarası (sadece rakam, ülke koduyla: 905525002044)', 'text', ['t' => false]),
                f('phone_display', 'Telefon (görünen hali)', 'text', ['t' => false]),
                f('phone_tel', 'Telefon (arama linki, +90...)', 'text', ['t' => false]),
                f('email', 'E-posta', 'text', ['t' => false]),
                f('map_query', 'Google Harita arama metni (adres)', 'text', ['t' => false]),
            ],
            'Google puanı' => [
                f('google_rating', 'Puan (ör. 4.9)', 'text', ['t' => false]),
                f('google_count', 'Yorum sayısı (ör. 72)', 'text', ['t' => false]),
            ],
            'Sosyal medya' => [
                f('instagram', 'Instagram linki', 'url'),
                f('facebook', 'Facebook linki', 'url'),
                f('youtube', 'YouTube linki', 'url'),
            ],
            'Yapay zeka (Claude)' => [
                f('claude_api_key', 'Claude API anahtarı (console.anthropic.com)', 'secret'),
                f('claude_model', 'Model', 'text', ['t' => false, 'help' => 'Boş bırakırsan claude-opus-5-5 kullanılır.']),
            ],
        ]],

        'global' => ['label' => 'Ortak alanlar (menü, alt bilgi, butonlar)', 'sections' => [
            'Üst bar ve menü' => [
                f('topbar_addr', 'Üst bar adresi'),
                f('nav_home', 'Menü: Ana sayfa'), f('nav_about', 'Menü: Hakkımızda'),
                f('nav_who', 'Menü: Biz Kimiz'), f('nav_team', 'Menü: Ekibimiz'), f('nav_clinic', 'Menü: Klinik'),
                f('nav_treatments', 'Menü: Tedaviler'), f('nav_packages', 'Menü: Paketler'), f('nav_contact', 'Menü: İletişim'),
                f('header_btn', 'Üstteki pembe WhatsApp butonu'),
            ],
            'Mobil menü' => [
                f('m_cta_title', 'Mobil menü kutu başlığı'), f('m_cta_sub', 'Mobil menü kutu açıklaması', 'textarea'),
                f('m_cta_btn', 'Mobil menü WhatsApp butonu'),
            ],
            'Mobil alt bar' => [
                f('mbar_wa', 'Alt bar WhatsApp yazısı'), f('mbar_wa_sub', 'Alt bar küçük yazı'), f('mbar_call', 'Alt bar Ara yazısı'),
            ],
            'WhatsApp mesajları' => [
                f('wa_default', 'Varsayılan WhatsApp mesajı', 'textarea'),
                f('wa_treatment', 'Tedavi/paket mesajı ({name} yerine tedavi adı gelir)', 'textarea'),
            ],
            'Ortak buton ve etiketler' => [
                f('btn_ask', 'Kart butonu: WhatsApp\'tan sor'),
                f('btn_details', 'Detay linki'),
                f('lbl_all_inclusive', 'Fiyat altı yazı (her şey dahil)'),
                f('lbl_steps', 'Detay sayfası: Tedavi adımları başlığı'),
                f('lbl_included', 'Detay sayfası: Neler dahil başlığı'),
                f('lbl_about_treatment', 'Detay sayfası: Açıklama başlığı'),
                f('lbl_other_treatments', 'Detay sayfası: Diğer tedaviler başlığı'),
                f('lbl_other_packages', 'Detay sayfası: Diğer paketler başlığı'),
                f('lbl_back_treatments', 'Tüm tedavilere dön'),
                f('lbl_back_packages', 'Tüm paketlere dön'),
                f('lbl_stay', 'Detay sayfası: Kalış süresi etiketi'),
                f('lbl_call', 'Bizi arayın'),
                f('lbl_google_reviews', 'Google yorumları yazısı ({n} yerine sayı)'),
                f('lbl_google_based', 'Google yorumlarına göre'),
                f('lbl_google_review', 'Yorum kartı kaynak yazısı'),
                f('lbl_also', 'Diğer tedaviler etiketi (Also available)'),
            ],
            'Alt bilgi (footer)' => [
                f('footer_about', 'Logo altı yazı', 'textarea'),
                f('footer_authorized', '"Authorized by" yazısı'),
                f('footer_h_treatments', 'Sütun başlığı: Tedaviler'), f('footer_h_clinic', 'Sütun başlığı: Klinik'), f('footer_h_contact', 'Sütun başlığı: İletişim'),
                f('footer_videos', 'Link: Hasta hikayeleri'), f('footer_process', 'Link: Nasıl çalışır'), f('footer_reviews', 'Link: Yorumlar'), f('footer_quote', 'Link: Ücretsiz teklif'),
                f('footer_address', 'Adres', 'textarea'), f('footer_hours', 'Çalışma saati'),
                f('footer_copy', 'Telif yazısı'),
                f('footer_privacy', 'Gizlilik politikası linki yazısı'), f('footer_cookie', 'Çerez politikası linki yazısı'), f('footer_disclaimer', 'Sorumluluk reddi linki yazısı'),
            ],
        ]],

        'page:home' => ['label' => 'Ana sayfa', 'sections' => [
            'Sayfa (SEO)' => seo_fields(),
            'Giriş (hero)' => [
                f('hero_kicker', 'Yıldızların yanındaki yazı ({rating} ve {count} otomatik dolar)'),
                f('hero_light', 'Başlık 1. satır (ince)'), f('hero_main', 'Başlık 2. satır (kalın)'),
                f('hero_lead', 'Açıklama', 'textarea'),
                f('stat1_num', 'İstatistik 1 sayı', 'text', ['t' => false]), f('stat1_label', 'İstatistik 1 yazı'),
                f('stat2_num', 'İstatistik 2 sayı', 'text', ['t' => false]), f('stat2_label', 'İstatistik 2 yazı'),
                f('stat3_num', 'İstatistik 3 sayı', 'text', ['t' => false]), f('stat3_label', 'İstatistik 3 yazı'),
                f('hero_btn', 'WhatsApp butonu'), f('hero_btn2', 'İkinci buton (paketler)'),
                f('hero_google_note', 'Google kartındaki yazı ({count} otomatik dolar)'),
            ],
            'Diş tatili şeridi' => [
                f('hol_title', 'Başlık'), f('hol_sub', 'Alt yazı'),
                f('hol_1', 'Madde 1'), f('hol_2', 'Madde 2'), f('hol_3', 'Madde 3'), f('hol_4', 'Madde 4'),
                f('hol_btn', 'Buton'),
            ],
            'Tedaviler bölümü' => [f('tr_pre', 'Üst başlık'), f('tr_title', 'Başlık'), f('tr_intro', 'Açıklama', 'textarea')],
            'Hasta videoları bölümü' => [f('v_pre', 'Üst başlık'), f('v_title', 'Başlık'), f('v_intro', 'Açıklama', 'textarea')],
            'Paketler bölümü' => [
                f('pk_pre', 'Üst başlık'), f('pk_title', 'Başlık'), f('pk_intro', 'Açıklama', 'textarea'),
                f('pk_note', 'Paketlerin altındaki not', 'textarea'),
                f('incl_pre', '"Her pakette" üst başlık'), f('incl_title', '"Her pakette" başlık'),
                f('incl_img', 'VIP araç görseli', 'image'),
            ],
            'Süreç bölümü' => [f('pr_pre', 'Üst başlık'), f('pr_title', 'Başlık'), f('pr_intro', 'Açıklama', 'textarea'), f('pr_btn', 'Buton'), f('pr_wa', 'Buton WhatsApp mesajı', 'textarea')],
            'Ekip bölümü' => [f('team_pre', 'Üst başlık'), f('team_title', 'Başlık'), f('team_intro', 'Açıklama', 'textarea')],
            'Klinik bölümü' => [
                f('cl_pre', 'Üst başlık'), f('cl_title', 'Başlık'),
                f('cl_p1', 'Paragraf 1', 'textarea'), f('cl_p2', 'Paragraf 2', 'textarea'),
                f('cl_feats', 'Maddeler (her satır bir madde)', 'lines'),
                f('cl_btn', 'Buton'), f('cl_wa', 'Buton WhatsApp mesajı', 'textarea'),
            ],
            'Yorumlar bölümü' => [f('rv_pre', 'Üst başlık'), f('rv_title', 'Başlık')],
            'Son çağrı (teklif) bölümü' => [
                f('q_pre', 'Üst başlık'), f('q_title', 'Başlık'), f('q_text', 'Açıklama', 'textarea'),
                f('q_wa', 'WhatsApp butonu (numara otomatik eklenir)'), f('q_img', 'Sağdaki fotoğraf', 'image'),
            ],
        ]],

        'founder' => ['label' => 'Kurucu (Kemal Bey)', 'sections' => [
            'Kurucu kartı' => [
                f('photo', 'Fotoğraf', 'image'), f('pre', 'Üst başlık'), f('name', 'İsim', 'text', ['t' => false]),
                f('role', 'Unvan'), f('bio', 'Biyografi', 'textarea'),
            ],
        ]],

        'page:about' => ['label' => 'Hakkımızda: Biz Kimiz', 'sections' => [
            'Sayfa (SEO)' => seo_fields(),
            'Sayfa başı' => page_head_fields(),
            'Metin' => [f('body', 'Metin (paragraflar arasında boş satır bırak)', 'textarea', ['rows' => 10])],
        ]],
        'page:team' => ['label' => 'Hakkımızda: Ekibimiz', 'sections' => [
            'Sayfa (SEO)' => seo_fields(),
            'Sayfa başı' => page_head_fields(),
        ]],
        'page:clinic' => ['label' => 'Hakkımızda: Klinik', 'sections' => [
            'Sayfa (SEO)' => seo_fields(),
            'Sayfa başı' => page_head_fields(),
        ]],
        'page:treatments' => ['label' => 'Tedaviler sayfası', 'sections' => [
            'Sayfa (SEO)' => seo_fields(),
            'Sayfa başı' => page_head_fields(),
        ]],
        'page:packages' => ['label' => 'Paketler sayfası', 'sections' => [
            'Sayfa (SEO)' => seo_fields(),
            'Sayfa başı' => page_head_fields(),
        ]],
        'page:contact' => ['label' => 'İletişim sayfası', 'sections' => [
            'Sayfa (SEO)' => seo_fields(),
            'Sayfa başı' => page_head_fields(),
            'Kartlar' => [
                f('wa_title', 'WhatsApp kartı başlığı'), f('wa_text', 'WhatsApp kartı yazısı', 'textarea'),
                f('call_title', 'Telefon kartı başlığı'), f('mail_title', 'E-posta kartı başlığı'),
                f('addr_title', 'Adres kartı başlığı'), f('hours_title', 'Çalışma saati kartı başlığı'),
                f('map_title', 'Harita başlığı'),
            ],
        ]],
    ];
}

/** Lists. collection => [label, item label field, fields] */
function schema_collections(): array
{
    return [
        'treatments' => ['label' => 'Tedaviler', 'title' => 'title', 'detail' => true, 'fields' => [
            f('title', 'Tedavi adı'),
            f('slug', 'Adres (URL) kısa adı, ör. hollywood-smile', 'text', ['t' => false, 'slug' => true]),
            f('home_mode', 'Ana sayfada', 'select', ['options' => ['card' => 'Kart olarak göster', 'chip' => '"Also available" satırında göster', 'hidden' => 'Gösterme']]),
            f('from', 'Fiyat yazısı (ör. From £2,150 all inclusive)'),
            f('card_text', 'Kart açıklaması (kısa)', 'textarea'),
            f('days', 'Süre (ör. 5–7 days)'),
            f('image', 'Kart görseli', 'image'), f('image_alt', 'Görsel açıklaması'),
            f('detail_intro', 'Detay sayfası giriş yazısı', 'textarea'),
            f('detail_body', 'Detay sayfası açıklama (paragraflar arasında boş satır)', 'textarea', ['rows' => 8]),
            f('detail_steps', 'Tedavi adımları (her satır bir adım)', 'lines'),
            f('detail_includes', 'Neler dahil (her satır bir madde)', 'lines'),
            f('detail_image', 'Detay sayfası görseli (boşsa kart görseli)', 'image'),
            f('seo_title', 'Sayfa başlığı (Google)'), f('seo_desc', 'Sayfa açıklaması (Google)', 'textarea'),
        ]],
        'packages' => ['label' => 'Paketler', 'title' => 'title', 'detail' => true, 'fields' => [
            f('title', 'Paket adı'),
            f('slug', 'Adres (URL) kısa adı', 'text', ['t' => false, 'slug' => true]),
            f('sub', 'Kısa açıklama', 'textarea'),
            f('price', 'Fiyat (ör. £2,150)', 'text', ['t' => false]),
            f('icon', 'Simge', 'select', ['options' => ['tooth' => 'Diş', 'crown' => 'Taç', 'spark' => 'Parıltı']]),
            f('featured', 'Öne çıkan (mor kart)', 'toggle'),
            f('flag', 'Öne çıkan etiketi (ör. Most popular)'),
            f('features', 'Pakete dahil olanlar (her satır bir madde)', 'lines'),
            f('detail_intro', 'Detay sayfası giriş yazısı', 'textarea'),
            f('detail_body', 'Detay sayfası açıklama (paragraflar arasında boş satır)', 'textarea', ['rows' => 8]),
            f('detail_image', 'Detay sayfası görseli', 'image'),
            f('seo_title', 'Sayfa başlığı (Google)'), f('seo_desc', 'Sayfa açıklaması (Google)', 'textarea'),
        ]],
        'hero_slides' => ['label' => 'Giriş fotoğrafları', 'title' => 'alt', 'fields' => [
            f('image', 'Fotoğraf', 'image'), f('alt', 'Fotoğraf açıklaması'),
        ]],
        'videos' => ['label' => 'Hasta videoları', 'title' => 'name', 'fields' => [
            f('name', 'İsim', 'text', ['t' => false]), f('country', 'Ülke'), f('category', 'Tedavi'),
            f('quote', 'Alıntı'), f('video', 'Video (mp4, dikey)', 'video'), f('poster', 'Kapak görseli', 'image'),
        ]],
        'stay_items' => ['label' => 'Her pakette (otel, transfer, tercüman)', 'title' => 'title', 'fields' => [
            f('icon', 'Simge', 'select', ['options' => array_combine(ICONS, ICONS)]),
            f('title', 'Başlık'), f('text', 'Açıklama', 'textarea'),
        ]],
        'steps' => ['label' => 'Süreç adımları', 'title' => 'title', 'fields' => [
            f('when', 'Zaman (ör. Today)'), f('icon', 'Simge', 'select', ['options' => array_combine(ICONS, ICONS)]),
            f('title', 'Başlık'), f('text', 'Açıklama', 'textarea'),
        ]],
        'team' => ['label' => 'Ekip', 'title' => 'name', 'fields' => [
            f('name', 'İsim', 'text', ['t' => false]), f('role', 'Görev'), f('photo', 'Fotoğraf', 'image'),
            f('mobile_only', 'Ana sayfada sadece mobilde göster (kurucu için)', 'toggle'),
        ]],
        'clinic_photos' => ['label' => 'Klinik fotoğrafları', 'title' => 'alt', 'fields' => [
            f('image', 'Fotoğraf', 'image'), f('alt', 'Fotoğraf açıklaması'),
        ]],
        'reviews' => ['label' => 'Yorumlar', 'title' => 'name', 'fields' => [
            f('name', 'İsim', 'text', ['t' => false]), f('country', 'Ülke'), f('text', 'Yorum', 'textarea'),
        ]],
    ];
}

function schema_fields_for(string $owner): array
{
    if (str_starts_with($owner, 'item:')) {
        $id = (int)substr($owner, 5);
        $row = DB::one('SELECT collection FROM items WHERE id = ?', [$id]);
        return $row ? (schema_collections()[$row['collection']]['fields'] ?? []) : [];
    }
    $out = [];
    foreach (schema_groups()[$owner]['sections'] ?? [] as $fields) {
        foreach ($fields as $fd) {
            $out[] = $fd;
        }
    }
    return $out;
}
