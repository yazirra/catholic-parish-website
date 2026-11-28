<?php
/**
 * One-click sample content: pages, menus, sample bulletins + PDFs.
 *
 * Trigger: Appearance → St. Parish Setup, or visit
 * wp-admin/?st_parish_setup=1&_wpnonce=… (admin only).
 *
 * @package St_Parish
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin menu for sample content installer.
 */
function st_parish_setup_admin_menu(): void {
	add_theme_page(
		__( 'St. Parish Setup', 'st-parish' ),
		__( 'St. Parish Setup', 'st-parish' ),
		'manage_options',
		'st-parish-setup',
		'st_parish_setup_admin_page'
	);
}
add_action( 'admin_menu', 'st_parish_setup_admin_menu' );

/**
 * Render setup admin page.
 */
function st_parish_setup_admin_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$done = false;
	if ( isset( $_POST['st_parish_install_sample'] ) ) {
		check_admin_referer( 'st_parish_install_sample' );
		$done = st_parish_install_sample_content();
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'St. Parish Setup', 'st-parish' ); ?></h1>
		<?php if ( $done ) : ?>
			<div class="notice notice-success is-dismissible"><p>
				<?php esc_html_e( 'Sample pages, menus, and bulletin PDFs were created. Visit the site front end to review.', 'st-parish' ); ?>
			</p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Creates Home, About, Mass Times, Sacraments, Ministries, Events, Gallery, Contact, Donate pages; assigns Primary + Footer menus; imports two sample bulletin PDFs; sets the static front page.', 'st-parish' ); ?></p>
		<p><?php esc_html_e( 'Safe to re-run: existing pages with matching slugs are skipped; menus are reassigned.', 'st-parish' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'st_parish_install_sample' ); ?>
			<?php submit_button( __( 'Install sample content', 'st-parish' ), 'primary', 'st_parish_install_sample' ); ?>
		</form>
		<hr />
		<h2><?php esc_html_e( 'Next steps', 'st-parish' ); ?></h2>
		<ol>
			<li><?php esc_html_e( 'Appearance → Customize → Parish Settings — swap name, motto, contact, Mass times.', 'st-parish' ); ?></li>
			<li><?php esc_html_e( 'Appearance → Customize → Site Identity — upload your logo (or keep the gold-cross placeholder).', 'st-parish' ); ?></li>
			<li><?php esc_html_e( 'Bulletins → Add Bulletin — upload a PDF in Media Library and attach it.', 'st-parish' ); ?></li>
		</ol>
	</div>
	<?php
}

/**
 * Create sample pages, menus, and bulletins.
 *
 * @return bool True when finished.
 */
function st_parish_install_sample_content(): bool {
	$page_ids = array();

	$pages = array(
		'about'      => array(
			'title'    => __( 'About', 'st-parish' ),
			'template' => 'page-templates/about.php',
		),
		'mass-times' => array(
			'title'    => __( 'Mass Times', 'st-parish' ),
			'template' => 'page-templates/mass-times.php',
		),
		'sacraments' => array(
			'title'    => __( 'Sacraments', 'st-parish' ),
			'template' => 'page-templates/sacraments.php',
		),
		'ministries' => array(
			'title'    => __( 'Ministries', 'st-parish' ),
			'template' => 'page-templates/ministries.php',
		),
		'events'     => array(
			'title'    => __( 'Events', 'st-parish' ),
			'template' => 'page-templates/events.php',
		),
		'gallery'    => array(
			'title'    => __( 'Gallery', 'st-parish' ),
			'template' => 'page-templates/gallery.php',
		),
		'contact'    => array(
			'title'    => __( 'Contact', 'st-parish' ),
			'template' => 'page-templates/contact.php',
		),
		'donate'     => array(
			'title'    => __( 'Give', 'st-parish' ),
			'template' => 'page-templates/donate.php',
		),
	);

	foreach ( $pages as $slug => $data ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$page_ids[ $slug ] = (int) $existing->ID;
			update_post_meta( $existing->ID, '_wp_page_template', $data['template'] );
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_title'   => $data['title'],
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			$page_ids[ $slug ] = (int) $id;
			update_post_meta( (int) $id, '_wp_page_template', $data['template'] );
		}
	}

	// Front page (uses front-page.php automatically).
	$home = get_page_by_path( 'home' );
	if ( ! $home ) {
		$home_id = wp_insert_post(
			array(
				'post_title'  => __( 'Home', 'st-parish' ),
				'post_name'   => 'home',
				'post_status' => 'publish',
				'post_type'   => 'page',
			),
			true
		);
	} else {
		$home_id = (int) $home->ID;
	}

	if ( ! is_wp_error( $home_id ) && $home_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $home_id );
	}

	st_parish_create_menus( $page_ids, is_wp_error( $home_id ) ? 0 : (int) $home_id );
	st_parish_seed_bulletins();

	flush_rewrite_rules();
	update_option( 'st_parish_sample_installed', time() );

	return true;
}

