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

// ── ACF: Homepage fields ──────────────────────────────
if (function_exists('acf_add_local_field_group')) {

acf_add_local_field_group(array(
    'key'    => 'group_itus_homepage',
    'title'  => 'Homepage Sections',
    'fields' => array(), // populated below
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

$prefix = 'homepage_';

// ── Hero Section ─────────────────────────────────────
acf_add_local_field(array(
    'key'    => 'field_itus_hero_tab',
    'label'  => 'Hero Section',
    'name'   => '',
    'type'   => 'tab',
    'parent' => 'group_itus_homepage',
));
acf_add_local_field(array(
    'key'   => 'field_itus_hero_heading',
    'label' => 'Heading',
    'name'  => 'hero_heading',
    'type'  => 'textarea',
    'parent' => 'group_itus_homepage',
    'rows'  => 3,
    'new_lines' => '',
    'default_value' => 'An All-Weather Investment Approach Managing Cycles with a Growth Orientation.',
));
acf_add_local_field(array(
    'key'   => 'field_itus_hero_paragraph',
    'label' => 'Paragraph',
    'name'  => 'hero_paragraph',
    'type'  => 'textarea',
    'parent' => 'group_itus_homepage',
    'rows'  => 3,
    'default_value' => 'We view alpha as a function of superior portfolio construction and managing downside. Our capital sits alongside yours.',
));
acf_add_local_field(array(
    'key'   => 'field_itus_hero_cta_text',
    'label' => 'Button Text',
    'name'  => 'hero_cta_text',
    'type'  => 'text',
    'parent' => 'group_itus_homepage',
    'default_value' => 'Story Behind Itus',
));
acf_add_local_field(array(
    'key'   => 'field_itus_hero_cta_link',
    'label' => 'Button Link',
    'name'  => 'hero_cta_link',
    'type'  => 'url',
    'parent' => 'group_itus_homepage',
    'default_value' => '#',
));

// ── Stats Section ────────────────────────────────────
acf_add_local_field(array(
    'key'    => 'field_itus_stats_tab',
    'label'  => 'Stats Section',
    'name'   => '',
    'type'   => 'tab',
    'parent' => 'group_itus_homepage',
));
$stat_defaults = array(
    1 => array('number' => '₹1,500 Cr', 'label' => 'Assets under management'),
    2 => array('number' => '10 Yrs',    'label' => 'Navigating full market cycles'),
    3 => array('number' => '100%',      'label' => 'Privately owned, founder-led'),
    4 => array('number' => 'Macro & Micro', 'label' => 'Integrated investment expertise'),
);
foreach (range(1, 4) as $i) {
    acf_add_local_field(array(
        'key'   => "field_itus_stat_{$i}_group",
        'label' => "Stat {$i}",
        'name'  => "stat_{$i}",
        'type'  => 'group',
        'parent' => 'group_itus_homepage',
        'sub_fields' => array(
            array(
                'key'   => "field_itus_stat_{$i}_number",
                'label' => 'Number',
                'name'  => 'number',
                'type'  => 'text',
                'default_value' => $stat_defaults[$i]['number'],
                'wrapper' => array('width' => '30'),
            ),
            array(
                'key'   => "field_itus_stat_{$i}_label",
                'label' => 'Label',
                'name'  => 'label',
                'type'  => 'text',
                'default_value' => $stat_defaults[$i]['label'],
                'wrapper' => array('width' => '70'),
            ),
        ),
    ));
}

// ── Founder Section ──────────────────────────────────
acf_add_local_field(array(
    'key'    => 'field_itus_founder_tab',
    'label'  => 'Founder Section',
    'name'   => '',
    'type'   => 'tab',
    'parent' => 'group_itus_homepage',
));
acf_add_local_field(array(
    'key'   => 'field_itus_founder_badge',
    'label' => 'Badge Text',
    'name'  => 'founder_badge',
    'type'  => 'text',
    'parent' => 'group_itus_homepage',
    'default_value' => 'Founder Speaks',
));
acf_add_local_field(array(
    'key'   => 'field_itus_founder_title',
    'label' => 'Title',
    'name'  => 'founder_title',
    'type'  => 'text',
    'parent' => 'group_itus_homepage',
    'default_value' => 'In Naveen\'s Words',
));
acf_add_local_field(array(
    'key'   => 'field_itus_founder_quote',
    'label' => 'Quote',
    'name'  => 'founder_quote',
    'type'  => 'textarea',
    'parent' => 'group_itus_homepage',
    'rows'  => 3,
    'default_value' => 'The thinking behind the firm — directly from the fund manager.',
));
acf_add_local_field(array(
    'key'   => 'field_itus_founder_profile_text',
    'label' => 'Profile Button Text',
    'name'  => 'founder_profile_text',
    'type'  => 'text',
    'parent' => 'group_itus_homepage',
    'default_value' => 'Naveen\'s Profile',
));
acf_add_local_field(array(
    'key'   => 'field_itus_founder_profile_link',
    'label' => 'Profile Button Link',
    'name'  => 'founder_profile_link',
    'type'  => 'url',
    'parent' => 'group_itus_homepage',
    'default_value' => '#',
));
acf_add_local_field(array(
    'key'   => 'field_itus_founder_name',
    'label' => 'Founder Name (image alt)',
    'name'  => 'founder_name',
    'type'  => 'text',
    'parent' => 'group_itus_homepage',
    'default_value' => 'Naveen Chandramohan, Co-founder and Fund Manager',
));
acf_add_local_field(array(
    'key'   => 'field_itus_founder_video_image',
    'label' => 'Video Background Image',
    'name'  => 'founder_video_image',
    'type'  => 'image',
    'parent' => 'group_itus_homepage',
    'return_format' => 'url',
    'preview_size'  => 'large',
    'instructions'  => 'Upload the background image for the video card',
));

// ── Chart Section ────────────────────────────────────
acf_add_local_field(array(
    'key'    => 'field_itus_chart_tab',
    'label'  => 'Chart Section',
    'name'   => '',
    'type'   => 'tab',
    'parent' => 'group_itus_homepage',
));
acf_add_local_field(array(
    'key'   => 'field_itus_chart_badge',
    'label' => 'Badge Text',
    'name'  => 'chart_badge',
    'type'  => 'text',
    'parent' => 'group_itus_homepage',
    'default_value' => 'Co-founder and Fund Manager',
));
acf_add_local_field(array(
    'key'   => 'field_itus_chart_title',
    'label' => 'Title',
    'name'  => 'chart_title',
    'type'  => 'text',
    'parent' => 'group_itus_homepage',
    'default_value' => '₹1 Invested at Inception',
));
acf_add_local_field(array(
    'key'   => 'field_itus_chart_description',
    'label' => 'Description',
    'name'  => 'chart_description',
    'type'  => 'textarea',
    'parent' => 'group_itus_homepage',
    'rows'  => 2,
    'default_value' => 'Performance since February 2017. Down years included — because honesty is a trust signal.',
));
acf_add_local_field(array(
    'key'   => 'field_itus_chart_company',
    'label' => 'Fund / Company Name',
    'name'  => 'chart_company_name',
    'type'  => 'text',
    'parent' => 'group_itus_homepage',
    'default_value' => 'ITUS Fund (after fees)',
));
acf_add_local_field(array(
    'key'   => 'field_itus_chart_index',
    'label' => 'Index / Benchmark Name',
    'name'  => 'chart_index_name',
    'type'  => 'text',
    'parent' => 'group_itus_homepage',
    'default_value' => 'Nifty 50 (benchmark)',
));
acf_add_local_field(array(
    'key'   => 'field_itus_chart_note',
    'label' => 'Disclaimer Note',
    'name'  => 'chart_note',
    'type'  => 'textarea',
    'parent' => 'group_itus_homepage',
    'rows'  => 2,
    'default_value' => 'As at 31 March 2026. Past performance is not indicative of future returns. Full disclosures in Compliance section.',
));

// ── Insights Section ─────────────────────────────────
acf_add_local_field(array(
    'key'    => 'field_itus_insights_tab',
    'label'  => 'Insights Section',
    'name'   => '',
    'type'   => 'tab',
    'parent' => 'group_itus_homepage',
));
acf_add_local_field(array(
    'key'   => 'field_itus_insights_badge',
    'label' => 'Badge Text',
    'name'  => 'insights_badge',
    'type'  => 'text',
    'parent' => 'group_itus_homepage',
    'default_value' => 'Insights',
));
acf_add_local_field(array(
    'key'   => 'field_itus_insights_heading',
    'label' => 'Heading',
    'name'  => 'insights_heading',
    'type'  => 'text',
    'parent' => 'group_itus_homepage',
    'default_value' => 'How We Think Through Markets',
));
acf_add_local_field(array(
    'key'   => 'field_itus_insights_description',
    'label' => 'Description',
    'name'  => 'insights_description',
    'type'  => 'textarea',
    'parent' => 'group_itus_homepage',
    'rows'  => 3,
    'default_value' => 'Research is the product experience. A window into our reasoning — the same thinking that drives portfolio decisions.',
));
acf_add_local_field(array(
    'key'   => 'field_itus_insights_view_text',
    'label' => 'View All Button Text',
    'name'  => 'insights_view_text',
    'type'  => 'text',
    'parent' => 'group_itus_homepage',
    'default_value' => 'View all Insights',
));
acf_add_local_field(array(
    'key'   => 'field_itus_insights_view_link',
    'label' => 'View All Button Link',
    'name'  => 'insights_view_link',
    'type'  => 'url',
    'parent' => 'group_itus_homepage',
    'default_value' => '#',
));
// Insight cards (5)
$insight_defaults = array(
    1 => array('date' => 'March 2025', 'title' => 'Letters from Naveen', 'desc' => 'Why most small-cap outperformance is accidental — and what genuine alpha looks like', 'featured' => true),
    2 => array('date' => 'March 2025', 'title' => 'Letters from Naveen', 'desc' => 'Why most small-cap outperformance is accidental — and what genuine alpha looks like', 'featured' => false),
    3 => array('date' => 'February 2025', 'title' => 'Content Bytes', 'desc' => 'A 50% drawdown requires a 100% recovery. The asymmetry most investors never account for.', 'featured' => false),
    4 => array('date' => 'March 2025', 'title' => 'Letters from Naveen', 'desc' => 'Why most small-cap outperformance is accidental — and what genuine alpha looks like', 'featured' => false),
    5 => array('date' => 'March 2025', 'title' => 'Content Bytes', 'desc' => 'A 50% drawdown requires a 100% recovery. The asymmetry most investors never account for.', 'featured' => false),
);
foreach (range(1, 5) as $i) {
    acf_add_local_field(array(
        'key'   => "field_itus_insight_{$i}_group",
        'label' => "Card {$i}" . ($insight_defaults[$i]['featured'] ? ' (Featured)' : ''),
        'name'  => "insight_{$i}",
        'type'  => 'group',
        'parent' => 'group_itus_homepage',
        'sub_fields' => array(
            array(
                'key'   => "field_itus_insight_{$i}_featured",
                'label' => 'Featured (full width)',
                'name'  => 'featured',
                'type'  => 'true_false',
                'ui'    => true,
                'default_value' => $insight_defaults[$i]['featured'],
                'wrapper' => array('width' => '20'),
            ),
            array(
                'key'   => "field_itus_insight_{$i}_date",
                'label' => 'Date',
                'name'  => 'date',
                'type'  => 'text',
                'default_value' => $insight_defaults[$i]['date'],
                'wrapper' => array('width' => '30'),
            ),
            array(
                'key'   => "field_itus_insight_{$i}_title",
                'label' => 'Title',
                'name'  => 'title',
                'type'  => 'text',
                'default_value' => $insight_defaults[$i]['title'],
            ),
            array(
                'key'   => "field_itus_insight_{$i}_desc",
                'label' => 'Description',
                'name'  => 'description',
                'type'  => 'textarea',
                'rows'  => 2,
                'default_value' => $insight_defaults[$i]['desc'],
            ),
            array(
                'key'   => "field_itus_insight_{$i}_link",
                'label' => 'Link',
                'name'  => 'link',
                'type'  => 'url',
                'default_value' => '#',
            ),
        ),
    ));
}

} // acf_add_local_field_group
