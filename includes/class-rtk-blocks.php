<?php
/**
 * Dynamic Gutenberg Blocks & WordPress Block Bindings Meta Bridge for ReAtrium.
 *
 * Registers 5 zero-build server-rendered Gutenberg blocks complementing ReAtrium's
 * core modules, plus REST-exposed post/user meta for native WP Block Bindings & ACF.
 *
 * @package ReAtrium_Theme_Kit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RTK_Blocks {

	public function register( ReAtrium_Loader $loader ): void {
		$loader->add_action( 'init', $this, 'register_blocks_and_meta', 20 );
		$loader->add_filter( 'block_categories_all', $this, 'register_block_category' );
	}

	public function register_block_category( array $categories ): array {
		array_unshift(
			$categories,
			[
				'slug'  => 'reatrium',
				'title' => __( 'ReAtrium Intranet', 'reatrium-theme-kit' ),
			]
		);
		return $categories;
	}

	public function register_blocks_and_meta(): void {
		// 1. Register ReAtrium meta keys for native WP Block Bindings & ACF interoperability.
		$post_meta_map = [
			'reatrium_announce' => [ '_reatrium_pinned', '_reatrium_announce_dept' ],
			'reatrium_request'  => [ '_reatrium_request_dept', '_reatrium_request_status', '_reatrium_request_priority', '_reatrium_staff_reply' ],
		];
		foreach ( $post_meta_map as $post_type => $keys ) {
			if ( ! post_type_exists( $post_type ) ) {
				continue;
			}
			foreach ( $keys as $meta_key ) {
				register_post_meta(
					$post_type,
					$meta_key,
					[
						'type'          => 'string',
						'single'        => true,
						'show_in_rest'  => true,
						'auth_callback' => static fn() => ReAtrium_Isolation::is_intranet_user(),
					]
				);
			}
		}

		foreach ( [ 'reatrium_job_title', 'reatrium_department', 'reatrium_skills', 'reatrium_location' ] as $user_meta_key ) {
			register_meta(
				'user',
				$user_meta_key,
				[
					'type'          => 'string',
					'single'        => true,
					'show_in_rest'  => true,
					'auth_callback' => static fn() => ReAtrium_Isolation::is_intranet_user(),
				]
			);
		}

		// 2. Register zero-build editor script for dynamic blocks.
		wp_register_script(
			'rtk-blocks-editor',
			RTK_PLUGIN_URL . 'assets/js/blocks.js',
			[ 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ],
			RTK_VERSION,
			true
		);

		register_block_type(
			'reatrium/announcements-feed',
			[
				'api_version'     => 3,
				'editor_script'   => 'rtk-blocks-editor',
				'render_callback' => [ $this, 'render_announcements_block' ],
				'attributes'      => [
					'department' => [ 'type' => 'string', 'default' => '' ],
					'limit'      => [ 'type' => 'integer', 'default' => 5 ],
					'pinnedOnly' => [ 'type' => 'boolean', 'default' => false ],
				],
			]
		);

		register_block_type(
			'reatrium/handbook-list',
			[
				'api_version'     => 3,
				'editor_script'   => 'rtk-blocks-editor',
				'render_callback' => [ $this, 'render_handbook_block' ],
				'attributes'      => [
					'department' => [ 'type' => 'string', 'default' => '' ],
					'limit'      => [ 'type' => 'integer', 'default' => 8 ],
				],
			]
		);

		register_block_type(
			'reatrium/people-grid',
			[
				'api_version'     => 3,
				'editor_script'   => 'rtk-blocks-editor',
				'render_callback' => [ $this, 'render_people_block' ],
				'attributes'      => [
					'department' => [ 'type' => 'string', 'default' => '' ],
					'limit'      => [ 'type' => 'integer', 'default' => 12 ],
				],
			]
		);

		register_block_type(
			'reatrium/ask-box',
			[
				'api_version'     => 3,
				'editor_script'   => 'rtk-blocks-editor',
				'render_callback' => [ $this, 'render_ask_box_block' ],
				'attributes'      => [
					'heading'     => [ 'type' => 'string', 'default' => 'Ask ReAtrium' ],
					'placeholder' => [ 'type' => 'string', 'default' => 'Ask about policies, updates, or teammates…' ],
				],
			]
		);

		register_block_type(
			'reatrium/quick-request',
			[
				'api_version'     => 3,
				'editor_script'   => 'rtk-blocks-editor',
				'render_callback' => [ $this, 'render_quick_request_block' ],
				'attributes'      => [
					'heading'           => [ 'type' => 'string', 'default' => 'Need Help? Submit a Request' ],
					'defaultDepartment' => [ 'type' => 'string', 'default' => 'IT' ],
				],
			]
		);
	}

	private function gate_intranet_block(): string {
		if ( ! ReAtrium_Isolation::is_intranet_user() ) {
			return '<div class="reatrium-card"><p class="reatrium-muted">' . esc_html__( 'Sign in with an intranet account to view this internal component.', 'reatrium-theme-kit' ) . '</p></div>';
		}
		return '';
	}

	public function render_announcements_block( array $attrs ): string {
		if ( ( $blocked = $this->gate_intranet_block() ) !== '' ) {
			return $blocked;
		}

		$dept        = sanitize_text_field( (string) ( $attrs['department'] ?? '' ) );
		$limit       = min( 20, max( 1, (int) ( $attrs['limit'] ?? 5 ) ) );
		$pinned_only = ! empty( $attrs['pinnedOnly'] );

		$meta_query = [];
		if ( $dept !== '' ) {
			$meta_query[] = [ 'key' => '_reatrium_announce_dept', 'value' => $dept ];
		}
		if ( $pinned_only ) {
			$meta_query[] = [ 'key' => '_reatrium_pinned', 'value' => '1' ];
		}

		$posts = get_posts( [
			'post_type'               => 'reatrium_announce',
			'post_status'             => 'publish',
			'posts_per_page'          => $limit,
			'orderby'                 => 'date',
			'order'                   => 'DESC',
			'meta_query'              => $meta_query,
			'reatrium_internal_query' => true,
		] );

		ob_start();
		echo '<div class="reatrium-card">';
		echo '<h3>' . esc_html__( 'Company Announcements', 'reatrium-theme-kit' ) . '</h3>';
		if ( empty( $posts ) ) {
			echo '<p class="reatrium-muted">' . esc_html__( 'No announcements found.', 'reatrium-theme-kit' ) . '</p>';
		} else {
			foreach ( $posts as $post ) {
				$pinned = get_post_meta( $post->ID, '_reatrium_pinned', true ) === '1';
				echo '<div class="reatrium-list-item">';
				echo '<div class="reatrium-card-header"><strong>';
				if ( $pinned ) {
					echo '<span class="reatrium-badge is-ok" style="margin-right:6px;">' . esc_html__( 'Pinned', 'reatrium-theme-kit' ) . '</span>';
				}
				echo esc_html( $post->post_title ) . '</strong><span class="reatrium-muted">' . esc_html( get_the_date( '', $post ) ) . '</span></div>';
				echo '<p class="reatrium-muted" style="margin:0;">' . esc_html( wp_trim_words( wp_strip_all_tags( $post->post_content ), 28 ) ) . '</p>';
				echo '</div>';
			}
		}
		echo '</div>';
		return (string) ob_get_clean();
	}

	public function render_handbook_block( array $attrs ): string {
		if ( ( $blocked = $this->gate_intranet_block() ) !== '' ) {
			return $blocked;
		}

		$dept  = sanitize_text_field( (string) ( $attrs['department'] ?? '' ) );
		$limit = min( 30, max( 1, (int) ( $attrs['limit'] ?? 8 ) ) );

		$args = [
			'post_type'               => 'reatrium_kb',
			'post_status'             => 'publish',
			'posts_per_page'          => $limit,
			'orderby'                 => 'title',
			'order'                   => 'ASC',
			'reatrium_internal_query' => true,
		];
		if ( $dept !== '' ) {
			$args['tax_query'] = [
				[
					'taxonomy' => 'reatrium_department',
					'field'    => 'name',
					'terms'    => $dept,
				],
			];
		}

		$docs = get_posts( $args );

		ob_start();
		echo '<div class="reatrium-card">';
		echo '<h3>' . esc_html( $dept !== '' ? sprintf( __( '%s Handbook & SOPs', 'reatrium-theme-kit' ), $dept ) : __( 'Company Handbook & SOPs', 'reatrium-theme-kit' ) ) . '</h3>';
		if ( empty( $docs ) ) {
			echo '<p class="reatrium-muted">' . esc_html__( 'No handbook articles found.', 'reatrium-theme-kit' ) . '</p>';
		} else {
			foreach ( $docs as $doc ) {
				echo '<details class="reatrium-list-item"><summary style="cursor:pointer;font-weight:600;">' . esc_html( $doc->post_title ) . '</summary>';
				echo '<div style="margin-top:8px;font-size:14px;">' . wp_kses_post( wpautop( $doc->post_content ) ) . '</div></details>';
			}
		}
		echo '</div>';
		return (string) ob_get_clean();
	}

	public function render_people_block( array $attrs ): string {
		if ( ( $blocked = $this->gate_intranet_block() ) !== '' ) {
			return $blocked;
		}

		$dept  = sanitize_text_field( (string) ( $attrs['department'] ?? '' ) );
		$limit = min( 50, max( 1, (int) ( $attrs['limit'] ?? 12 ) ) );

		$users = get_users( [
			'role__in' => ReAtrium_Isolation::allowed_roles(),
			'number'   => 100,
			'orderby'  => 'display_name',
		] );

		if ( $dept !== '' ) {
			$users = array_values(
				array_filter(
					$users,
					static fn( WP_User $u ) => strcasecmp( (string) get_user_meta( $u->ID, 'reatrium_department', true ), $dept ) === 0
				)
			);
		}
		$users = array_slice( $users, 0, $limit );

		ob_start();
		echo '<div class="reatrium-grid">';
		foreach ( $users as $u ) {
			$u_dept  = (string) get_user_meta( $u->ID, 'reatrium_department', true ) ?: 'General';
			$u_title = (string) get_user_meta( $u->ID, 'reatrium_job_title', true ) ?: 'Team Member';
			echo '<div class="reatrium-card" style="margin-bottom:0;">';
			echo '<div class="reatrium-person-head">' . get_avatar( $u->ID, 40 ) . '<div><strong>' . esc_html( $u->display_name ) . '</strong><div class="reatrium-muted">' . esc_html( $u_title ) . ' · ' . esc_html( $u_dept ) . '</div></div></div>';
			echo '<a href="mailto:' . esc_attr( $u->user_email ) . '" style="font-size:13px;color:var(--ra-accent);">' . esc_html( $u->user_email ) . '</a>';
			echo '</div>';
		}
		echo '</div>';
		return (string) ob_get_clean();
	}

	public function render_ask_box_block( array $attrs ): string {
		if ( ( $blocked = $this->gate_intranet_block() ) !== '' ) {
			return $blocked;
		}

		$heading     = sanitize_text_field( (string) ( $attrs['heading'] ?? 'Ask ReAtrium' ) );
		$placeholder = sanitize_text_field( (string) ( $attrs['placeholder'] ?? 'Ask about policies, updates, or teammates…' ) );
		$action_url  = ReAtrium_Portal::portal_url( 'assistant' );

		ob_start();
		?>
		<div class="reatrium-card">
			<h3>✨ <?php echo esc_html( $heading ); ?></h3>
			<form method="post" action="<?php echo esc_url( $action_url ); ?>" class="reatrium-inline-form">
				<?php wp_nonce_field( 'reatrium_assistant_nonce' ); ?>
				<input type="text" name="assistant_prompt" placeholder="<?php echo esc_attr( $placeholder ); ?>" required>
				<button type="submit" name="reatrium_assistant_ask" value="1" class="reatrium-btn reatrium-btn-primary">
					<?php esc_html_e( 'Ask AI', 'reatrium-theme-kit' ); ?>
				</button>
			</form>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	public function render_quick_request_block( array $attrs ): string {
		if ( ( $blocked = $this->gate_intranet_block() ) !== '' ) {
			return $blocked;
		}

		$heading = sanitize_text_field( (string) ( $attrs['heading'] ?? 'Need Help? Submit a Request' ) );
		$dept    = sanitize_text_field( (string) ( $attrs['defaultDepartment'] ?? 'IT' ) );
		$url     = ReAtrium_Portal::portal_url( 'requests' );

		ob_start();
		?>
		<div class="reatrium-card">
			<div class="reatrium-card-header" style="margin-bottom:0;">
				<div>
					<h3 style="margin:0;"><?php echo esc_html( $heading ); ?></h3>
					<p class="reatrium-muted" style="margin:4px 0 0;"><?php echo esc_html( sprintf( __( 'Route a new internal ticket to %s or another department.', 'reatrium-theme-kit' ), $dept ) ); ?></p>
				</div>
				<a href="<?php echo esc_url( $url ); ?>" class="reatrium-btn reatrium-btn-primary" style="text-decoration:none;">
					📥 <?php esc_html_e( 'Open Helpdesk', 'reatrium-theme-kit' ); ?>
				</a>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
