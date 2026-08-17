<?php
/**
 * Full-screen featured image header content template
 *
 * @package    Front_Core
 * @subpackage Templates
 * @category   Headers
 * @since      1.0.0
 */

namespace FrontCore;

// Alias namespaces.
use FrontCore\{
	Tags      as Tags,
	Customize as Customize
};

// Get the navigation location setting from the Customizer.
$nav_location = Customize\nav_location( get_theme_mod( 'tmgf_nav_location' ) );

// Get the author section display setting from the Customizer.
$header_image = Customize\header_image( get_theme_mod( 'tmgf_header_image' ) );

$options = get_post_meta( get_the_ID(), 'tmgf_post_options', true );
$enable  = $options ? in_array( 'enable_header', $options, true ) : false;
$disable = $options ? in_array( 'disable_header', $options, true ) : false;

// Header background image URL.
$bg_url = '';
if ( has_post_thumbnail( get_the_ID() ) ) {
	$bg_url = get_the_post_thumbnail_url( get_the_ID(), 'full-video' );
} elseif ( has_header_image( get_current_blog_id() ) ) {
	$bg_url = get_header_image();
}

// Page title.
$page_title = get_the_title( get_the_ID() );
$acf_title  = get_field( 'tmgf_cover_image_title' );
if ( $acf_title && !ctype_space( $acf_title ) ) {
	$page_title = $acf_title;
}

// ACF page description.
$acf_excerpt = get_field( 'tmgf_cover_image_description' );

// Get the manual excerpt from the metabox.
$manual_excerpt = '';
if ( post_type_supports( get_post_type( get_the_ID() ), 'excerpt' ) ) {
	if ( ! ctype_space( $manual_excerpt ) ) {
		$manual_excerpt = get_post( get_the_ID() )->post_excerpt;
	}
}

// Auto excerpt from content as a fallback.
$auto_excerpt = '';
$get_content  = get_the_content( null, false, get_the_ID() );
if ( ! ctype_space( $get_content ) ) {
	$auto_excerpt = wp_strip_all_tags( wp_trim_words( get_the_content(), 30, '…' ) );
}

// Page description.
$page_desc = '';
if ( $acf_excerpt || $manual_excerpt || $auto_excerpt ) {
	$page_desc = sprintf(
		'<p>%s</p>',
		( $acf_excerpt ? $acf_excerpt : ( $manual_excerpt ? $manual_excerpt : $auto_excerpt ) )
	);
}

?>
<header id="masthead" class="site-header" role="banner" itemscope="itemscope" itemtype="http://schema.org/Organization">

	<div class="site-branding-wrap<?php do_action( 'FrontCore\site_branding_wrap_class' ); ?>">
		<div class="site-branding">

			<?php echo Tags\site_logo(); ?>

			<div class="site-title-description">

				<p class="site-title"><a href="<?php echo esc_attr( esc_url( get_bloginfo( 'url' ) ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>

				<?php

				$site_description = get_bloginfo( 'description', 'display' );
				if ( $site_description || is_customize_preview() ) :
					?>
					<p class="site-description"><?php echo $site_description; ?></p>
				<?php endif; ?>

			</div>
		</div>
		<?php if ( 'aside' == $nav_location ) {
				Tags\nav_aside_branding();
		} ?>
	</div>
</header>
<?php if ( 'never' != $header_image ) :

if (
	'always' == $header_image ||
	( 'enable_per'  == $header_image && true  == $enable ) ||
	( 'disable_per' == $header_image && false == $disable )
) :
?>
<div class="site-header-image" role="presentation">
	<figure>
	<?php
		if ( ! empty( $bg_url ) ) {
			echo sprintf(
				'<img src="%1s" alt="" width="2048" height="878" role="presentation" />',
				esc_attr( $bg_url )
			);
		} ?>
		<figcaption>
			<h1><?php echo $page_title; ?></h1>
			<?php echo $page_desc; ?>
		</figcaption>
	</figure>
</div>
<?php endif; endif; ?>
