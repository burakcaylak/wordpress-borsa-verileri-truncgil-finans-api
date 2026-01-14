<?php
if (!defined('ABSPATH')) {
    exit;
}

class Borsa_Verileri_Render {
    private $api;
    private $header_printed = false;

    public function __construct(Borsa_Verileri_Api $api) {
        $this->api = $api;

        add_shortcode('borsa_ticker', [$this, 'shortcode_ticker']);
        add_shortcode('borsa_tablosu', [$this, 'shortcode_table']);
        add_action('wp_enqueue_scripts', [$this, 'register_assets']);

        $settings = $this->api->get_settings();
        if (!empty($settings['header_enable'])) {
            add_action('wp_footer', [$this, 'render_header'], 5);
        }
    }

    public function register_assets() {
        wp_register_style('borsa-verileri', BV_PLUGIN_URL . 'assets/css/borsa-verileri.css', [], BV_PLUGIN_VERSION);
        wp_register_script('borsa-verileri', BV_PLUGIN_URL . 'assets/js/borsa-verileri.js', [], BV_PLUGIN_VERSION, true);
    }

    private function ensure_assets() {
        wp_enqueue_style('borsa-verileri');
        wp_enqueue_script('borsa-verileri');
    }

    public function render_header() {
        if ($this->header_printed) {
            return;
        }
        $this->header_printed = true;
        echo $this->shortcode_ticker([]);
    }

