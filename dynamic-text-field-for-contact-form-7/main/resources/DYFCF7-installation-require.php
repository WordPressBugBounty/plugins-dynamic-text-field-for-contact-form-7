<?php 

if ( ! defined( 'ABSPATH' ) ) exit;

/* load plugin */
add_action( 'admin_init', 'DYFCF7_load_plugin', 11 );
function DYFCF7_load_plugin() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	if ( ! defined( 'WPCF7_VERSION' ) || version_compare( WPCF7_VERSION, '6.0', '<' ) ) {
		include_once ABSPATH . 'wp-admin/includes/plugin.php';
		deactivate_plugins( DYFCF7_BASE_NAME );
		add_action( 'admin_notices', 'DYFCF7_install_error' );
	}
}

/* install error */
function DYFCF7_install_error() {
	$link = '<a href="' . esc_url( add_query_arg( array( 'tab' => 'search', 's' => 'contact form 7' ), admin_url( 'plugin-install.php' ) ) ) . '">Contact Form 7</a>';
	?>
	<div class="notice notice-error">
		<p>
			<?php
			echo wp_kses(
				sprintf(
					/* translators: %s: link to the Contact Form 7 plugin search. */
					__( 'Dynamic text field for Contact Form 7 has been deactivated because it requires %s version 6.0 or later to be installed and activated.', 'dynamic-text-field-for-contact-form-7' ),
					$link
				),
				array( 'a' => array( 'href' => array() ) )
			);
			?>
		</p>
	</div>
	<?php
}
