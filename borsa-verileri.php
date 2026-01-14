<?php
/**
 * Plugin Name: Borsa Verileri
 * Description: Trunçgil Finans API verilerini çekip header ticker ve tablo embedleri oluşturur.
 * Version: 1.0.0
 * Author: Ahmet Burak Çaylak
 * Author URI: https://www.burakcaylak.com/
 * Text Domain: borsa-verileri
 */

if (!defined('ABSPATH')) {
    exit;
}

define('BV_PLUGIN_FILE', __FILE__);
define('BV_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('BV_PLUGIN_URL', plugin_dir_url(__FILE__));
define('BV_PLUGIN_VERSION', '1.0.0');

require_once BV_PLUGIN_DIR . 'includes/class-borsa-verileri-api.php';
require_once BV_PLUGIN_DIR . 'includes/class-borsa-verileri-settings.php';
require_once BV_PLUGIN_DIR . 'includes/class-borsa-verileri-render.php';

function bv_bootstrap() {
    $api = new Borsa_Verileri_Api();
    new Borsa_Verileri_Settings($api);
    new Borsa_Verileri_Render($api);
}
add_action('plugins_loaded', 'bv_bootstrap');

