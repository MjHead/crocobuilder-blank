<?php
/**
 * Site footer.
 *
 * @package crocobuilder_blank
 */
?>
</main>

<footer id="colophon" class="site-footer">
	<p>
		<?php
		printf(
			/* translators: %s: Site name. */
			esc_html__( '© %1$s %2$s', 'crocobuilder-blank' ),
			esc_html( gmdate( 'Y' ) ),
			esc_html( get_bloginfo( 'name' ) )
		);
		?>
	</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
