<?php
/**
** A base module for the following types of tags:
** 	[dynamic-text-field]  # dynamic-text-field
**/

if ( ! defined( 'ABSPATH' ) ) exit;

/* register both form tags */
add_action( 'wpcf7_init', 'DYFCF7_add_form_tag_shortcodefield', 10, 0 );
function DYFCF7_add_form_tag_shortcodefield() {
	wpcf7_add_form_tag(
		array( 'shortcodefield', 'shortcodefield*', 'shortcodehidden', 'shortcodehidden*' ),
		'DYFCF7_shortcodefield_form_tag_handler',
		array( 'name-attr' => true )
	);
}


/* tag Handler */
function DYFCF7_shortcodefield_form_tag_handler( $tag ) {
	if ( empty( $tag->name ) ) {
		return '';
	}
	
	$validation_error = wpcf7_get_validation_error( $tag->name );
	$class = wpcf7_form_controls_class( $tag->type );
	$class .= ' wpcf7-validates-as-shortcodefield';
	$atts = array();
	$atts['class'] = $tag->get_class_option( $class );
	$atts['id'] = $tag->get_id_option();

	// Only the admin-authored tag value is ever executed as a shortcode.
	$raw    = trim( (string) reset( $tag->values ) );
	$output = ( '' !== $raw ) ? do_shortcode( '[' . $raw . ']' ) : '';

	if ( '' !== $raw && '[' . $raw . ']' !== $output ) {
		$value = $output;
	} else {
		// Not a registered shortcode: plain text fallback, may use default: options but is never executed.
		$value = $tag->get_default_option( $raw );
	}

	// Re-render after a failed submission: only the visible (user-editable) field may
	// show what the visitor typed, and that value is plain text, never passed to
	// do_shortcode(). Hidden fields always use the form author's configured value.
	if ( 'shortcodehidden' !== $tag->basetype ) {
		$hangover = wpcf7_get_hangover( $tag->name );
		if ( null !== $hangover && is_scalar( $hangover ) ) {
			$value = (string) $hangover;
		}
	}

	$atts['type'] = ( 'shortcodehidden' === $tag->basetype ) ? 'hidden' : 'text';

	$atts['value'] = $value;
	$atts['name']  = $tag->name;

	if ( 'hidden' !== $atts['type'] ) {
		if ( $tag->is_required() ) {
			$atts['aria-required'] = 'true';
		}

		if ( $validation_error ) {
			$atts['aria-invalid'] = 'true';
			if ( function_exists( 'wpcf7_get_validation_error_reference' ) ) {
				$atts['aria-describedby'] = wpcf7_get_validation_error_reference( $tag->name );
			}
		} else {
			$atts['aria-invalid'] = 'false';
		}
	}

	$atts = wpcf7_format_atts( $atts );

	$html = sprintf(
		'<span class="wpcf7-form-control-wrap %1$s" data-name="%2$s"><input %3$s />%4$s</span>',
		esc_attr( sanitize_html_class( $tag->name ) ),
		esc_attr( $tag->name ),
		$atts,
		$validation_error
	);

	return $html;
}

/* shortcode - get post info */
function DYFCF7_get_post_title( $atts ) {
	$args = shortcode_atts( array( 'key' => 'post_title' ), $atts );
	$post = get_post();

	if ( ! ( $post instanceof WP_Post ) || post_password_required( $post ) ) {
		return '';
	}

	$allowed = apply_filters(
		'dyfcf7_post_allowed_keys',
		array( 'ID', 'post_title', 'post_name', 'post_type', 'post_status', 'post_date', 'post_modified', 'post_author', 'post_parent', 'menu_order', 'guid' )
	);
	$key = (string) $args['key'];

	if ( ! in_array( $key, $allowed, true ) ) {
		return '';
	}

	$val = $post->$key;

	return is_scalar( $val ) ? esc_html( (string) $val ) : '';
}
add_shortcode('DYFCF7_get_post_title', 'DYFCF7_get_post_title');

