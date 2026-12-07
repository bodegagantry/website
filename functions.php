<?php
/**
 * Ken Baughman child theme setup.
 */

add_action( 'wp_enqueue_scripts', 'kenbaughman_child_fonts' );

function kenbaughman_child_fonts() {
	wp_enqueue_style(
		'kenbaughman-child-google-fonts',
		'https://fonts.googleapis.com/css2?family=Merriweather:wght@400&family=National+Park:wght@200..350&display=swap',
		array(),
		null
	);
}
