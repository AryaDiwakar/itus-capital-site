<?php
/**
 * Template Name: Front Page
 */
get_header();
?>

<section class="hero" aria-labelledby="hero-heading">
    <div class="container">
        <h1 id="hero-heading"><?php echo esc_html(itus_get_field('hero_heading', "An All-Weather Investment Approach Managing Cycles with a Growth Orientation.")); ?></h1>
        <p><?php echo esc_html(itus_get_field('hero_paragraph', "We view alpha as a function of superior portfolio construction and managing downside. Our capital sits alongside yours.")); ?></p>
        <a href="<?php echo esc_url(itus_get_field('hero_cta_link', '#')); ?>" class="btn-arrow btn-hero">
            <span><?php echo esc_html(itus_get_field('hero_cta_text', 'Story Behind Itus')); ?></span>
            <span class="arrow-circle">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"/>
                    <polyline points="12 5 19 12 12 19"/>
                </svg>
            </span>
        </a>
    </div>
</section>

<section class="stats-section" aria-label="Key statistics">
    <div class="stats-grid">
        <?php
        $stat_defaults = array(
            1 => array('number' => '₹1,500 Cr', 'label' => 'Assets under management'),
            2 => array('number' => '10 Yrs',    'label' => 'Navigating full market cycles'),
            3 => array('number' => '100%',      'label' => 'Privately owned, founder-led'),
            4 => array('number' => 'Macro & Micro', 'label' => 'Integrated investment expertise'),
        );
        foreach (range(1, 4) as $i) {
            $s = itus_get_field("stat_{$i}", array());
            $num = is_array($s) && !empty($s['number']) ? $s['number'] : $stat_defaults[$i]['number'];
            $lbl = is_array($s) && !empty($s['label']) ? $s['label'] : $stat_defaults[$i]['label'];
            ?>
            <div class="stat-column">
                <span class="stat-number"><?php echo $num; ?></span>
                <span class="stat-label"><?php echo esc_html($lbl); ?></span>
            </div>
        <?php } ?>
    </div>
</section>