/* shortcode - get current user data */
function DYFCF7_get_current_user( $atts ) {
	$args = shortcode_atts( array( 'key' => 'user_login' ), $atts );

	if ( ! is_user_logged_in() ) {
		return '';
	}

	$allowed = apply_filters(
		'dyfcf7_user_allowed_keys',
		array( 'ID', 'user_login', 'user_email', 'user_nicename', 'display_name', 'user_url', 'user_registered', 'first_name', 'last_name', 'nickname', 'description' )
	);
	$key = (string) $args['key'];

	if ( ! in_array( $key, $allowed, true ) ) {
		return '';
	}

	$val = wp_get_current_user()->$key;

	return is_scalar( $val ) ? esc_html( (string) $val ) : '';
}
add_shortcode('DYFCF7_get_current_user', 'DYFCF7_get_current_user');

/* shortcode - get custom field values */
function DYFCF7_get_custom_field($atts)
{
	$args = shortcode_atts(
		array(
			'key'     => '',
			'post_id' => 0,
		),
		$atts
	);

	$key       = sanitize_text_field( (string) $args['key'] );
	$current   = get_post();
	$target_id = absint( $args['post_id'] );

	if ( ! $target_id && $current instanceof WP_Post ) {
		$target_id = $current->ID;
	}

	if ( '' === $key || ! $target_id ) {
		return '';
	}

	$target = get_post( $target_id );
	if ( ! ( $target instanceof WP_Post ) ) {
		return '';
	}

	// Hidden (underscore) meta is only readable for the post being viewed.
	$is_current = ( $current instanceof WP_Post && (int) $current->ID === (int) $target->ID );
	if ( is_protected_meta( $key, 'post' ) && ! $is_current ) {
		return '';
	}

	if ( post_password_required( $target ) ) {
		return '';
	}

	if ( 'publish' !== $target->post_status && ! current_user_can( 'read_post', $target->ID ) ) {
		return '';
	}

	if ( ! apply_filters( 'dyfcf7_custom_field_allowed', true, $key, $target->ID ) ) {
		return '';
	}

	$val = get_post_meta( $target->ID, $key, true );

	return is_scalar( $val ) ? esc_html( (string) $val ) : '';
}
add_shortcode('DYFCF7_get_custom_field', 'DYFCF7_get_custom_field');

/* shortcode - get page Url */
function DYFCF7_page_url( $atts = array() ) {
	if ( is_singular() ) {
		$permalink = get_permalink( get_queried_object_id() );
		if ( $permalink ) {
			return esc_url_raw( $permalink );
		}
	}

	global $wp;
	$request = ( isset( $wp ) && is_object( $wp ) ) ? $wp->request : '';

	return esc_url_raw( home_url( add_query_arg( array(), $request ) ) );
}
add_shortcode('DYFCF7_page_url', 'DYFCF7_page_url');

/* shortcode - get woocommerece product data */
function DYFCF7_get_product( $atts ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return '';
	}

	$args    = shortcode_atts( array( 'key' => 'name' ), $atts );
	$product = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;

	if ( ! ( $product instanceof WC_Product ) ) {
		$post    = get_post();
		$product = ( $post instanceof WP_Post && 'product' === $post->post_type ) ? wc_get_product( $post->ID ) : null;
	}

	if ( ! ( $product instanceof WC_Product ) ) {
		return '';
	}

	$allowed = apply_filters(
		'dyfcf7_product_allowed_keys',
		array( 'id', 'name', 'slug', 'status', 'sku', 'price', 'regular_price', 'sale_price', 'description', 'short_description', 'stock_quantity', 'stock_status', 'weight', 'length', 'width', 'height', 'date_created', 'date_modified', 'total_sales', 'average_rating', 'review_count' )
	);
	$key = (string) $args['key'];

	if ( ! in_array( $key, $allowed, true ) ) {
		return '';
	}

	$data = $product->get_data();
	$val  = isset( $data[ $key ] ) ? $data[ $key ] : '';

	if ( $val instanceof WC_DateTime ) {
		$val = (string) $val;
	}

	return is_scalar( $val ) ? esc_html( (string) $val ) : '';
}
add_shortcode('DYFCF7_get_product', 'DYFCF7_get_product');

