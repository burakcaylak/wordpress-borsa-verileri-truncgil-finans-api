<?php
if (!defined('ABSPATH')) {
    exit;
}

class Borsa_Verileri_Api {
    private $option_name = 'borsa_verileri_settings';
    private $defaults = [
        'api_version'   => 'v3',
        'cache_ttl'     => 300,
        'header_enable' => 0,
        'header_items'  => ['Dolar', 'Euro', 'Gram Altın', 'Çeyrek Altın'],
        'table_items'   => [],
        'ticker_title'  => 'Piyasa Verileri',
        'bg_color'      => '#0033A1',
        'text_color'    => '#ffffff',
        'accent_color'  => '#6dd400',
        'ticker_speed'  => 60, // saniye
    ];

    private $slug_map = [
        'Ons'                 => 'ons',
        'Gram Altın'          => 'gram-altin',
        'Gram Has Altın'      => 'gram-has-altin',
        'Çeyrek Altın'        => 'ceyrek-altin',
        'Yarım Altın'         => 'yarim-altin',
        'Tam Altın'           => 'tam-altin',
        'Cumhuriyet Altını'   => 'cumhuriyet-altini',
        'Ata Altın'           => 'ata-altin',
        '14 Ayar Altın'       => '14-ayar-altin',
        '18 Ayar Altın'       => '18-ayar-altin',
        '22 Ayar Bilezik'     => '22-ayar-bilezik',
        'İkibuçuk Altın'      => 'ikibucuk-altin',
        'Beşli Altın'         => 'besli-altin',
        'Gremse Altın'        => 'gremse-altin',
        'Reşat Altın'         => 'resat-altin',
        'Hamit Altın'         => 'hamit-altin',
        'Gümüş'               => 'gumus',
        'Gram Platin'         => 'gram-platin',
        'Gram Paladyum'       => 'gram-paladyum',
        'GPL'                 => 'gram-platin',
        'PAL'                 => 'gram-paladyum',
        'HAS'                 => 'gram-has-altin',
        // Palladium / Platinum kod ve adları
        'Palladium'           => 'gram-paladyum',
        'PALADYUM'            => 'gram-paladyum',
        'PALLADIUM'           => 'gram-paladyum',
        'Platinyum'           => 'gram-platin',
        'PLATIN'              => 'gram-platin',
        'PLATINUM'            => 'gram-platin',
        // GRA kodu (Gram Altın)
        'GRA'                 => 'gram-altin',
        // Üstünlük için kod bazlı eşleşmeler
        'ONS'                 => 'ons',
        'GRAMALTIN'           => 'gram-altin',
        'GRAMHASALTIN'        => 'gram-has-altin',
        'CEYREKALTIN'         => 'ceyrek-altin',
        'YARIMALTIN'          => 'yarim-altin',
        'TAMALTIN'            => 'tam-altin',
        'CUMHURIYETALTINI'    => 'cumhuriyet-altini',
        'ATAALTIN'            => 'ata-altin',
        '14AYARALTIN'         => '14-ayar-altin',
        '18AYARALTIN'         => '18-ayar-altin',
        '22AYARBILEZIK'       => '22-ayar-bilezik',
        'IKIBUCUKALTIN'       => 'ikibucuk-altin',
        'BESLIALTIN'          => 'besli-altin',
        'GREMSEALTIN'         => 'gremse-altin',
        'RESATALTIN'          => 'resat-altin',
        'HAMITALTIN'          => 'hamit-altin',
        'GUMUS'               => 'gumus',
        'GRAMPLATIN'          => 'gram-platin',
        'GRAMPALADYUM'        => 'gram-paladyum',
        'PALLADIUM'           => 'gram-paladyum',
        'PALADYUM'            => 'gram-paladyum',
        'PLATIN'              => 'gram-platin',
        'PLATINUM'            => 'gram-platin',
    ];

