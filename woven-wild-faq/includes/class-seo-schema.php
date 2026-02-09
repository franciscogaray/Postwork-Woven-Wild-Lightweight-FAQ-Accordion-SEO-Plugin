<?php
class WW_FAQ_Schema {
    private static $items = [];

    public static function add_item($question, $answer) {
        self::$items[] = [
            '@type' => 'Question',
            'name' => esc_html($question),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => wp_strip_all_tags($answer)
            ]
        ];
    }

    public static function inject_schema() {
        if (empty(self::$items)) return;

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => self::$items
        ];

        echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
    }
}
add_action('wp_head', ['WW_FAQ_Schema', 'inject_schema']);