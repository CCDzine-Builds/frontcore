<?php
/**
 * Theme options page template
 *
 * @package    Front_Core
 * @subpackage Templates
 * @category   Admin
 * @since      1.0.0
 */

namespace FrontCore\Admin\Options;

// Restrict direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Page title.
$title = sprintf(
	'<h1 class="wp-heading-inline">%1s</h1>',
	__( 'Website Display Options', 'frontcore' )
);

// Page description.
$description = sprintf(
	'<p class="description">%1s</p>',
	__( 'Custom settings for public-facing content.', 'frontcore' )
);

?>
<div class="wrap frontcore-options-page">
	<?php echo $title; ?>
	<?php echo $description; ?>
	<hr />

	<div>
		<table class="form-table" role="presentation">
			<?php
			// settings_fields( 'options-admin' );
			// do_settings_fields( 'options-admin', 'scp-settings-section-admin-forms' );
			?>
		</table>
	</div>
</div>