    private $display_map = [
        'Dolar'                  => 'USD',
        'Euro'                   => 'EUR',
        'İngiliz Sterlini'       => 'GBP',
        'İsviçre Frangı'         => 'CHF',
        'Kanada Doları'          => 'CAD',
        'Avustralya Doları'      => 'AUD',
        'Suudi Arabistan Riyali' => 'SAR',
        'Japon Yeni'             => 'JPY',
        'Kuveyt Dinarı'          => 'KWD',
        'Norveç Kronu'           => 'NOK',
        'Danimarka Kronu'        => 'DKK',
        'İsveç Kronu'            => 'SEK',
        'Bulgar Levası'          => 'BGN',
        'Ruble'                  => 'RUB',
        'İran Riyali'            => 'IRR',
        'Zloty'                  => 'PLN',
        'Çin Yuanı'              => 'CNY',
        'Gümüş'                  => 'XAG',
        // Altınlar ve metalller
        'Ons'                    => 'ONS',
        'Gram Altın'             => 'Gram Altın',
        'Gram Has Altın'         => 'Gram Has Altın',
        'Çeyrek Altın'           => 'Çeyrek Altın',
        'Yarım Altın'            => 'Yarım Altın',
        'Tam Altın'              => 'Tam Altın',
        'Cumhuriyet Altını'      => 'Cumhuriyet Altını',
        'Ata Altın'              => 'Ata Altın',
        '14 Ayar Altın'          => '14 Ayar Altın',
        '18 Ayar Altın'          => '18 Ayar Altın',
        '22 Ayar Bilezik'        => '22 Ayar Bilezik',
        'İkibuçuk Altın'         => 'İkibuçuk Altın',
        'Beşli Altın'            => 'Beşli Altın',
        'Gremse Altın'           => 'Gremse Altın',
        'Reşat Altın'            => 'Reşat Altın',
        'Hamit Altın'            => 'Hamit Altın',
        'Gümüş'                  => 'Gümüş',
        'Gram Platin'            => 'Gram Platin',
        'Gram Paladyum'          => 'Gram Paladyum',
        'GPL'                    => 'GPL - Platinum',
        'PAL'                    => 'PAL - Palladium',
        'HAS'                    => 'Gram Has Altın',
        // Palladium / Platinum kod ve adları
        'Palladium'              => 'Gram Paladyum',
        'PALADYUM'               => 'Gram Paladyum',
        'PALLADIUM'              => 'Gram Paladyum',
        'Platinyum'              => 'Gram Platin',
        'PLATIN'                 => 'Gram Platin',
        'PLATINUM'               => 'Gram Platin',
        // GRA kodu (Gram Altın)
        'GRA'                    => 'Gram Altın',
        // Kodlar için
        'ONS'                    => 'ONS',
        'GRAMALTIN'              => 'Gram Altın',
        'GRAMHASALTIN'           => 'Gram Has Altın',
        'CEYREKALTIN'            => 'Çeyrek Altın',
        'YARIMALTIN'             => 'Yarım Altın',
        'TAMALTIN'               => 'Tam Altın',
        'CUMHURIYETALTINI'       => 'Cumhuriyet Altını',
        'ATAALTIN'               => 'Ata Altın',
        '14AYARALTIN'            => '14 Ayar Altın',
        '18AYARALTIN'            => '18 Ayar Altın',
        '22AYARBILEZIK'          => '22 Ayar Bilezik',
        'IKIBUCUKALTIN'          => 'İkibuçuk Altın',
        'BESLIALTIN'             => 'Beşli Altın',
        'GREMSEALTIN'            => 'Gremse Altın',
        'RESATALTIN'             => 'Reşat Altın',
        'HAMITALTIN'             => 'Hamit Altın',
        'GUMUS'                  => 'Gümüş',
        'GRAMPLATIN'             => 'Gram Platin',
        'GRAMPALADYUM'           => 'Gram Paladyum',
    ];

    private $slug_display_map = [
        'ons'                => 'ONS',
        'gram-altin'         => 'Gram Altın',
        'gram-has-altin'     => 'Gram Has Altın',
        'ceyrek-altin'       => 'Çeyrek Altın',
        'yarim-altin'        => 'Yarım Altın',
        'tam-altin'          => 'Tam Altın',
        'cumhuriyet-altini'  => 'Cumhuriyet Altını',
        'ata-altin'          => 'Ata Altın',
        '14-ayar-altin'      => '14 Ayar Altın',
        '18-ayar-altin'      => '18 Ayar Altın',
        '22-ayar-bilezik'    => '22 Ayar Bilezik',
        'ikibucuk-altin'     => 'İkibuçuk Altın',
        'besli-altin'        => 'Beşli Altın',
        'gremse-altin'       => 'Gremse Altın',
        'resat-altin'        => 'Reşat Altın',
        'hamit-altin'        => 'Hamit Altın',
        'gumus'              => 'Gümüş',
        'gram-platin'        => 'Gram Platin',
        'gram-paladyum'      => 'Gram Paladyum',
    ];