/* shortcode - show bolg-info data */
function DYFCF7_get_bloginfo($atts){
	$args = shortcode_atts( 
	    array(
	        'show' => 'name',
	    ), 
	    $atts
	);
	$val = get_bloginfo( sanitize_key( $args['show'] ) );

	return is_scalar( $val ) ? esc_html( (string) $val ) : '';
}
add_shortcode('DYFCF7_get_bloginfo', 'DYFCF7_get_bloginfo');

/* Tag generator for Shortcodefield field*/ 
function DYFCF7_tag_generator_shortcodefield($contact_form, $args = ''){
	$args = wp_parse_args( $args, array( 'id' => '', 'content' => '' ) );
	$type = sanitize_text_field( $args['id'] );
	?>
	<header class="description-box">
	    <h3><?php echo esc_html( 'shortcodefield' === $type ? __( 'Shortcode field tag generator', 'dynamic-text-field-for-contact-form-7' ) : __( 'Shortcode hidden field tag generator', 'dynamic-text-field-for-contact-form-7' ) ); ?></h3>
	</header> 
	<div class="control-box">
		<?php if($type == "shortcodefield"){ ?>
			<fieldset>
    			<legend>
    				<?php esc_html_e( 'Field type', 'dynamic-text-field-for-contact-form-7' ); ?>
    			</legend>
    			<input type="hidden" data-tag-part="basetype" value="shortcodefield" >
    			<label>
				<input type="checkbox" data-tag-part="type-suffix" value="*"><?php esc_html_e( 'This is a required field.', 'dynamic-text-field-for-contact-form-7' ); ?></label>
    		</fieldset>
		<?php } else{
			?>
			<input type="hidden" data-tag-part="basetype" value="shortcodehidden" >
			<?php
		}?>
		<fieldset>
			<legend><?php esc_html_e( 'Name', 'dynamic-text-field-for-contact-form-7' ); ?></legend>
			<input type="text" data-tag-part="name" pattern="[A-Za-z][A-Za-z0-9_\-]*">
		</fieldset>
		<fieldset>
				<legend><?php esc_html_e( 'Id', 'dynamic-text-field-for-contact-form-7' ); ?></legend>
				<input type="text" data-tag-part="option" data-tag-option="id:" value="">
			</fieldset>
			<fieldset>
				<legend><?php esc_html_e( 'Class', 'dynamic-text-field-for-contact-form-7' ); ?></legend>
				<input type="text" data-tag-part="option" data-tag-option="class:" value="" pattern="[A-Za-z0-9_\-\s]*" >
			</fieldset>
		<fieldset>
			<legend><?php esc_html_e( 'Dynamic Text Field', 'dynamic-text-field-for-contact-form-7' ); ?></legend>

			<textarea rows="3" data-tag-part="value"></textarea><br>

			<?php
			$allowed_html = array(
				'code'   => array(),
				'strong' => array(),
				'br'     => array(),
			);

			echo wp_kses(
				__(
					'Enter any shortcode here.',
					'dynamic-text-field-for-contact-form-7'
				),
				$allowed_html
			);
			?><br>

			<?php
			echo wp_kses(
				__(
					'Do not include the square brackets (<code>[ ]</code>).',
					'dynamic-text-field-for-contact-form-7'
				),
				$allowed_html
			);
			?><br>

			<?php
			echo wp_kses(
				__(
					"For example, instead of <code>[shortcode attribute='value']</code>, enter <code>shortcode attribute='value'</code>.",
					'dynamic-text-field-for-contact-form-7'
				),
				$allowed_html
			);
			?><br>

			<?php
			echo wp_kses(
				__(
					'Do not wrap attribute values in double quotes.',
					'dynamic-text-field-for-contact-form-7'
				),
				$allowed_html
			);
			?><br>

			<?php
			echo wp_kses(
				__(
					"Example: <code>DYFCF7_get_post_title key='post_name'</code>",
					'dynamic-text-field-for-contact-form-7'
				),
				$allowed_html
			);
			?><br>

			<?php
			echo wp_kses(
				__(
					"Example: <code>DYFCF7_get_bloginfo show='url'</code>",
					'dynamic-text-field-for-contact-form-7'
				),
				$allowed_html
			);
			?><br><br>

			<?php
			echo wp_kses(
				__(
					'<strong>Example custom shortcode:</strong><br>
					<code>
					function cityname_demo_shortcode( $atts ) {<br>
					&nbsp;&nbsp;&nbsp;&nbsp;$message = "My city name is " . $atts["city"];<br>
					&nbsp;&nbsp;&nbsp;&nbsp;return $message;<br>
					}<br>
					add_shortcode( "cityname", "cityname_demo_shortcode" );
					</code>',
					'dynamic-text-field-for-contact-form-7'
				),
				$allowed_html
			);
			?><br><br>

			<?php
			echo wp_kses(
				__(
					'<strong>Usage example:</strong><br>
					<code>cityname city=surat</code><br>
					Returns:<br>
					<code>My city name is surat</code>',
					'dynamic-text-field-for-contact-form-7'
				),
				$allowed_html
			);
			?>
		</fieldset>
	</div>

	<div class="insert-box">
		<div class="flex-container">
			<input type="text" class="code" readonly="readonly" onfocus="this.select();" data-tag-part="tag">
			<div class="submitbox">
				<input type="button" class="button button-primary insert-tag" value="<?php echo esc_attr__( 'Insert Tag', 'dynamic-text-field-for-contact-form-7' ); ?>" />
			</div>
    	</div>
		<p class="mail-tag-tip">
			<label for="<?php echo esc_attr( $args['content'] . '-mailtag' ); ?>">
				<?php
				echo sprintf(
					/* translators: %s: Mail tag placeholder wrapped in HTML. */
					esc_html__(
						'To use the value input through this field in a mail field, you need to insert the corresponding mail-tag (%s) into the field on the Mail tab.',
						'dynamic-text-field-for-contact-form-7'
					),
					'<strong><span class="mail-tag"></span></strong>'
				);
				?>
			</label>
		</p>
	</div>
	<?php
}


