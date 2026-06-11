<?php
/**
 * The template for displaying comments
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package rado
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">
	<div class="container">
		<?php
		if ( have_comments() ) :
			?>
			<h2 class="comments-title">
				<?php
				$rado_comment_count = get_comments_number();
				if ( '1' === $rado_comment_count ) {
					printf(
						esc_html__( 'One thought on &ldquo;%1$s&rdquo;', 'wp-rado-theme' ),
						'<span>' . wp_kses_post( get_the_title() ) . '</span>'
					);
				} else {
					printf(
						esc_html( _nx( '%1$s thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', $rado_comment_count, 'comments title', 'wp-rado-theme' ) ),
						number_format_i18n( $rado_comment_count ),
						'<span>' . wp_kses_post( get_the_title() ) . '</span>'
					);
				}
				?>
			</h2><!-- .comments-title -->

			<?php the_comments_navigation(); ?>

			<ol class="comment-list">
				<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true ) ); ?>
			</ol><!-- .comment-list -->

			<?php
			the_comments_navigation();
			if ( ! comments_open() ) :
				?>
				<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'wp-rado-theme' ); ?></p>
				<?php
			endif;
		 endif;

		comment_form();
		?>
	</div>
</div><!-- #comments -->