<section class="section-3" aria-label="Founder speaks and performance">
    <div class="section-3-inner">

        <div class="founder-section">
            <div class="pill-badge">
                <span class="badge-icon">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="#8B6414">
                        <rect x="4" y="4" width="16" height="16" rx="2" />
                    </svg>
                </span>
                <?php echo esc_html(itus_get_field('founder_badge', 'Founder Speaks')); ?>
            </div>

            <div class="founder-header">
                <div class="founder-header-left">
                    <h2 class="founder-title"><?php echo esc_html(itus_get_field('founder_title', "In Naveen's Words")); ?></h2>
                    <div class="founder-quote-row">
                        <span class="quote-icon" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="#173158">
                                <path d="M10 11H6.5C6.5 8.5 8 7 10 7V4C6.5 4 3 7 3 11V17H10V11Z"/>
                                <path d="M21 11H17.5C17.5 8.5 19 7 21 7V4C17.5 4 14 7 14 11V17H21V11Z"/>
                            </svg>
                        </span>
                        <p class="quote-text"><?php echo esc_html(itus_get_field('founder_quote', "The thinking behind the firm — directly from the fund manager.")); ?></p>
                    </div>
                </div>
                <a href="<?php echo esc_url(itus_get_field('founder_profile_link', '#')); ?>" class="btn-profile">
                    <span><?php echo esc_html(itus_get_field('founder_profile_text', "Naveen's Profile")); ?></span>
                    <span class="arrow-circle">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </span>
                </a>
            </div>

            <?php
            $video_img = itus_get_field('founder_video_image', '');
            $founder_name = itus_get_field('founder_name', 'Naveen Chandramohan, Co-founder and Fund Manager');
            $bg_style = $video_img ? ' style="background-image:url(' . esc_url($video_img) . ')"' : '';
            ?>
            <div class="video-card" role="img" aria-label="<?php echo esc_attr($founder_name); ?>"<?php echo $bg_style; ?>>
                <div class="video-overlay">
                    <button class="play-button" type="button" aria-label="Play video">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="white">
                            <polygon points="8,5 19,12 8,19" />
                        </svg>
                    </button>
                    <p class="play-label">Play Video</p>
                </div>
            </div>
        </div>

        <div class="perf-section">
            <div class="pill-badge">
                <span class="badge-icon">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="#8B6414">
                        <rect x="4" y="4" width="16" height="16" rx="2" />
                    </svg>
                </span>
                <?php echo esc_html(itus_get_field('chart_badge', 'Co-founder and Fund Manager')); ?>
            </div>

            <div class="perf-header">
                <div class="perf-header-left">
                    <h2 class="perf-title"><?php echo esc_html(itus_get_field('chart_title', '₹1 Invested at Inception')); ?></h2>
                    <p class="perf-desc"><?php echo esc_html(itus_get_field('chart_description', "Performance since February 2017. Down years included — because honesty is a trust signal.")); ?></p>
                </div>
                <div class="perf-legend">
                    <div class="legend-item">
                        <span class="legend-swatch" style="background:#173158;"></span>
                        <?php echo esc_html(itus_get_field('chart_company_name', 'ITUS Fund (after fees)')); ?>
                    </div>
                    <div class="legend-item">
                        <span class="legend-swatch" style="background:#8B6414;"></span>
                        <?php echo esc_html(itus_get_field('chart_index_name', 'Nifty 50 (benchmark)')); ?>
                    </div>
                </div>
            </div>

            <div class="chart-container" role="img" aria-label="Line chart showing ITUS Fund vs Nifty 50 performance since 2017">
                <svg viewBox="0 0 1100 420" preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg">
                    <line x1="60" y1="370" x2="1060" y2="370" stroke="#E5E5E5" stroke-width="1"/>
                    <line x1="60" y1="321.43" x2="1060" y2="321.43" stroke="#E5E5E5" stroke-width="1"/>
                    <line x1="60" y1="272.86" x2="1060" y2="272.86" stroke="#E5E5E5" stroke-width="1"/>
                    <line x1="60" y1="224.29" x2="1060" y2="224.29" stroke="#E5E5E5" stroke-width="1"/>
                    <line x1="60" y1="175.71" x2="1060" y2="175.71" stroke="#E5E5E5" stroke-width="1"/>
                    <line x1="60" y1="127.14" x2="1060" y2="127.14" stroke="#E5E5E5" stroke-width="1"/>
                    <line x1="60" y1="78.57" x2="1060" y2="78.57" stroke="#E5E5E5" stroke-width="1"/>
                    <line x1="60" y1="30" x2="1060" y2="30" stroke="#E5E5E5" stroke-width="1"/>

                    <text x="50" y="374" text-anchor="end" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">0</text>
                    <text x="50" y="325.43" text-anchor="end" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">1</text>
                    <text x="50" y="276.86" text-anchor="end" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">2</text>
                    <text x="50" y="228.29" text-anchor="end" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">3</text>
                    <text x="50" y="179.71" text-anchor="end" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">4</text>
                    <text x="50" y="131.14" text-anchor="end" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">5</text>
                    <text x="50" y="82.57" text-anchor="end" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">6</text>
                    <text x="50" y="34" text-anchor="end" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">7</text>

                    <text x="60" y="400" text-anchor="middle" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">2017</text>
                    <text x="171.11" y="400" text-anchor="middle" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">2018</text>
                    <text x="282.22" y="400" text-anchor="middle" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">2019</text>
                    <text x="393.33" y="400" text-anchor="middle" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">2020</text>
                    <text x="504.44" y="400" text-anchor="middle" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">2021</text>
                    <text x="615.56" y="400" text-anchor="middle" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">2022</text>
                    <text x="726.67" y="400" text-anchor="middle" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">2023</text>
                    <text x="837.78" y="400" text-anchor="middle" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">2024</text>
                    <text x="948.89" y="400" text-anchor="middle" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">2025</text>
                    <text x="1060" y="400" text-anchor="middle" font-size="14" fill="#5B5B5B" font-family="DM Sans, Inter, sans-serif">2026</text>

                    <polygon points="60,370 171.11,360.29 282.22,331.14 393.33,306.86 504.44,297.14 615.56,248.57 726.67,200.00 837.78,166.00 948.89,98.00 1060,54.29 1060,370" fill="#173158" opacity="0.08"/>
                    <polygon points="60,370 171.11,360.29 282.22,345.71 393.33,336.00 504.44,321.43 615.56,272.86 726.67,243.72 837.78,238.86 948.89,190.29 1060,141.71 1060,370" fill="#8B6414" opacity="0.08"/>
                    <polyline points="60,370 171.11,360.29 282.22,331.14 393.33,306.86 504.44,297.14 615.56,248.57 726.67,200.00 837.78,166.00 948.89,98.00 1060,54.29" fill="none" stroke="#173158" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"/>
                    <polyline points="60,370 171.11,360.29 282.22,345.71 393.33,336.00 504.44,321.43 615.56,272.86 726.67,243.72 837.78,238.86 948.89,190.29 1060,141.71" fill="none" stroke="#8B6414" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"/>

                    <?php
                    $itus_points = [[60,370],[171.11,360.29],[282.22,331.14],[393.33,306.86],[504.44,297.14],[615.56,248.57],[726.67,200.00],[837.78,166.00],[948.89,98.00],[1060,54.29]];
                    $nifty_points = [[60,370],[171.11,360.29],[282.22,345.71],[393.33,336.00],[504.44,321.43],[615.56,272.86],[726.67,243.72],[837.78,238.86],[948.89,190.29],[1060,141.71]];
                    foreach ($itus_points as $p) echo '<circle cx="'.$p[0].'" cy="'.$p[1].'" r="5" fill="#173158"/>';
                    foreach ($nifty_points as $p) echo '<circle cx="'.$p[0].'" cy="'.$p[1].'" r="5" fill="#8B6414"/>';
                    ?>
                </svg>
            </div>

            <p class="chart-note"><?php echo esc_html(itus_get_field('chart_note', "As at 31 March 2026. Past performance is not indicative of future returns. Full disclosures in Compliance section.")); ?></p>
        </div>

    </div>
