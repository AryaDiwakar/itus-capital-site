<?php
get_header();

while (have_posts()) :
    the_post();
    ?>
    <article class="section" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <div class="container">
            <h1 class="section-title"><?php the_title(); ?></h1>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </div>
    </article>
    <?php
endwhile;

get_footer();
