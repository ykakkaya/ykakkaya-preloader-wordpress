<?php
/*
Plugin Name: Ykakkaya Preloader
Description: Ön ve arka yüzlü logo ile preloader animasyonu ekler. Arkaplan rengi veya şeffaf seçilebilir.
Version: 1.2
Author: Ykakkaya
*/

if (!defined('ABSPATH')) exit;

// Admin Menü
add_action('admin_menu', function() {
    add_options_page(
        'Ykakkaya Preloader',
        'Ykakkaya Preloader',
        'manage_options',
        'ykakkaya-preloader',
        'ykakkaya_preloader_settings_page'
    );
});

// Ayarlar Sayfası
function ykakkaya_preloader_settings_page() {
    ?>
    <div class="wrap">
        <h1>Ykakkaya Preloader Ayarları</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('ykakkaya_preloader_settings');
            do_settings_sections('ykakkaya_preloader_settings');
            ?>
            <table class="form-table">
                <tr>
                    <th scope="row">Ön Yüz Logo</th>
                    <td>
                        <input type="text" name="ykakkaya_preloader_front" id="ykakkaya_preloader_front" value="<?php echo esc_attr(get_option('ykakkaya_preloader_front')); ?>" style="width:60%;" />
                        <input type="button" class="button upload-logo" data-target="ykakkaya_preloader_front" value="Seç" />
                    </td>
                </tr>
                <tr>
                    <th scope="row">Arka Yüz Logo</th>
                    <td>
                        <input type="text" name="ykakkaya_preloader_back" id="ykakkaya_preloader_back" value="<?php echo esc_attr(get_option('ykakkaya_preloader_back')); ?>" style="width:60%;" />
                        <input type="button" class="button upload-logo" data-target="ykakkaya_preloader_back" value="Seç" />
                    </td>
                </tr>
                <tr>
                    <th scope="row">Arkaplan Rengi</th>
                    <td>
                        <input type="color" name="ykakkaya_preloader_bg" value="<?php echo esc_attr(get_option('ykakkaya_preloader_bg', '#ffffff')); ?>" />
                        <label><input type="checkbox" name="ykakkaya_preloader_transparent" value="1" <?php checked(1, get_option('ykakkaya_preloader_transparent', 0)); ?> /> Transparent (şeffaf)</label>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Yükleme Süresi (ms)</th>
                    <td>
                        <input type="number" name="ykakkaya_preloader_delay" value="<?php echo esc_attr(get_option('ykakkaya_preloader_delay', 0)); ?>" /> ms
                        <p class="description">0 = Sayfa tamamen yüklenince kaybolur. Örn: 2000 = 2 saniye sonra kaybolur.</p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

// Ayarları Kaydet
add_action('admin_init', function() {
    register_setting('ykakkaya_preloader_settings', 'ykakkaya_preloader_front');
    register_setting('ykakkaya_preloader_settings', 'ykakkaya_preloader_back');
    register_setting('ykakkaya_preloader_settings', 'ykakkaya_preloader_bg');
    register_setting('ykakkaya_preloader_settings', 'ykakkaya_preloader_transparent');
    register_setting('ykakkaya_preloader_settings', 'ykakkaya_preloader_delay');
});

// Admin Script
add_action('admin_enqueue_scripts', function($hook) {
    if ($hook == 'settings_page_ykakkaya-preloader') {
        wp_enqueue_media();
        wp_enqueue_script('ykakkaya-preloader-admin', plugin_dir_url(__FILE__).'js/admin.js', ['jquery'], false, true);
    }
});

// Preloader HTML
add_action('wp_body_open', function() {
    $front = esc_url(get_option('ykakkaya_preloader_front'));
    $back  = esc_url(get_option('ykakkaya_preloader_back'));
    $bg    = esc_attr(get_option('ykakkaya_preloader_bg', '#ffffff'));
    $transparent = get_option('ykakkaya_preloader_transparent', 0);

    $backgroundStyle = $transparent ? "background: transparent;" : "background: {$bg};";
    ?>
    <div id="preloader" style="<?php echo $backgroundStyle; ?>">
      <div class="logo-container">
        <div class="logo-flip">
          <?php if ($front): ?><img src="<?php echo $front; ?>" class="front"><?php endif; ?>
          <?php if ($back): ?><img src="<?php echo $back; ?>" class="back"><?php endif; ?>
        </div>
      </div>
    </div>
    <?php
});

// CSS & JS
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('ykakkaya-preloader-style', plugin_dir_url(__FILE__).'css/style.css');
    wp_enqueue_script('ykakkaya-preloader-script', plugin_dir_url(__FILE__).'js/script.js', [], false, true);

    // PHP'den JS'e delay parametresi gönderelim
    wp_localize_script('ykakkaya-preloader-script', 'preloaderVars', [
        'delay' => (int) get_option('ykakkaya_preloader_delay', 0)
    ]);
});
