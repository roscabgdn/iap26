<?php get_header() ?>
<?php  while ( have_posts() ) : the_post(); ?>
    <header class="single-header">
        <div class="iap-container">
            <div class="iap-author-bio">
                <div class="iap-author-avatar vcard">
                    <?php echo get_avatar( get_the_author_meta( 'ID' ), 160 ); ?>
                </div>
                <div class="iap-author-content">
                    <div class="h3 iap-author-name ">
                        <?php echo get_the_author(); ?>
                    </div>
                    <div class="iap-post-date">
                        Adaugat in <?php echo get_the_date(); ?>
                    </div>
                </div>
            </div><!-- .author-bio -->
        </div>
        <div class="iap-container">
             <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
            <div class="entry-category">
                <div class="article-single__category h4">
                    <?php the_category( $separator = ', ' ); ?>
                </div>
            </div>
        </div>
    </header>
    <div class="iap-featured-image">
        <div class="iap-container">
            <?php the_post_thumbnail( 'blog-detail-size' ); ?>
        </div>
    </div>
    <main id="site-content" class="single-main">
        <div class="iap-container">
            <div class="iap-post-content">
                <?php the_content(); ?>
            </div>
        </div>
    </main>
    <footer class="single-footer">
        <div class="iap-container">
            <div class="iap-post-tags">
                <?php // the_tags(); ?>
            </div>
        </div>
    </footer>
<?php endwhile; ?>

<?php get_footer();?>