</section>

<section class="insights-section" aria-labelledby="insights-heading">
    <div class="insights-inner">
        <div class="insights-header">
            <div class="insights-header-left">
                <div class="pill-badge">
                    <span class="badge-icon">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="#8B6414">
                            <rect x="4" y="4" width="16" height="16" rx="2" />
                        </svg>
                    </span>
                    <?php echo esc_html(itus_get_field('insights_badge', 'Insights')); ?>
                </div>
                <h2 id="insights-heading" class="insights-title"><?php echo esc_html(itus_get_field('insights_heading', "How We Think Through Markets")); ?></h2>
                <p class="insights-desc"><?php echo esc_html(itus_get_field('insights_description', "Research is the product experience. A window into our reasoning — the same thinking that drives portfolio decisions.")); ?></p>
            </div>
            <a href="<?php echo esc_url(itus_get_field('insights_view_link', '#')); ?>" class="btn-insights">
                <span><?php echo esc_html(itus_get_field('insights_view_text', 'View all Insights')); ?></span>
                <span class="arrow-circle">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </span>
            </a>
        </div>

        <div class="insights-card-grid">
            <?php
            $insight_defaults = array(
                1 => array('featured' => true,  'date' => 'March 2025', 'title' => 'Letters from Naveen', 'desc' => 'Why most small-cap outperformance is accidental — and what genuine alpha looks like'),
                2 => array('featured' => false, 'date' => 'March 2025', 'title' => 'Letters from Naveen', 'desc' => 'Why most small-cap outperformance is accidental — and what genuine alpha looks like'),
                3 => array('featured' => false, 'date' => 'February 2025', 'title' => 'Content Bytes', 'desc' => 'A 50% drawdown requires a 100% recovery. The asymmetry most investors never account for.'),
                4 => array('featured' => false, 'date' => 'March 2025', 'title' => 'Letters from Naveen', 'desc' => 'Why most small-cap outperformance is accidental — and what genuine alpha looks like'),
                5 => array('featured' => false, 'date' => 'March 2025', 'title' => 'Content Bytes', 'desc' => 'A 50% drawdown requires a 100% recovery. The asymmetry most investors never account for.'),
            );
            foreach (range(1, 5) as $i) {
                $card = itus_get_field("insight_{$i}", array());
                $featured = is_array($card) && isset($card['featured']) ? $card['featured'] : $insight_defaults[$i]['featured'];
                $date_txt = is_array($card) && !empty($card['date']) ? $card['date'] : $insight_defaults[$i]['date'];
                $title_txt = is_array($card) && !empty($card['title']) ? $card['title'] : $insight_defaults[$i]['title'];
                $desc_txt = is_array($card) && !empty($card['description']) ? $card['description'] : $insight_defaults[$i]['desc'];
                $link_url = is_array($card) && !empty($card['link']) ? $card['link'] : '#';
                ?>
                <div class="insight-card<?php echo $featured ? ' featured' : ''; ?>">
                    <span class="insight-date"><?php echo esc_html($date_txt); ?></span>
                    <h3 class="insight-card-title"><?php echo esc_html($title_txt); ?></h3>
                    <p class="insight-card-desc"><?php echo esc_html($desc_txt); ?></p>
                    <div class="insight-divider" role="presentation"></div>
                    <a href="<?php echo esc_url($link_url); ?>" class="insight-read-more">
                        Read More <span class="arrow" aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php
get_footer();
