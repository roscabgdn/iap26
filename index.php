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

<main class="site-main" role="main">
    <div class="iap-container">
        <div class="iap-title">
            All posts
        </div>

        <?php  if ( have_posts() ) : ?>
            <div class="iap-articles">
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

            </div>
        <?php  else : echo 'nu avem continut sa afisam'; endif; ?>

        <div class="iap-pagination">
            <?php wp_pagenavi(); ?>
            
        </div>

        <div class="iap-categories-wrapper">
            <div class="iap-category-title h2">
                All categories
            </div>
            <div class="iap-categories">
                <?php 
                    $categories = get_categories(array(
                        'hide_empty' => true,
                    ));

                    if ($categories) {
                        echo '<ul class="iap-category-list">';
                        
                            foreach ($categories as $category) {
                                $cat_link = get_category_link($category->term_id);
                                $cat_desc = category_description($category->term_id);
                                
                                echo '<li class="cat-item">';
                                    echo '<a href="' . esc_url($cat_link) . '">';

                                    // Imagine
                                    z_taxonomy_image($category->term_id);
                                    
                                    // Titlu
                                    echo '<h3 class="category-title">' . esc_html($category->name) . '</h3>';
                                    // Descriere
                                    if ($cat_desc) {
                                        echo '<div class="category-description">' . wp_kses_post($cat_desc) . '</div>';
                                    }
                                    
                                    echo '</a>';
                                echo '</li>';
                            }
                        
                        echo '</ul>';
                    }
                ?>
            </div>
        </div>
    </div>
</main>

<?php get_footer();?>