/* Tag generator shortcodefield*/
add_action( 'wpcf7_admin_init', 'DYFCF7_add_tag_generator_shortcodefield', 18, 0 );
function DYFCF7_add_tag_generator_shortcodefield() {
	$tag_generator = WPCF7_TagGenerator::get_instance();
	$tag_generator->add( 'shortcodefield', __( 'shortcodefield', 'dynamic-text-field-for-contact-form-7' ),
		'DYFCF7_tag_generator_shortcodefield' ,array('version'=>2));
}


/* Tag generator shortcodehidden*/
add_action( 'wpcf7_admin_init', 'DYFCF7_add_tag_generator_shortcodehidden', 18, 0 );
function DYFCF7_add_tag_generator_shortcodehidden() {
	$tag_generator = WPCF7_TagGenerator::get_instance();
	$tag_generator->add( 'shortcodehidden', __( 'shortcodehidden', 'dynamic-text-field-for-contact-form-7' ),
		'DYFCF7_tag_generator_shortcodefield' ,array('version'=>2) );
}


/* validation of text field of shortcode*/
add_filter( 'wpcf7_validate_shortcodefield*', 'DYFCF7_shortcodefield_validation_filter', 10, 2 );
function DYFCF7_shortcodefield_validation_filter( $result, $tag ) {
	$name  = $tag->name;
	$value = '';

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- CF7 verifies the submission itself.
	if ( isset( $_POST[ $name ] ) && is_scalar( $_POST[ $name ] ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$value = trim( sanitize_text_field( wp_unslash( (string) $_POST[ $name ] ) ) );
	}

	if ( 'shortcodefield' == $tag->basetype ) {
		if ( $tag->is_required() && '' == $value ) {
			$result->invalidate( $tag, wpcf7_get_message( 'invalid_required' ) );
		}
	}
	return $result;
}
