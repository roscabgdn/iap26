<?php
    /**
     * The main template file
     *
     * This is the most generic template file in a WordPress theme
     * and one of the two required files for a theme (the other being style.css).
     * It is used to display a page when nothing more specific matches a query.
     * E.g., it puts together the home page when no home.php file exists.
     *
     * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
     *
     * @package IAP
     */ 
?>
<?php get_header() ?>
<section class="archive-header">
    <div class="iap-container">
        <?php the_archive_title( '<div class="archive-title"><h1>', '</h1></div>' ); ?>
        <?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
    </div>
</section>
<main class="site-main" role="main">
    <div class="iap-container">
        <?php  if ( have_posts() ) : ?>
            <div class="iap-articles iap-articles--archive">
                <?php while ( have_posts() ) : the_post(); /* Start the Loop */  ?>
                
                    <div class="iap-article">
                        <div class="iap-article__image">
                            <a href="<?php the_permalink(); ?>">
                                <?php 
                                if (has_post_thumbnail()) { 
                                    the_post_thumbnail( 'blog-article-archive' ); 
                                } else {
                                    echo '<img src="https://placecats.com/490/318" alt="placeholder image">';
                                }
                                ?>
                                
                            </a>
                        </div>
                        <div class="iap-article__content">
                            <div class="iap-article__cat">
                                <?php the_category( $separator = ', ' ); ?>
                            </div>
                            <div class="iap-article__title h2">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </div>
                            <div class="iap-article__excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
            </div>

            <div class="iap-pagination">
                <?php wp_pagenavi(); ?>
            </div>
        <?php  else :
            echo 'nu avem continut sa afisam';
        endif;
        ?>
    </div>
</main>

<?php get_footer();?>