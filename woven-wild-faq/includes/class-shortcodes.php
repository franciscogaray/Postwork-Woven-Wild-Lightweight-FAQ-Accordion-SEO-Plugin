<?php
class WW_FAQ_Shortcodes {
    public static function init() {
        add_shortcode('faq_wrapper', [__CLASS__, 'render_wrapper']);
        add_shortcode('faq_item', [__CLASS__, 'render_item']);
    }

    public static function render_wrapper($atts, $content = null) {
        return '<div class="ww-faq-container">' . do_shortcode($content) . '</div>';
    }

    public static function render_item($atts, $content = null) {
        $atts = shortcode_atts(['title' => 'FAQ Question'], $atts);
        
        // Store for SEO Schema
        WW_FAQ_Schema::add_item($atts['title'], $content);

        ob_start(); ?>
        <div class="ww-faq-item">
            <button class="ww-faq-question" aria-expanded="false">
                <?php echo esc_html($atts['title']); ?>
                <span class="ww-faq-icon">+</span>
            </button>
            <div class="ww-faq-answer" hidden>
                <div class="ww-faq-content"><?php echo apply_filters('the_content', $content); ?></div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
WW_FAQ_Shortcodes::init();