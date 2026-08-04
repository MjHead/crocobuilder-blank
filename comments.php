<?php
/**
 * Comments template.
 *
 * @package crocobuilder_blank
 */

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$crocobuilder_blank_comment_count = get_comments_number();
			printf(
				/* translators: 1: Number of comments, 2: Post title. */
				esc_html( _n( '%1$s comment on “%2$s”', '%1$s comments on “%2$s”', $crocobuilder_blank_comment_count, 'crocobuilder-blank' ) ),
				esc_html( number_format_i18n( $crocobuilder_blank_comment_count ) ),
				esc_html( get_the_title() )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'crocobuilder-blank' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