/**
 * Build Primary + Footer menus.
 *
 * @param array<string, int> $page_ids Slug => page ID.
 * @param int                $home_id  Home page ID.
 */
function st_parish_create_menus( array $page_ids, int $home_id ): void {
	$menu_name = 'Parish Primary';
	$menu      = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
	} else {
		$menu_id = (int) $menu->term_id;
		$items   = wp_get_nav_menu_items( $menu_id );
		if ( $items ) {
			foreach ( $items as $item ) {
				wp_delete_post( (int) $item->ID, true );
			}
		}
	}

	if ( is_wp_error( $menu_id ) ) {
		return;
	}

	$order = 1;
	if ( $home_id ) {
		wp_update_nav_menu_item(
			(int) $menu_id,
			0,
			array(
				'menu-item-title'     => __( 'Home', 'st-parish' ),
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $home_id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-position'  => $order++,
			)
		);
	}

	$slug_order = array( 'about', 'mass-times', 'sacraments', 'ministries', 'events', 'bulletins', 'gallery', 'contact', 'donate' );
	$labels     = array(
		'about'      => __( 'About', 'st-parish' ),
		'mass-times' => __( 'Mass Times', 'st-parish' ),
		'sacraments' => __( 'Sacraments', 'st-parish' ),
		'ministries' => __( 'Ministries', 'st-parish' ),
		'events'     => __( 'Events', 'st-parish' ),
		'bulletins'  => __( 'Bulletins', 'st-parish' ),
		'gallery'    => __( 'Gallery', 'st-parish' ),
		'contact'    => __( 'Contact', 'st-parish' ),
		'donate'     => __( 'Give', 'st-parish' ),
	);

	foreach ( $slug_order as $slug ) {
		if ( 'bulletins' === $slug ) {
			wp_update_nav_menu_item(
				(int) $menu_id,
				0,
				array(
					'menu-item-title'    => $labels[ $slug ],
					'menu-item-url'      => get_post_type_archive_link( 'st_bulletin' ) ?: home_url( '/bulletins/' ),
					'menu-item-type'     => 'custom',
					'menu-item-status'   => 'publish',
					'menu-item-position' => $order++,
				)
			);
			continue;
		}
		if ( empty( $page_ids[ $slug ] ) ) {
			continue;
		}
		wp_update_nav_menu_item(
			(int) $menu_id,
			0,
			array(
				'menu-item-title'     => $labels[ $slug ],
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page_ids[ $slug ],
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-position'  => $order++,
			)
		);
	}

	$locations           = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = (int) $menu_id;
	$locations['footer']  = (int) $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Import sample PDFs into Media Library and create bulletin posts.
 */
function st_parish_seed_bulletins(): void {
	$samples = array(
		array(
			'file'    => 'bulletin-2025-11-23.pdf',
			'title'   => 'Christ the King Sunday',
			'date'    => '2025-11-23 10:00:00',
			'summary' => 'Weekly parish bulletin — placeholder sample PDF.',
		),
		array(
			'file'    => 'bulletin-2025-11-16.pdf',
			'title'   => '33rd Sunday in Ordinary Time',
			'date'    => '2025-11-16 10:00:00',
			'summary' => 'Weekly parish bulletin — placeholder sample PDF.',
		),
	);

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	foreach ( $samples as $sample ) {
		$existing_q = new WP_Query(
			array(
				'post_type'      => 'st_bulletin',
				'title'          => $sample['title'],
				'posts_per_page' => 1,
				'post_status'    => 'any',
				'fields'         => 'ids',
			)
		);
		if ( $existing_q->have_posts() ) {
			continue;
		}

		$source = ST_PARISH_DIR . '/assets/bulletins/' . $sample['file'];
		if ( ! file_exists( $source ) ) {
			continue;
		}

		$tmp = wp_tempnam( $sample['file'] );
		if ( ! $tmp || ! copy( $source, $tmp ) ) {
			continue;
		}

		$file_array = array(
			'name'     => $sample['file'],
			'tmp_name' => $tmp,
		);

		$attachment_id = media_handle_sideload( $file_array, 0, $sample['title'] );
		if ( is_wp_error( $attachment_id ) ) {
			@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_title'   => $sample['title'],
				'post_content' => $sample['summary'],
				'post_excerpt' => $sample['summary'],
				'post_status'  => 'publish',
				'post_type'    => 'st_bulletin',
				'post_date'    => $sample['date'],
			),
			true
		);

		if ( ! is_wp_error( $post_id ) ) {
			update_post_meta( (int) $post_id, '_st_bulletin_pdf_id', (int) $attachment_id );
		}
	}
}
