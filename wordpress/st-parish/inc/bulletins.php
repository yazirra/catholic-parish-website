<?php
/**
 * Parish Bulletins custom post type + PDF attachment meta.
 *
 * @package St_Parish
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Bulletins CPT.
 */
function st_parish_register_bulletins(): void {
	$labels = array(
		'name'               => __( 'Bulletins', 'st-parish' ),
		'singular_name'      => __( 'Bulletin', 'st-parish' ),
		'add_new'            => __( 'Add Bulletin', 'st-parish' ),
		'add_new_item'       => __( 'Add New Bulletin', 'st-parish' ),
		'edit_item'          => __( 'Edit Bulletin', 'st-parish' ),
		'new_item'           => __( 'New Bulletin', 'st-parish' ),
		'view_item'          => __( 'View Bulletin', 'st-parish' ),
		'search_items'       => __( 'Search Bulletins', 'st-parish' ),
		'not_found'          => __( 'No bulletins found', 'st-parish' ),
		'not_found_in_trash' => __( 'No bulletins found in Trash', 'st-parish' ),
		'menu_name'          => __( 'Bulletins', 'st-parish' ),
	);

	register_post_type(
		'st_bulletin',
		array(
			'labels'             => $labels,
			'public'             => true,
			'has_archive'        => true,
			'rewrite'            => array( 'slug' => 'bulletins' ),
			'menu_icon'          => 'dashicons-media-document',
			'menu_position'      => 21,
			'supports'           => array( 'title', 'editor', 'excerpt' ),
			'show_in_rest'       => true,
			'publicly_queryable' => true,
		)
	);
}
add_action( 'init', 'st_parish_register_bulletins' );

/**
 * PDF meta box.
 */
function st_parish_bulletin_meta_boxes(): void {
	add_meta_box(
		'st_parish_bulletin_pdf',
		__( 'Bulletin PDF', 'st-parish' ),
		'st_parish_bulletin_pdf_metabox',
		'st_bulletin',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'st_parish_bulletin_meta_boxes' );

/**
 * Render PDF attachment meta box.
 *
 * @param WP_Post $post Current post.
 */
function st_parish_bulletin_pdf_metabox( WP_Post $post ): void {
	wp_nonce_field( 'st_parish_bulletin_pdf', 'st_parish_bulletin_pdf_nonce' );
	$attachment_id = (int) get_post_meta( $post->ID, '_st_bulletin_pdf_id', true );
	$url           = $attachment_id ? wp_get_attachment_url( $attachment_id ) : '';
	?>
	<p>
		<label for="st_bulletin_pdf_id"><strong><?php esc_html_e( 'Media Library attachment ID', 'st-parish' ); ?></strong></label>
	</p>
	<p>
		<input type="number" class="widefat" id="st_bulletin_pdf_id" name="st_bulletin_pdf_id" value="<?php echo esc_attr( (string) $attachment_id ); ?>" min="0" />
	</p>
	<p class="description">
		<?php esc_html_e( 'Upload the PDF via Media → Add New, then paste its attachment ID here. Or use the media button below.', 'st-parish' ); ?>
	</p>
	<p>
		<button type="button" class="button" id="st-parish-select-pdf"><?php esc_html_e( 'Select PDF', 'st-parish' ); ?></button>
		<button type="button" class="button" id="st-parish-clear-pdf"><?php esc_html_e( 'Clear', 'st-parish' ); ?></button>
	</p>
	<p id="st-parish-pdf-preview">
		<?php if ( $url ) : ?>
			<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View current PDF', 'st-parish' ); ?></a>
		<?php endif; ?>
	</p>
	<script>
	(function($){
		var frame;
		$('#st-parish-select-pdf').on('click', function(e){
			e.preventDefault();
			if (frame) { frame.open(); return; }
			frame = wp.media({
				title: '<?php echo esc_js( __( 'Select bulletin PDF', 'st-parish' ) ); ?>',
				button: { text: '<?php echo esc_js( __( 'Use this PDF', 'st-parish' ) ); ?>' },
				library: { type: 'application/pdf' },
				multiple: false
			});
			frame.on('select', function(){
				var file = frame.state().get('selection').first().toJSON();
				$('#st_bulletin_pdf_id').val(file.id);
				$('#st-parish-pdf-preview').html('<a href="'+file.url+'" target="_blank" rel="noopener noreferrer"><?php echo esc_js( __( 'View current PDF', 'st-parish' ) ); ?></a>');
			});
			frame.open();
		});
		$('#st-parish-clear-pdf').on('click', function(e){
			e.preventDefault();
			$('#st_bulletin_pdf_id').val('');
			$('#st-parish-pdf-preview').empty();
		});
	})(jQuery);
	</script>
	<?php
}

/**
 * Enqueue media scripts on bulletin edit screen.
 *
 * @param string $hook Current admin page.
 */
function st_parish_bulletin_admin_scripts( string $hook ): void {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'st_bulletin' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_media();
}
add_action( 'admin_enqueue_scripts', 'st_parish_bulletin_admin_scripts' );

/**
 * Save PDF attachment ID.
 *
 * @param int $post_id Post ID.
 */
function st_parish_save_bulletin_pdf( int $post_id ): void {
	if ( ! isset( $_POST['st_parish_bulletin_pdf_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['st_parish_bulletin_pdf_nonce'] ) ), 'st_parish_bulletin_pdf' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['st_bulletin_pdf_id'] ) ) {
		$id = absint( $_POST['st_bulletin_pdf_id'] );
		if ( $id ) {
			update_post_meta( $post_id, '_st_bulletin_pdf_id', $id );
		} else {
			delete_post_meta( $post_id, '_st_bulletin_pdf_id' );
		}
	}
}
add_action( 'save_post_st_bulletin', 'st_parish_save_bulletin_pdf' );

/**
 * PDF download URL for a bulletin post.
 *
 * @param int $post_id Bulletin post ID.
 * @return string Empty if none.
 */
function st_parish_bulletin_pdf_url( int $post_id ): string {
	$id = (int) get_post_meta( $post_id, '_st_bulletin_pdf_id', true );
	if ( ! $id ) {
		return '';
	}
	$url = wp_get_attachment_url( $id );
	return $url ? $url : '';
}

/**
 * Flush rewrite rules once after theme switch (bulletins archive).
 */
function st_parish_flush_rewrites(): void {
	st_parish_register_bulletins();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'st_parish_flush_rewrites' );
