<?php
if (!defined('ABSPATH')) {
    exit;
}

class Borsa_Verileri_Settings {
    private $api;
    private $option_name = 'borsa_verileri_settings';

    public function __construct(Borsa_Verileri_Api $api) {
        $this->api = $api;
        add_action('admin_menu', [$this, 'menu']);
        add_action('admin_init', [$this, 'register']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
    }

    public function menu() {
        add_options_page(
            'Borsa Verileri',
            'Borsa Verileri',
            'manage_options',
            'borsa-verileri',
            [$this, 'page']
        );
    }

    public function register() {
        register_setting('borsa_verileri', $this->option_name, [$this, 'sanitize']);

        add_settings_section('bv_general', '', function () {
            echo '<p>Trunçgil Finans API ayarları.</p>';
        }, 'borsa-verileri');

        add_settings_field('api_version', 'API Versiyonu', [$this, 'field_api_version'], 'borsa-verileri', 'bv_general');
        add_settings_field('cache_ttl', 'Önbellek (sn)', [$this, 'field_cache'], 'borsa-verileri', 'bv_general');
        add_settings_field('header_enable', 'Header Ticker', [$this, 'field_header_enable'], 'borsa-verileri', 'bv_general');
        add_settings_field('header_items', 'Ticker Enstrümanları', [$this, 'field_header_items'], 'borsa-verileri', 'bv_general');
        add_settings_field('table_items', 'Tablo Enstrümanları', [$this, 'field_table_items'], 'borsa-verileri', 'bv_general');
        add_settings_field('ticker_title', 'Başlık', [$this, 'field_title'], 'borsa-verileri', 'bv_general');
        add_settings_field('colors', 'Renkler', [$this, 'field_colors'], 'borsa-verileri', 'bv_general');
        add_settings_field('ticker_speed', 'Ticker Hızı (sn)', [$this, 'field_ticker_speed'], 'borsa-verileri', 'bv_general');
    }

    public function sanitize($input) {
        $defaults = $this->api->get_settings();
        $output = [];

        $output['api_version'] = in_array($input['api_version'] ?? 'v3', ['v1', 'v2', 'v3', 'v4'], true) ? $input['api_version'] : 'v3';
        $output['cache_ttl']   = max(30, absint($input['cache_ttl'] ?? $defaults['cache_ttl']));
        $output['header_enable'] = !empty($input['header_enable']) ? 1 : 0;
        $output['ticker_speed']  = min(300, max(15, absint($input['ticker_speed'] ?? $defaults['ticker_speed'])));

        $header_raw = $input['header_items'] ?? '';
        $output['header_items'] = $this->api->normalize_list($header_raw);

        $table_raw = $input['table_items'] ?? '';
        $output['table_items'] = $this->api->normalize_list($table_raw);

        $output['ticker_title'] = sanitize_text_field($input['ticker_title'] ?? $defaults['ticker_title']);
        $output['bg_color']     = sanitize_hex_color($input['bg_color'] ?? $defaults['bg_color']);
        $output['text_color']   = sanitize_hex_color($input['text_color'] ?? $defaults['text_color']);
        $output['accent_color'] = sanitize_hex_color($input['accent_color'] ?? $defaults['accent_color']);

        return $output;
    }

    private function options() {
        return $this->api->get_settings();
    }

    public function page() {
        ?>
        <div class="wrap bv-wrap">
            <h1>Borsa Verileri <span class="bv-badge">Kurumsal</span></h1>
            <div class="bv-card">
                <form action="options.php" method="post">
                    <table class="form-table bv-form-table" role="presentation">
                        <?php
                        settings_fields('borsa_verileri');
                        do_settings_sections('borsa-verileri');
                        ?>
                    </table>
                    <?php submit_button('Kaydet'); ?>
                </form>
                <p><strong>Kısa kodlar:</strong> <code>[borsa_ticker]</code> ve <code>[borsa_tablosu]</code></p>
                <p class="description bv-description">Header ticker otomatik ekleme için temanız <code>wp_footer</code> ya da <code>wp_body_open</code> çağırıyor olmalı; Elementor için kısa kodu doğrudan widget içine ekleyebilirsiniz.</p>
            </div>
        </div>
        <?php
    }

    public function field_api_version() {
        $o = $this->options(); ?>
        <label><input type="radio" name="<?php echo esc_attr($this->option_name); ?>[api_version]" value="v1" <?php checked($o['api_version'], 'v1'); ?> /> v1 <span class="description bv-description">TCMB verisi, temel set</span></label><br>
        <label><input type="radio" name="<?php echo esc_attr($this->option_name); ?>[api_version]" value="v2" <?php checked($o['api_version'], 'v2'); ?> /> v2 <span class="description bv-description">Türkçe karektersiz, boşluksuz isimler</span></label><br>
        <label><input type="radio" name="<?php echo esc_attr($this->option_name); ?>[api_version]" value="v3" <?php checked($o['api_version'], 'v3'); ?> /> v3 (önerilen) <span class="description bv-description">Serbest piyasa + anlık % değişim</span></label><br>
        <label><input type="radio" name="<?php echo esc_attr($this->option_name); ?>[api_version]" value="v4" <?php checked($o['api_version'], 'v4'); ?> /> v4 <span class="description bv-description">Genişletilmiş set + kripto (finans.truncgil.com/v4)</span></label>
        <?php
    }

    public function field_cache() {
        $o = $this->options(); ?>
        <input class="bv-input" type="number" min="30" step="30" name="<?php echo esc_attr($this->option_name); ?>[cache_ttl]" value="<?php echo esc_attr($o['cache_ttl']); ?>" />
        <p class="description bv-description">API çağrıları arasında bekleme süresi (saniye).</p>
        <?php
    }

    public function field_header_enable() {
        $o = $this->options(); ?>
        <label><input type="checkbox" name="<?php echo esc_attr($this->option_name); ?>[header_enable]" value="1" <?php checked($o['header_enable'], 1); ?> /> Header’a otomatik ticker ekle (wp_footer/wp_body_open)</label>
        <?php
    }

    public function field_header_items() {
        $o = $this->options(); ?>
        <input type="text" class="regular-text bv-input" name="<?php echo esc_attr($this->option_name); ?>[header_items]" value="<?php echo esc_attr(implode(', ', $o['header_items'])); ?>" placeholder="USD, EUR, Gram Altın, Çeyrek Altın" />
        <p class="description bv-description">Virgülle ayır. Boşsa tüm enstrümanlar. Dövizde kod (USD, EUR), altında isim (Gram Altın, Çeyrek Altın) yazabilirsiniz.</p>
        <?php
    }

    public function field_table_items() {
        $o = $this->options(); ?>
        <input type="text" class="regular-text bv-input" name="<?php echo esc_attr($this->option_name); ?>[table_items]" value="<?php echo esc_attr(implode(', ', $o['table_items'])); ?>" placeholder="USD, EUR, Gram Altın, Çeyrek Altın" />
        <p class="description bv-description">Boşsa tüm enstrümanlar. Döviz için kod, altın için isim kullanın.</p>
        <?php
    }

    public function field_title() {
        $o = $this->options(); ?>
        <input type="text" class="regular-text bv-input" name="<?php echo esc_attr($this->option_name); ?>[ticker_title]" value="<?php echo esc_attr($o['ticker_title']); ?>" />
        <?php
    }

    public function field_colors() {
        $o = $this->options(); ?>
        <label>Arka plan <input type="text" name="<?php echo esc_attr($this->option_name); ?>[bg_color]" value="<?php echo esc_attr($o['bg_color']); ?>" class="regular-text bv-input-color" placeholder="#0033A1" /></label><br>
        <label>Yazı <input type="text" name="<?php echo esc_attr($this->option_name); ?>[text_color]" value="<?php echo esc_attr($o['text_color']); ?>" class="regular-text bv-input-color" placeholder="#FFFFFF" /></label><br>
        <label>Vurgu <input type="text" name="<?php echo esc_attr($this->option_name); ?>[accent_color]" value="<?php echo esc_attr($o['accent_color']); ?>" class="regular-text bv-input-color" placeholder="#6dd400" /></label>
        <?php
    }

    public function field_ticker_speed() {
        $o = $this->options(); ?>
        <input class="bv-input" type="number" min="15" max="300" step="5" name="<?php echo esc_attr($this->option_name); ?>[ticker_speed]" value="<?php echo esc_attr($o['ticker_speed']); ?>" />
        <p class="description bv-description">Kayan ticker süresi (saniye). Küçük değer daha hızlı.</p>
        <?php
    }

    public function enqueue_admin_assets($hook) {
        if ($hook !== 'settings_page_borsa-verileri') {
            return;
        }
        wp_enqueue_style('borsa-verileri-admin', BV_PLUGIN_URL . 'assets/css/admin.css', [], BV_PLUGIN_VERSION);
    }
}

