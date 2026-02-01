<?php
/**
 * Fallback template file.
 * In a block theme, templates are in /templates as HTML.
 * This file exists for compatibility and to avoid fatal issues.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( have_posts() ) :
	echo '<main class="ce-container" style="padding:64px 0;">';
	while ( have_posts() ) :
		the_post();

		echo '<article class="ce-card" style="padding:28px; margin: 0 0 18px;">';
		echo '<h2 style="margin:0 0 10px;"><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>';
		echo '<div style="color:rgba(255,255,255,0.70);">';
		the_excerpt();
		echo '</div>';
		echo '</article>';

	endwhile;

	the_posts_pagination();

	echo '</main>';
else :
	echo '<main class="ce-container" style="padding:64px 0;">';
	echo '<div class="ce-card" style="padding:28px;">';
	echo '<h2 style="margin-top:0;">Aucun contenu</h2>';
	echo '<p style="margin-bottom:0;">Ajoute une page ou un article pour commencer.</p>';
	echo '</div>';
	echo '</main>';
endif;

get_footer();
