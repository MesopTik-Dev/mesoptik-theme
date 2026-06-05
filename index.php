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
 * @package Mesoptik_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();
?>

<main id="primary" class="site-main">

	<?php
	if ( have_posts() ) :

		if ( is_home() && ! is_front_page() ) :
			?>
			<header>
				<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
			</header>
			<?php
		endif;

		/* Start the Loop */
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="post-thumbnail">
						<a href="<?php the_permalink(); ?>">
							<?php the_post_thumbnail( 'large' ); ?>
						</a>
					</div>
				<?php endif; ?>

				<header class="entry-header">
					<?php
					the_title( sprintf( '<h2 class="post-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' );
					?>

					<div class="post-meta">
						<span class="posted-on">
							<?php echo esc_html( get_the_date() ); ?>
						</span>
						<span class="byline">
							by <?php echo esc_html( get_the_author() ); ?>
						</span>
					</div><!-- .post-meta -->
				</header><!-- .entry-header -->

				<div class="post-excerpt">
					<?php
					the_excerpt();
					?>
				</div><!-- .post-excerpt -->

				<footer class="entry-footer">
					<a href="<?php the_permalink(); ?>" class="read-more"><?php esc_html_e( 'Read More', 'mesoptik-core' ); ?></a>
				</footer><!-- .entry-footer -->
			</article><!-- #post-<?php the_ID(); ?> -->
			<?php
		endwhile;

		// Post navigation/pagination.
		the_posts_pagination(
			array(
				'mid_size'  => 2,
				'prev_text' => esc_html__( '&laquo; Previous', 'mesoptik-core' ),
				'next_text' => esc_html__( 'Next &raquo;', 'mesoptik-core' ),
				'class'     => 'pagination',
			)
		);

	else :
		?>
		<section class="no-posts">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'mesoptik-core' ); ?></h1>
			</header>
			<div class="page-content">
				<p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'mesoptik-core' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		</section>
		<?php
	endif;
	?>

</main><!-- #primary -->

<?php
get_footer();