    public function get_settings() {
        $saved = get_option($this->option_name, []);
        $settings = wp_parse_args($saved, $this->defaults);

        $settings['header_items'] = $this->normalize_list($settings['header_items']);
        $settings['table_items']  = $this->normalize_list($settings['table_items']);

        return $settings;
    }

    public function get_endpoint($version) {
        switch ($version) {
            case 'v1':
                return 'https://finans.truncgil.com/today.json';
            case 'v2':
                return 'https://finans.truncgil.com/v2/today.json';
            case 'v4':
                return 'https://finans.truncgil.com/v4/today.json';
            default:
                return 'https://finans.truncgil.com/v3/today.json';
        }
    }

    public function fetch($force = false) {
        $settings = $this->get_settings();
        $cache_key = 'borsa_verileri_' . $settings['api_version'];

        if (!$force) {
            $cached = get_transient($cache_key);
            if ($cached !== false) {
                return $cached;
            }
        }

        // Timeout'u 5 saniyeye düşür (performans için)
        $timeout = 5;
        $response = wp_remote_get($this->get_endpoint($settings['api_version']), [
            'timeout' => $timeout,
            'sslverify' => true, // SSL doğrulaması açık
        ]);

        if (is_wp_error($response) && $settings['api_version'] === 'v4') {
            // v4 başarısızsa v3'e geri dön
            $response = wp_remote_get($this->get_endpoint('v3'), [
                'timeout' => $timeout,
                'sslverify' => true,
            ]);
        }

        if (is_wp_error($response)) {
            // Hata durumunda eski cache'i döndür (varsa) - site çökmesin
            $old_cache = get_transient($cache_key . '_backup');
            if ($old_cache !== false) {
                return $old_cache;
            }
            return [];
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (!is_array($data)) {
            // v4 decode edilemediyse v3'e geri dön
            if ($settings['api_version'] === 'v4') {
                $fallback = wp_remote_get($this->get_endpoint('v3'), [
                    'timeout' => $timeout,
                    'sslverify' => true,
                ]);
                if (!is_wp_error($fallback)) {
                    $body = wp_remote_retrieve_body($fallback);
                    $data = json_decode($body, true);
                }
            }
            if (!is_array($data)) {
                // Hata durumunda eski cache'i döndür
                $old_cache = get_transient($cache_key . '_backup');
                if ($old_cache !== false) {
                    return $old_cache;
                }
                return [];
            }
        }

        $cache_ttl = max(30, (int) $settings['cache_ttl']);
        set_transient($cache_key, $data, $cache_ttl);
        // Backup cache olarak da kaydet (daha uzun süre - 1 saat)
        set_transient($cache_key . '_backup', $data, HOUR_IN_SECONDS);
        
        return $data;
    }

    public function filter_items($data, $only = []) {
        if (!is_array($data)) {
            return [];
        }

        $blocked = ['Güncelleme Tarihi', 'Update_Date', 'Last_Update'];
        $items = [];
        $only_norm = array_map([$this, 'format_label'], $only);

        foreach ($data as $label => $values) {
            if (in_array($label, $blocked, true)) {
                continue;
            }
            $code = $label;
            $name = is_array($values) && isset($values['Name']) ? $values['Name'] : '';
            $formatted = $this->format_label($label);
            $display   = $this->display_label($label, $formatted);
            $display_slug = $this->format_label($display);
            $name_slug = $name ? $this->format_label($name) : '';

            if (!empty($only)) {
                $match = in_array($label, $only, true)
                    || in_array($formatted, $only, true)
                    || in_array($display, $only, true)
                    || in_array($formatted, $only_norm, true)
                    || in_array($display_slug, $only_norm, true)
                    || ($name && in_array($name, $only, true))
                    || ($name_slug && in_array($name_slug, $only_norm, true))
                    || in_array($code, $only, true);

                // Legacy match: gram-altin -> altin-gram
                if (!$match && strpos($formatted, 'altin-') !== false) {
                    $rev = implode('-', array_reverse(explode('-', $formatted)));
                    $match = in_array($rev, $only, true) || in_array($rev, $only_norm, true);
                }

                if (!$match) {
                    continue;
                }
            }

            if (!is_array($values)) {
                continue;
            }

            $alis   = $values['Alış'] ?? ($values['Buying'] ?? '');
            $satis  = $values['Satış'] ?? ($values['Selling'] ?? '');
            $change = $values['Change'] ?? ($values['Değişim'] ?? ($values['Degisim'] ?? ''));
            $type   = $values['Type'] ?? '';

            $items[] = [
                'label'  => $formatted,
                'display'=> $display,
                'code'   => $code,
                'name'   => $name,
                'alis'   => $alis,
                'satis'  => $satis,
                'change' => $change,
                'type'   => $type,
            ];
        }

        if (!empty($only)) {
            $order = array_values($only);
            $order_norm = array_map([$this, 'format_label'], $order);
            usort($items, function ($a, $b) use ($order, $order_norm) {
                $pa = $this->match_index($a, $order, $order_norm);
                $pb = $this->match_index($b, $order, $order_norm);
                return $pa <=> $pb;
            });
        }

        return $items;
    }

    public function normalize_list($value) {
        if (is_array($value)) {
            $value = implode(',', $value);
        }
        $parts = array_filter(array_map('trim', explode(',', (string) $value)));
        return array_values(array_unique($parts));
    }

    public function get_update_time($data) {
        if (!is_array($data)) {
            return '';
        }

        $candidates = [
            $data['Güncelleme Tarihi'] ?? null,
            $data['Update_Date'] ?? null,
            $data['Last_Update'] ?? null,
        ];

        foreach ($candidates as $raw) {
            if (empty($raw) || !is_string($raw)) {
                continue;
            }
            // Beklenen format: "YYYY-MM-DD HH:MM:SS" veya benzeri
            if (preg_match('/([0-2][0-9]:[0-5][0-9])(:[0-5][0-9])?/', $raw, $m)) {
                return $m[1];
            }
        }

        return '';
    }

    private function format_label($label) {
        if (isset($this->slug_map[$label])) {
            return $this->slug_map[$label];
        }
        $tr = ['ı'=>'i','İ'=>'i','ğ'=>'g','Ğ'=>'g','ü'=>'u','Ü'=>'u','ş'=>'s','Ş'=>'s','ö'=>'o','Ö'=>'o','ç'=>'c','Ç'=>'c'];
        $label = strtr($label, $tr);
        $label = strtolower($label);
        $label = preg_replace('/[^a-z0-9]+/i', '-', $label);
        $label = trim($label, '-');
        return $label ?: 'enstruman';
    }

    private function display_label($label, $formatted) {
        if (isset($this->display_map[$label])) {
            return $this->display_map[$label];
        }
        if (isset($this->slug_display_map[$formatted])) {
            return $this->slug_display_map[$formatted];
        }
        // Kodlar büyük harf olarak gelebilir
        $upper = strtoupper($label);
        if (isset($this->display_map[$upper])) {
            return $this->display_map[$upper];
        }
        if (isset($this->slug_map[$upper]) && isset($this->slug_display_map[$this->slug_map[$upper]])) {
            return $this->slug_display_map[$this->slug_map[$upper]];
        }
        // Altın türevleri için slug'ı okunur forma çevir (son çare)
        if (strpos($formatted, 'altin-') === 0 || strpos($formatted, 'bilezik-') === 0 || strpos($formatted, 'ons') === 0 || strpos($formatted, 'gumus') === 0) {
            $parts = explode('-', $formatted);
            $parts = array_map(function ($p) {
                $p = strtolower($p);
                if ($p === 'altin') {
                    return 'Altın';
                }
                if ($p === 'ons') {
                    return 'ONS';
                }
                if ($p === 'bilezik') {
                    return 'Bilezik';
                }
                if ($p === 'gumus') {
                    return 'Gümüş';
                }
                if ($p === 'gram') {
                    return 'Gram';
                }
                if ($p === 'has') {
                    return 'Has';
                }
                return ucfirst($p);
            }, $parts);
            return implode(' ', $parts);
        }
        return $label;
    }

    private function match_index($row, $order, $order_norm) {
        $candidates = [
            $row['label'] ?? '',
            $row['display'] ?? '',
            $row['code'] ?? '',
            $row['name'] ?? '',
            isset($row['display']) ? $this->format_label($row['display']) : '',
            isset($row['code']) ? $this->format_label($row['code']) : '',
            isset($row['name']) ? $this->format_label($row['name']) : '',
            isset($row['label']) ? $this->format_label($row['label']) : '',
        ];
        foreach ($order as $i => $token) {
            if ($token === '') {
                continue;
            }
            $tokenNorm = $order_norm[$i] ?? $this->format_label($token);
            if (in_array($token, $candidates, true) || in_array($tokenNorm, $candidates, true)) {
                return $i;
            }
        }
        return PHP_INT_MAX;
    }
}

