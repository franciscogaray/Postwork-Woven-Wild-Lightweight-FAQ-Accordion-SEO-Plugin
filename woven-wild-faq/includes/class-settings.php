<?php
class WW_FAQ_Settings {
    public static function init() {
        add_action('admin_menu', [__CLASS__, 'add_admin_menu']);
        add_action('admin_init', [__CLASS__, 'settings_init']);
        add_action('wp_head', [__CLASS__, 'apply_custom_styles']);
    }

    public static function add_admin_menu() {
        add_options_page('Woven & Wild FAQ', 'W&W FAQ Settings', 'manage_options', 'ww_faq', [__CLASS__, 'settings_page']);
    }

    public static function settings_init() {
        register_setting('ww_faq_plugin', 'ww_faq_settings');
        add_settings_section('ww_faq_section', 'Visual Customization', null, 'ww_faq');

        add_settings_field('primary_color', 'Primary Brand Color', [__CLASS__, 'color_render'], 'ww_faq', 'ww_faq_section');
        add_settings_field('border_radius', 'Border Radius (px)', [__CLASS__, 'radius_render'], 'ww_faq', 'ww_faq_section');
    }

    public static function color_render() {
        $options = get_option('ww_faq_settings');
        echo "<input type='color' name='ww_faq_settings[primary_color]' value='" . ($options['primary_color'] ?? '#000000') . "'>";
    }

    public static function radius_render() {
        $options = get_option('ww_faq_settings');
        echo "<input type='number' name='ww_faq_settings[border_radius]' value='" . ($options['border_radius'] ?? '0') . "'>";
    }

    public static function settings_page() {
        ?>
        <form action='options.php' method='post'>
            <h2>Woven & Wild: FAQ Settings</h2>
            <?php
            settings_fields('ww_faq_plugin');
            do_settings_sections('ww_faq');
            submit_button();
            ?>
        </form>
        <?php
    }

    public static function apply_custom_styles() {
        $options = get_option('ww_faq_settings');
        $color = $options['primary_color'] ?? '#000000';
        $radius = ($options['border_radius'] ?? '0') . 'px';

        echo "<style>
            .ww-faq-question { color: $color; }
            .ww-faq-item { border-radius: $radius; border: 1px solid $color; margin-bottom: 10px; }
        </style>";
    }
}
WW_FAQ_Settings::init();