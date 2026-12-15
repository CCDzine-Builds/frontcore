<?php
/**
 * SVG icons functions
 *
 * @package    Front_Core
 * @subpackage Includes
 * @category   Graphics
 * @since      1.0.0
 */

namespace FrontCore\Icons;

// Restrict direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get icon
 *
 * @since  1.0.0
 * @param  string $file Name of the SVG file.
 * @return mixed Returns the SVG markup or false.
 */
function get_icon( $filename = '' ) {

	$exists = file_exists( sprintf(
		FCT_PATH . 'assets/svg/%s.svg',
		$filename
	) );

	if ( ! empty( $filename ) && $exists ) {
		return file_get_contents( FCT_PATH . "assets/svg/{$filename}.svg" );
	}
	return false;
}

/**
 * Print any icon
 *
 * @since  1.0.0
 * @param  string $file Name of the SVG file.
 * @param  boolean $wrap Whether to wrap the SVG in a span.
 * @param  string $class The class(es) for the wrapper.
 * @return string
 */
function icon( $filename = '', $wrap = false, $class = 'theme-icon' ) {

	$svg  = get_icon( $filename );
	$icon = '';

	if ( ! $svg ) {
		echo $icon;
	}

	if ( true == $wrap ) {
		$icon = sprintf(
			'<span class="%s">%s</span>',
			$class,
			$svg
		);
	} else {
		$icon = $svg;
	}
	echo $icon;
}
