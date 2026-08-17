<?php
/**
 * ACF content template for pages with a
 * full-screen featured image header.
 *
 * Used if the Advanced Custom Fields plugin is active.
 *
 * @package    Front_Core
 * @subpackage Templates
 * @category   Content
 * @since      1.0.0
 */

namespace FrontCore;

// Alias namespaces.
use FrontCore\Tags as Tags;

?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> role="article">
	<div class="entry-content" itemprop="articleBody">

		<?php

		the_content();

		wp_link_pages( [
			'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'front-core' ),
			'after'  => '</div>',
		] );

		?>

	</div>
</article>
