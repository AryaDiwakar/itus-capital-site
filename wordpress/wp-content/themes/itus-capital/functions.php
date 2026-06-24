<?php
function itus_capital_setup() {
    add_theme_support('title-tag');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
}

add_action('after_setup_theme', 'itus_capital_setup');

function itus_capital_scripts() {
    wp_enqueue_style('itus-capital-style', get_stylesheet_uri(), array(), '2.0.0');
    wp_enqueue_script(
        'itus-capital-navigation',
        get_template_directory_uri() . '/js/navigation.js',
        array(),
        '2.0.0',
        true
    );
}

add_action('wp_enqueue_scripts', 'itus_capital_scripts');

/**
 * Helper: get ACF field with fallback default.
 * Auto-detects the current page ID if not specified.
 */
function itus_get_field($field, $default = '', $post_id = null) {
    if (function_exists('get_field')) {
        if ($post_id === null) {
            $post_id = get_queried_object_id();
            if (!$post_id) {
                $post_id = get_the_ID();
            }
        }
        $value = get_field($field, $post_id);
        if ($value !== null && $value !== false && $value !== '') {
            return $value;
        }
    }
    return $default;
}

// ── ACF: Homepage fields ──────────────────────────────
add_action('acf/init', 'itus_acf_register_homepage_fields');
function itus_acf_register_homepage_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key'    => 'group_itus_homepage',
        'title'  => 'Homepage Sections',
        'fields' => array(

            // ── Hero Tab ──
            array('key' => 'field_itus_hero_tab', 'label' => 'Hero Section', 'name' => '', 'type' => 'tab'),
            array('key' => 'field_itus_hero_heading', 'label' => 'Heading', 'name' => 'hero_heading', 'type' => 'textarea', 'rows' => 3, 'new_lines' => '', 'default_value' => 'An All-Weather Investment Approach Managing Cycles with a Growth Orientation.'),
            array('key' => 'field_itus_hero_paragraph', 'label' => 'Paragraph', 'name' => 'hero_paragraph', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'We view alpha as a function of superior portfolio construction and managing downside. Our capital sits alongside yours.'),
            array('key' => 'field_itus_hero_cta_text', 'label' => 'Button Text', 'name' => 'hero_cta_text', 'type' => 'text', 'default_value' => 'Story Behind Itus'),
            array('key' => 'field_itus_hero_cta_link', 'label' => 'Button Link', 'name' => 'hero_cta_link', 'type' => 'url', 'default_value' => '#'),

            // ── Stats Tab ──
            array('key' => 'field_itus_stats_tab', 'label' => 'Stats Section', 'name' => '', 'type' => 'tab'),
            array('key' => 'field_itus_stat_1_group', 'label' => 'Stat 1', 'name' => 'stat_1', 'type' => 'group', 'sub_fields' => array(
                array('key' => 'field_itus_stat_1_number', 'label' => 'Number', 'name' => 'number', 'type' => 'text', 'default_value' => '₹1,500 Cr', 'wrapper' => array('width' => '30')),
                array('key' => 'field_itus_stat_1_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text', 'default_value' => 'Assets under management', 'wrapper' => array('width' => '70')),
            )),
            array('key' => 'field_itus_stat_2_group', 'label' => 'Stat 2', 'name' => 'stat_2', 'type' => 'group', 'sub_fields' => array(
                array('key' => 'field_itus_stat_2_number', 'label' => 'Number', 'name' => 'number', 'type' => 'text', 'default_value' => '10 Yrs', 'wrapper' => array('width' => '30')),
                array('key' => 'field_itus_stat_2_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text', 'default_value' => 'Navigating full market cycles', 'wrapper' => array('width' => '70')),
            )),
            array('key' => 'field_itus_stat_3_group', 'label' => 'Stat 3', 'name' => 'stat_3', 'type' => 'group', 'sub_fields' => array(
                array('key' => 'field_itus_stat_3_number', 'label' => 'Number', 'name' => 'number', 'type' => 'text', 'default_value' => '100%', 'wrapper' => array('width' => '30')),
                array('key' => 'field_itus_stat_3_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text', 'default_value' => 'Privately owned, founder-led', 'wrapper' => array('width' => '70')),
            )),
            array('key' => 'field_itus_stat_4_group', 'label' => 'Stat 4', 'name' => 'stat_4', 'type' => 'group', 'sub_fields' => array(
                array('key' => 'field_itus_stat_4_number', 'label' => 'Number', 'name' => 'number', 'type' => 'text', 'default_value' => 'Macro & Micro', 'wrapper' => array('width' => '30')),
                array('key' => 'field_itus_stat_4_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text', 'default_value' => 'Integrated investment expertise', 'wrapper' => array('width' => '70')),
            )),

            // ── Founder Tab ──
            array('key' => 'field_itus_founder_tab', 'label' => 'Founder Section', 'name' => '', 'type' => 'tab'),
            array('key' => 'field_itus_founder_badge', 'label' => 'Badge Text', 'name' => 'founder_badge', 'type' => 'text', 'default_value' => 'Founder Speaks'),
            array('key' => 'field_itus_founder_title', 'label' => 'Title', 'name' => 'founder_title', 'type' => 'text', 'default_value' => "In Naveen's Words"),
            array('key' => 'field_itus_founder_quote', 'label' => 'Quote', 'name' => 'founder_quote', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'The thinking behind the firm — directly from the fund manager.'),
            array('key' => 'field_itus_founder_profile_text', 'label' => 'Profile Button Text', 'name' => 'founder_profile_text', 'type' => 'text', 'default_value' => "Naveen's Profile"),
            array('key' => 'field_itus_founder_profile_link', 'label' => 'Profile Button Link', 'name' => 'founder_profile_link', 'type' => 'url', 'default_value' => '#'),
            array('key' => 'field_itus_founder_name', 'label' => 'Founder Name (image alt)', 'name' => 'founder_name', 'type' => 'text', 'default_value' => 'Naveen Chandramohan, Co-founder and Fund Manager'),
            array('key' => 'field_itus_founder_video_image', 'label' => 'Video Background Image', 'name' => 'founder_video_image', 'type' => 'image', 'return_format' => 'url', 'preview_size' => 'large', 'instructions' => 'Upload the background image for the video card'),

            // ── Chart Tab ──
            array('key' => 'field_itus_chart_tab', 'label' => 'Chart Section', 'name' => '', 'type' => 'tab'),
            array('key' => 'field_itus_chart_badge', 'label' => 'Badge Text', 'name' => 'chart_badge', 'type' => 'text', 'default_value' => 'Co-founder and Fund Manager'),
            array('key' => 'field_itus_chart_title', 'label' => 'Title', 'name' => 'chart_title', 'type' => 'text', 'default_value' => '₹1 Invested at Inception'),
            array('key' => 'field_itus_chart_description', 'label' => 'Description', 'name' => 'chart_description', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Performance since February 2017. Down years included — because honesty is a trust signal.'),
            array('key' => 'field_itus_chart_company', 'label' => 'Fund / Company Name', 'name' => 'chart_company_name', 'type' => 'text', 'default_value' => 'ITUS Fund (after fees)'),
            array('key' => 'field_itus_chart_index', 'label' => 'Index / Benchmark Name', 'name' => 'chart_index_name', 'type' => 'text', 'default_value' => 'Nifty 50 (benchmark)'),
            array('key' => 'field_itus_chart_note', 'label' => 'Disclaimer Note', 'name' => 'chart_note', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'As at 31 March 2026. Past performance is not indicative of future returns. Full disclosures in Compliance section.'),

            // ── Insights Tab ──
            array('key' => 'field_itus_insights_tab', 'label' => 'Insights Section', 'name' => '', 'type' => 'tab'),
            array('key' => 'field_itus_insights_badge', 'label' => 'Badge Text', 'name' => 'insights_badge', 'type' => 'text', 'default_value' => 'Insights'),
            array('key' => 'field_itus_insights_heading', 'label' => 'Heading', 'name' => 'insights_heading', 'type' => 'text', 'default_value' => 'How We Think Through Markets'),
            array('key' => 'field_itus_insights_description', 'label' => 'Description', 'name' => 'insights_description', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'Research is the product experience. A window into our reasoning — the same thinking that drives portfolio decisions.'),
            array('key' => 'field_itus_insights_view_text', 'label' => 'View All Button Text', 'name' => 'insights_view_text', 'type' => 'text', 'default_value' => 'View all Insights'),
            array('key' => 'field_itus_insights_view_link', 'label' => 'View All Button Link', 'name' => 'insights_view_link', 'type' => 'url', 'default_value' => '#'),

            // Insight cards (5)
            array('key' => 'field_itus_insight_1_group', 'label' => 'Card 1 (Featured)', 'name' => 'insight_1', 'type' => 'group', 'sub_fields' => array(
                array('key' => 'field_itus_insight_1_featured', 'label' => 'Featured (full width)', 'name' => 'featured', 'type' => 'true_false', 'ui' => true, 'default_value' => true, 'wrapper' => array('width' => '20')),
                array('key' => 'field_itus_insight_1_date', 'label' => 'Date', 'name' => 'date', 'type' => 'text', 'default_value' => 'March 2025', 'wrapper' => array('width' => '30')),
                array('key' => 'field_itus_insight_1_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text', 'default_value' => 'Letters from Naveen'),
                array('key' => 'field_itus_insight_1_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Why most small-cap outperformance is accidental — and what genuine alpha looks like'),
                array('key' => 'field_itus_insight_1_link', 'label' => 'Link', 'name' => 'link', 'type' => 'url', 'default_value' => '#'),
            )),
            array('key' => 'field_itus_insight_2_group', 'label' => 'Card 2', 'name' => 'insight_2', 'type' => 'group', 'sub_fields' => array(
                array('key' => 'field_itus_insight_2_featured', 'label' => 'Featured (full width)', 'name' => 'featured', 'type' => 'true_false', 'ui' => true, 'default_value' => false, 'wrapper' => array('width' => '20')),
                array('key' => 'field_itus_insight_2_date', 'label' => 'Date', 'name' => 'date', 'type' => 'text', 'default_value' => 'March 2025', 'wrapper' => array('width' => '30')),
                array('key' => 'field_itus_insight_2_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text', 'default_value' => 'Letters from Naveen'),
                array('key' => 'field_itus_insight_2_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Why most small-cap outperformance is accidental — and what genuine alpha looks like'),
                array('key' => 'field_itus_insight_2_link', 'label' => 'Link', 'name' => 'link', 'type' => 'url', 'default_value' => '#'),
            )),
            array('key' => 'field_itus_insight_3_group', 'label' => 'Card 3', 'name' => 'insight_3', 'type' => 'group', 'sub_fields' => array(
                array('key' => 'field_itus_insight_3_featured', 'label' => 'Featured (full width)', 'name' => 'featured', 'type' => 'true_false', 'ui' => true, 'default_value' => false, 'wrapper' => array('width' => '20')),
                array('key' => 'field_itus_insight_3_date', 'label' => 'Date', 'name' => 'date', 'type' => 'text', 'default_value' => 'February 2025', 'wrapper' => array('width' => '30')),
                array('key' => 'field_itus_insight_3_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text', 'default_value' => 'Content Bytes'),
                array('key' => 'field_itus_insight_3_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'A 50% drawdown requires a 100% recovery. The asymmetry most investors never account for.'),
                array('key' => 'field_itus_insight_3_link', 'label' => 'Link', 'name' => 'link', 'type' => 'url', 'default_value' => '#'),
            )),
            array('key' => 'field_itus_insight_4_group', 'label' => 'Card 4', 'name' => 'insight_4', 'type' => 'group', 'sub_fields' => array(
                array('key' => 'field_itus_insight_4_featured', 'label' => 'Featured (full width)', 'name' => 'featured', 'type' => 'true_false', 'ui' => true, 'default_value' => false, 'wrapper' => array('width' => '20')),
                array('key' => 'field_itus_insight_4_date', 'label' => 'Date', 'name' => 'date', 'type' => 'text', 'default_value' => 'March 2025', 'wrapper' => array('width' => '30')),
                array('key' => 'field_itus_insight_4_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text', 'default_value' => 'Letters from Naveen'),
                array('key' => 'field_itus_insight_4_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Why most small-cap outperformance is accidental — and what genuine alpha looks like'),
                array('key' => 'field_itus_insight_4_link', 'label' => 'Link', 'name' => 'link', 'type' => 'url', 'default_value' => '#'),
            )),
            array('key' => 'field_itus_insight_5_group', 'label' => 'Card 5', 'name' => 'insight_5', 'type' => 'group', 'sub_fields' => array(
                array('key' => 'field_itus_insight_5_featured', 'label' => 'Featured (full width)', 'name' => 'featured', 'type' => 'true_false', 'ui' => true, 'default_value' => false, 'wrapper' => array('width' => '20')),
                array('key' => 'field_itus_insight_5_date', 'label' => 'Date', 'name' => 'date', 'type' => 'text', 'default_value' => 'March 2025', 'wrapper' => array('width' => '30')),
                array('key' => 'field_itus_insight_5_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text', 'default_value' => 'Content Bytes'),
                array('key' => 'field_itus_insight_5_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'A 50% drawdown requires a 100% recovery. The asymmetry most investors never account for.'),
                array('key' => 'field_itus_insight_5_link', 'label' => 'Link', 'name' => 'link', 'type' => 'url', 'default_value' => '#'),
            )),
        ),
        'location' => array(array(array(
            'param'    => 'page_template',
            'operator' => '==',
            'value'    => 'front-page.php',
        ))),
        'menu_order' => 0,
        'position'   => 'normal',
        'style'      => 'seamless',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active'  => true,
    ));
}