    public function shortcode_ticker($atts) {
        $settings = $this->api->get_settings();
        $atts = shortcode_atts([
            'title' => $settings['ticker_title'],
        ], $atts, 'borsa_ticker');

        $data  = $this->api->fetch();
        $items = $this->api->filter_items($data, $settings['header_items']);
        $updated = $this->api->get_update_time($data);

        if (empty($items)) {
            return '';
        }

        $this->ensure_assets();

        $speed = max(15, (int) ($settings['ticker_speed'] ?? 60));

        ob_start(); ?>
        <div class="bv-ticker" style="--bv-bg:<?php echo esc_attr($settings['bg_color']); ?>;--bv-text:<?php echo esc_attr($settings['text_color']); ?>;--bv-accent:<?php echo esc_attr($settings['accent_color']); ?>;--bv-speed:<?php echo esc_attr($speed); ?>s;" data-bv-duplicate="true">
            <div class="bv-ticker__title"><?php echo esc_html($atts['title']); ?></div>
            <div class="bv-ticker__track">
                <div class="bv-ticker__inner">
                    <?php foreach ($items as $row) : ?>
                        <span class="bv-ticker__item">
                            <strong><?php echo esc_html($row['display'] ?? $row['label']); ?></strong>
                            <span class="bv-ticker__price">Alış: <?php echo esc_html($row['alis']); ?></span>
                            <span class="bv-ticker__price">Satış: <?php echo esc_html($row['satis']); ?></span>
                            <?php if ($row['change'] !== '') : ?>
                                <?php $cls = $this->change_class($row['change']); ?>
                                <span class="bv-ticker__change <?php echo esc_attr($cls); ?>"><?php echo esc_html($row['change']); ?></span>
                            <?php endif; ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php if ($updated) : ?>
                <div class="bv-ticker__meta">Güncelleme: <?php echo esc_html($updated); ?></div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    public function shortcode_table($atts) {
        $settings = $this->api->get_settings();
        $data  = $this->api->fetch();
        $items = $this->api->filter_items($data, $settings['table_items']);
        $updated = $this->api->get_update_time($data);

        // Seçili enstrümanlar eşleşmezse tabloyu boş bırakmamak için tüm listeye düş
        if (empty($items) && !empty($settings['table_items'])) {
            $items = $this->api->filter_items($data, []);
        }

        if (empty($items)) {
            return '';
        }

        $this->ensure_assets();

        // Gruplama: Type alanına göre alt tablolara ayır
        $groups = [];
        $precious_slugs = [
            'gram-altin',
            'gram-has-altin',
            'ceyrek-altin',
            'yarim-altin',
            'tam-altin',
            'cumhuriyet-altini',
            'ata-altin',
            '14-ayar-altin',
            '18-ayar-altin',
            '22-ayar-bilezik',
            'ikibucuk-altin',
            'besli-altin',
            'gremse-altin',
            'resat-altin',
            'hamit-altin',
            'ons',
            'gumus',
            'gram-platin',
            'gram-paladyum',
        ];
        $blocked_slugs = [
            'xu100',
            'dbitcoin',
            'brent',
            'yia',
        ];
        foreach ($items as $row) {
            $type_raw = $row['type'] ?? '';
            $slug = $row['label'] ?? '';
            $displaySlug = isset($row['display']) ? $this->slugify($row['display']) : '';
            $codeSlug = isset($row['code']) ? $this->slugify($row['code']) : '';

            // Bloklanan enstrümanlar
            if (in_array($slug, $blocked_slugs, true) || in_array($displaySlug, $blocked_slugs, true) || in_array($codeSlug, $blocked_slugs, true)) {
                continue;
            }

            $type = $this->normalize_type($type_raw);
            // Precious zorlaması: slug/display/code herhangi biri eşleşirse türü Değerli Madenler yap
            if (in_array($slug, $precious_slugs, true) || in_array($displaySlug, $precious_slugs, true) || in_array($codeSlug, $precious_slugs, true)) {
                $type = 'Değerli Madenler';
            }

            // Değerli Madenler grubuna zorlanmadıysa ve type Genel ise, kıymetli değilse atla
            if ($type === 'Genel' && !in_array($slug, $precious_slugs, true) && !in_array($displaySlug, $precious_slugs, true) && !in_array($codeSlug, $precious_slugs, true)) {
                // Genel grupta ama kıymetli değil; diğer gruplara da girmesin
                continue;
            }

            // Değerli Madenler grubuna girenlerin gerçekten precious olmasını garanti et
            if ($type === 'Değerli Madenler' && !in_array($slug, $precious_slugs, true) && !in_array($displaySlug, $precious_slugs, true) && !in_array($codeSlug, $precious_slugs, true)) {
                continue;
            }

            $groups[$type][] = $row;
        }

        ob_start(); ?>
        <div class="bv-table-wrap">
            <?php if ($updated) : ?>
                <div class="bv-meta">Güncelleme: <?php echo esc_html($updated); ?></div>
            <?php endif; ?>
            <div class="bv-grid">
                <?php foreach ($groups as $type => $rows) : ?>
                    <div class="bv-group">
                        <div class="bv-group__title"><?php echo esc_html($type); ?></div>
                        <table class="bv-table">
                            <thead>
                                <tr>
                                    <th>Enstrüman</th>
                                    <th>Alış</th>
                                    <th>Satış</th>
                                    <th>Değişim</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rows as $row) : ?>
                                    <tr>
                                        <td><?php echo esc_html($row['display'] ?? $row['label']); ?></td>
                                        <td><?php echo esc_html($row['alis']); ?></td>
                                        <td><?php echo esc_html($row['satis']); ?></td>
                                        <td>
                                            <?php if ($row['change'] !== '') : ?>
                                                <?php $cls = $this->change_class($row['change']); ?>
                                                <span class="bv-change <?php echo esc_attr($cls); ?>"><?php echo esc_html($row['change']); ?></span>
                                            <?php else : ?>
                                                <span class="bv-change bv-change--flat">—</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    private function change_class($change) {
        $c = trim((string) $change);
        if ($c === '') {
            return 'bv-change--flat';
        }

        // Normalize decimal separators and percent signs
        $normalized = str_replace(['%', ' '], '', $c);
        $normalized = str_replace(',', '.', $normalized);

        // If explicit sign exists, honor it
        if (strpos($normalized, '-') === 0) {
            return 'bv-change--down';
        }
        if (strpos($normalized, '+') === 0) {
            return 'bv-change--up';
        }

        // Fallback: numeric check
        $num = floatval($normalized);
        if ($num > 0) {
            return 'bv-change--up';
        }
        if ($num < 0) {
            return 'bv-change--down';
        }
        return 'bv-change--flat';
    }

    private function normalize_type($type) {
        $t = strtolower(trim($type));
        // Ek heuristik: label/code bazlı tahmin için ileride genişletilebilir
        switch ($t) {
            case 'currency':
                return 'Döviz';
            case 'metal':
            case 'precious':
            case 'preciousmetal':
            case 'precious_metal':
            case 'bullion':
            case 'commodity':
            case 'commodities':
            case 'emtia':
            case 'gold':
                return 'Değerli Madenler';
            case 'cryptocurrency':
            case 'crypto':
                return 'Kripto';
            case '':
                return 'Genel';
            default:
                return ucfirst($t);
        }
    }

    private function slugify($text) {
        if ($text === null) {
            return '';
        }
        $tr = ['ı'=>'i','İ'=>'i','ğ'=>'g','Ğ'=>'g','ü'=>'u','Ü'=>'u','ş'=>'s','Ş'=>'s','ö'=>'o','Ö'=>'o','ç'=>'c','Ç'=>'c'];
        $text = strtr($text, $tr);
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
        return trim($text, '-');
    }
}

