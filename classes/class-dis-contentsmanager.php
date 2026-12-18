<?php
/**
 * Content helpers and wrappers used across the theme.
 *
 * @package Design_ICT_Site
 */

/**
 * Wrapper used for Open Graph metadata rendering.
 */
class DIS_OG_Wrapper {
	public string $id           = '';
	public string $title        = '';
	public string $shared_title = '';
	public string $type         = '';
	public string $description  = '';
	public string $url          = '';
	public string $locale       = '';
	public string $site_title   = '';
	public string $site_tagline = '';
	public string $image        = '';
	public string $img_width    = '';
	public string $img_height   = '';
	public string $img_type     = '';
	public string $site_url     = '';
	public string $domain       = '';
}

/**
 * Wrapper used for generic search result rendering.
 */
class DIS_Search_Wrapper {
	public string $id            = '';
	public string $title         = '';
	public string $description   = '';
	public string $slug          = '';
	public string $link          = '';
	public string $date          = '';
	public string $long_date     = '';
	public string $content_type  = '';
	public string $type          = '';
	public string $type_link     = '';
	public string $category      = '';
	public string $category_link = '';
	public string $image_url     = '';
	public string $image_alt     = '';
	public string $image_title   = '';
}


/**
 * The manager for the site contents.
 */
class DIS_ContentsManager {
	/**
	 * Constructor of the Manager.
	 */
	public function __construct() {}

	/**
	 * Function to retrieve the og data needed to share contents on social and for SEO optimization.
	 *
	 * @return object
	 */
	public static function get_og_data() {
		global $post;
		$og_data   = new DIS_OG_Wrapper();
		$item_id   = $post && $post->ID ? $post->ID : '';
		$item_type = $item_id && $post->post_type ? $post->post_type : 'homepage';

		/*
		 * Site level data. It does not depend on the queried post, so it is filled in
		 * every context: without it the pages that have no post of their own (404,
		 * taxonomy archives, search) would render an empty <title> and empty OG tags.
		 */
		$site_title   = DIS_OptionsManager::dis_get_option( 'site_title', 'dis_opt_options' );
		$site_tagline = DIS_OptionsManager::dis_get_option( 'site_tagline', 'dis_opt_options' );
		$site_url     = site_url();
		$parsed_url   = wp_parse_url( $site_url );
		$domain       = isset( $parsed_url['host'] ) ? $parsed_url['host'] : '';

		$og_data->type         = $item_type;
		$og_data->locale       = DIS_MultiLangManager::get_current_language();
		$og_data->site_url     = $site_url;
		$og_data->site_title   = $site_title;
		$og_data->site_tagline = $site_tagline;
		$og_data->domain       = $domain;

		$has_own_post = is_home() || ( $item_id && in_array( $item_type, MULTILANG_POST_TYPES, true ) );

		if ( $has_own_post ) {
			// Get data to fill OG structure.
			$item_title = is_home() ? $site_title : $post->post_title;
			$item_desc  = is_home() ? $site_tagline : self::clean_and_truncate_text( $post->post_content, DIS_ACF_SHORT_TEXT_LENGTH );
			$item_url   = get_permalink();
			$img_id     = is_home() ? null : get_post_thumbnail_id( $item_id );
			$img_array  = wp_get_attachment_image_src( $img_id, 'large' );
			$has_image  = $img_id && is_array( $img_array );
			$file_path  = $img_id ? get_attached_file( $img_id ) : '';
			$file_info  = $img_id ? wp_check_filetype( $file_path ) : '';
			$img_type   = $img_id ? $file_info['type'] : '';
			$item_image = $has_image ? $img_array[0] : '';

			// Fill OG data.
			$og_data->id           = is_home() ? (string) $item_id : '0';
			$og_data->title        = $item_title;
			$og_data->description  = $item_desc;
			$og_data->url          = is_home() ? $site_url : $item_url;
			$og_data->image        = $item_image;
			$og_data->img_width    = $has_image ? $img_array[1] : '0';
			$og_data->img_height   = $has_image ? $img_array[2] : '0';
			$og_data->img_type     = $img_type;
			$og_data->shared_title = self::build_shared_title( is_home() ? '' : $post->post_title, $site_title );
		} else {
			// Contexts without a post of their own: 404, taxonomy archives, search results.
			$context_title = self::get_context_title();

			$og_data->id           = '0';
			$og_data->title        = $context_title ? $context_title : $site_title;
			$og_data->description  = $site_tagline;
			$og_data->url          = self::get_context_url();
			$og_data->shared_title = self::build_shared_title( $context_title, $site_title );
		}

		return $og_data;
	}

	/**
	 * Compose the document title, page name first and site name last.
	 *
	 * @param string $page_title Title of the current page; empty on the home page.
	 * @param string $site_title Name of the site.
	 * @return string The title to print inside <title>.
	 */
	private static function build_shared_title( $page_title, $site_title ) {
		if ( ! $page_title ) {
			return $site_title;
		}
		if ( ! $site_title ) {
			return $page_title;
		}
		return $page_title . ' - ' . $site_title;
	}

	/**
	 * Describe the current page when WordPress has no queried post to name it with.
	 *
	 * Covers the views that would otherwise produce an empty title: the 404 page,
	 * the search results and the taxonomy and post type archives.
	 *
	 * @return string The page name, or an empty string when the context is unknown.
	 */
	private static function get_context_title() {
		if ( is_404() ) {
			return __( 'Page not found', 'design_ict_site' );
		}

		if ( is_search() ) {
			/* translators: %s: the search terms submitted by the visitor. */
			return sprintf( __( 'Search results for "%s"', 'design_ict_site' ), get_search_query() );
		}

		if ( is_category() || is_tag() || is_tax() ) {
			$term = get_queried_object();
			return $term instanceof WP_Term ? $term->name : '';
		}

		if ( is_post_type_archive() ) {
			return post_type_archive_title( '', false );
		}

		return '';
	}

	/**
	 * Canonical URL for the views handled by get_context_title().
	 *
	 * The 404 page and the search results deliberately return an empty string: they
	 * are not a resource of their own, so they must not declare a canonical URL.
	 *
	 * @return string The canonical URL, or an empty string when there is none.
	 */
	private static function get_context_url() {
		if ( is_category() || is_tag() || is_tax() ) {
			$term = get_queried_object();
			if ( $term instanceof WP_Term ) {
				$link = get_term_link( $term );
				return is_wp_error( $link ) ? '' : $link;
			}
		}

		if ( is_post_type_archive() ) {
			$link = get_post_type_archive_link( get_query_var( 'post_type' ) );
			return $link ? $link : '';
		}

		return '';
	}

	/**
	 * Home page sections defined by the theme.
	 *
	 * @return array<string, array{id: string, name: string, template: string}> Sections keyed by id.
	 */
	public static function get_hp_sections() {
		return DIS_HP_SECTIONS;
	}

	/**
	 * Home page section names, for option selectors.
	 *
	 * @return array<string, string> Section names keyed by id.
	 */
	public static function get_hp_section_list() {
		$result = array();
		foreach ( DIS_HP_SECTIONS as $key => $item ) {
			$result[ $key ] = $item['name'];
		}
		return $result;
	}

	/**
	 * Home page sections configured in the theme options.
	 *
	 * @param bool $only_active Whether to skip the disabled sections.
	 * @return array<int, array<string, mixed>> Sections as saved by the options page.
	 */
	public static function get_hp_section_options( $only_active = false ) {
		$sections = DIS_OptionsManager::dis_get_option( 'site_sections', 'dis_opt_hp_sections' );
		$results  = array();
		if ( $sections ) {
			foreach ( $sections as $section ) {
				if ( ! $only_active || 'false' !== $section['enabled'] ) {
					array_push( $results, $section );
				}
			}
		}
		return $results;
	}

	/**
	 * Group nav menu items in a two-level tree; the how-to item gets the how-to services.
	 *
	 * @param array<int, WP_Post&object{url: string, title: string, menu_item_parent: string}> $menuitems Nav menu items, as wp_get_nav_menu_items() returns them.
	 * @return array<int, array{element: WP_Post&object{url: string, title: string, menu_item_parent: string}, children: WP_Post[]}> Top-level items keyed by ID; children are nav menu items (see is_nav_menu_item()), or services under the how-to item.
	 */
	public static function get_menu_tree_by_items( $menuitems ) {
		$menu_tree = array();
		foreach ( $menuitems as $item ) {
			if ( strpos( $item->url, 'how-to' ) !== false ) {
				$menu_tree[ $item->ID ] = array(
					'element'  => $item,
					'children' => self::get_how_to_posts(),
				);
			} elseif ( '0' === $item->menu_item_parent ) {
				$menu_tree[ $item->ID ] = array(
					'element'  => $item,
					'children' => array(),
				);
			} elseif ( array_key_exists( (int) $item->menu_item_parent, $menu_tree ) ) {
				$menu_tree[ (int) $item->menu_item_parent ]['children'][] = $item;
			}
		}
		return $menu_tree;
	}

	/**
	 * Whether a post is a nav menu item, which carries the url and title set by wp_setup_nav_menu_item().
	 *
	 * @param WP_Post $item The post.
	 * @return bool
	 * @phpstan-assert-if-true WP_Post&object{url: string, title: string} $item
	 */
	public static function is_nav_menu_item( $item ) {
		return 'nav_menu_item' === $item->post_type;
	}

	/**
	 * Wrap every occurrence of a search string in a mark element.
	 *
	 * @param string $text          Text to mark.
	 * @param string $search_string String to look for, case-insensitive.
	 * @return string|null The marked text; null on a regular expression error.
	 */
	public static function add_mark_to_text( $text, $search_string ) {
		if ( empty( $search_string ) ) {
			return $text;
		}
		$pattern     = '/' . preg_quote( $search_string, '/' ) . '/i';
		$replacement = '<mark>$0</mark>';
		return preg_replace( $pattern, $replacement, $text );
	}


	/**
	 * Get all the service with the field how_to_title filled.
	 *
	 * @return WP_Post[]
	 */
	public static function get_how_to_posts() {
		$result = array();
		$args   = array(
			'post_type'      => DIS_SERVICE_ITEM_POST_TYPE,
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'order'          => 'ASC',
			'orderby'        => 'title',
			'meta_query'     => array(
				array(
					'key'     => 'how_to_title',
					'value'   => '',
					'compare' => '!=',
				),
			),
		);
		$query  = new WP_Query( $args );
		if ( $query->have_posts() ) {
			return $query->posts;
		}
		return $result;
	}

	/**
	 * Published offices.
	 *
	 * @return WP_Post[]
	 */
	public static function get_office_list() {
		$args  = array(
			'post_type'      => DIS_OFFICE_POST_TYPE,
			'posts_per_page' => -1,
			'post_status'    => 'publish',
		);
		$query = new WP_Query( $args );
		if ( $query->have_posts() ) {
			return $query->posts;
		}
		return array();
	}

	/**
	 * Published service clusters.
	 *
	 * @param bool   $hp    Whether to keep only the clusters shown in the home page.
	 * @param string $order 'title', or anything else to sort by priority and title.
	 * @return WP_Post[]
	 */
	public static function get_cluster_list( $hp = false, $order = 'title' ) {
		$args = array();
		if ( 'title' === $order ) {
			$args = array(
				'post_type'      => DIS_SERVICE_CLUSTER_POST_TYPE,
				'posts_per_page' => -1,
				'post_status'    => 'publish',
				'order'          => 'ASC',
				'orderby'        => 'title',
			);
		} else {
			$args = array(
				'post_type'      => DIS_SERVICE_CLUSTER_POST_TYPE,
				'posts_per_page' => -1,
				'post_status'    => 'publish',
				'meta_key'       => 'priority',
				'orderby'        => array(
					'meta_value_num' => 'ASC',
					'title'          => 'ASC',
				),
			);
		}
		if ( $hp ) {
			$args['meta_query'] = array(
				array(
					'key'     => 'show_in_home_page',
					'value'   => '1',
					'compare' => '=',
				),
			);
		}
		$query = new WP_Query( $args );
		if ( $query->have_posts() ) {
			return $query->posts;
		}
		return array();
	}

	/**
	 * Return service items marked as "Show in Home Page".
	 *
	 * @return WP_Post[]
	 */
	public static function get_service_item_list_for_hp(): array {
		$args  = array(
			'post_type'      => DIS_SERVICE_ITEM_POST_TYPE,
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'title',
			'order'          => 'ASC',
			'meta_query'     => array(
				array(
					'key'     => 'show_in_home_page',
					'value'   => '1',
					'compare' => '=',
				),
			),
		);
		$query = new WP_Query( $args );
		if ( $query->have_posts() ) {
			return $query->posts;
		}
		return array();
	}

	/**
	 * Return ICT people.
	 *
	 * @param string $order
	 * @return WP_Post[]
	 */
	public static function get_person_list( $order = 'title' ) {
		$args  = array(
			'post_type'      => DIS_PERSON_POST_TYPE,
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'order'          => 'ASC',
			'orderby'        => $order,
		);
		$query = new WP_Query( $args );
		if ( $query->have_posts() ) {
			return $query->posts;
		}
		return array();
	}

	/**
	 * Return generic post type list.
	 *
	 * @param string               $post_type
	 * @param string               $order
	 * @param array<string, mixed> $params    Optional filters: taxonomy, terms, search_string.
	 * @return WP_Post[]
	 */
	public static function get_generic_post_list( $post_type, $order = 'title', $params = array() ) {
		$args = array(
			'post_type'      => $post_type,
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'order'          => 'ASC',
			'orderby'        => $order,
		);
		// Add taxonomy filter, if selected.
		if ( array_key_exists( 'taxonomy', $params ) && '' !== $params['taxonomy'] ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => $params['taxonomy'],
					'field'    => 'slug',
					'terms'    => $params['terms'],
				),
			);
		}
		// Add text check, if present.
		if ( array_key_exists( 'search_string', $params ) && '' !== $params['search_string'] ) {
			$args['s'] = $params['search_string'];
		}
		// Execute the query.
		$query = new WP_Query( $args );
		if ( $query->have_posts() ) {
			return $query->posts;
		}
		return array();
	}


	/**
	 * Return a request "posts_per_page" value validated against an allowlist.
	 *
	 * Reads the public `posts_per_page` query parameter and accepts it only if it
	 * matches one of the allowed values; otherwise returns the provided default.
	 * Works with any allowlist (e.g. DIS_ITEMS_PER_PAGE_VALUES_EVEN or _ODD), which
	 * prevents unauthenticated requests from forcing oversized queries (e.g.
	 * `?posts_per_page=999999`).
	 *
	 * Must be called at the public input boundary (page templates), not inside the
	 * query builders, which legitimately receive `posts_per_page = -1` from internal callers.
	 *
	 * @param string[] $allowed Whitelisted string values.
	 * @param string   $default Default value when the request value is not allowed.
	 * @return string
	 */
	public static function get_validated_per_page( $allowed, $default ) {
		if ( isset( $_GET['posts_per_page'] ) ) {
			$requested = sanitize_text_field( wp_unslash( $_GET['posts_per_page'] ) );
			if ( in_array( $requested, (array) $allowed, true ) ) {
				return $requested;
			}
		}
		return (string) $default;
	}

	/**
	 * Build the paged query of an archive page.
	 *
	 * @param array<string, mixed> $params post_type, and optionally post_status, order, orderby, current_page, posts_per_page, search_string, taxonomy, terms.
	 * @return WP_Query
	 */
	public static function get_generic_post_query( $params ) {
		$args = array(
			'post_type'      => $params['post_type'],
			'post_status'    => $params['post_status'] ?? 'publish',
			'order'          => $params['order'] ?? 'ASC',
			'orderby'        => $params['orderby'] ?? 'title',
			'paged'          => $params['current_page'] ?? 1,
			'posts_per_page' => $params['posts_per_page'] ?? -1,
		);
		// Search for a string.
		if ( ! empty( $params['search_string'] ) ) {
			$args['s'] = $params['search_string'];
		}
		// Filter by taxonomy.
		if ( ! empty( $params['taxonomy'] ) && ! empty( $params['terms'] ) ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => $params['taxonomy'],
					'field'    => 'slug',
					'terms'    => (array) $params['terms'],
				),
			);
		}
		return new WP_Query( $args );
	}

	/**
	 * Get service list order by title or by priority-title.
	 *
	 * @param string   $order      ( 'title' || 'priority' )
	 * @param int|null $cluster_id Keep only the services of this cluster.
	 * @return WP_Post[]
	 */
	public static function get_service_list( $order = 'title', $cluster_id = null ) {
		$args = array();
		if ( 'title' === $order ) {
			$args = array(
				'post_type'      => DIS_SERVICE_ITEM_POST_TYPE,
				'posts_per_page' => -1,
				'post_status'    => 'publish',
				'order'          => 'ASC',
				'orderby'        => 'title',
			);
		} else {
			$args = array(
				'post_type'      => DIS_SERVICE_ITEM_POST_TYPE,
				'posts_per_page' => -1,
				'post_status'    => 'publish',
				'meta_key'       => 'priority',
				'orderby'        => array(
					'meta_value_num' => 'ASC',
					'title'          => 'ASC',
				),
			);
		}
		if ( $cluster_id ) {
			$args['meta_query'] = array(
				array(
					'key'     => 'cluster',
					'compare' => 'LIKE',
					'value'   => '"' . $cluster_id . '"',
				),
			);
		}
		$query = new WP_Query( $args );
		if ( $query->have_posts() ) {
			return $query->posts;
		}
		return array();
	}


	/**
	 * Group services by the clusters they belong to; a service can appear in several clusters.
	 *
	 * @param WP_Post[] $services Services to group.
	 * @return array<string, array{title: string, item: WP_Post, children: WP_Post[]}> Groups keyed by cluster title.
	 */
	public static function group_services_by_cluster( $services ) {
		$serv_by_cat = array();
		// Group by category.
		foreach ( $services as $service ) {
			$clusters = DIS_CustomFieldsManager::get_field( 'cluster', $service->ID );
			if ( empty( $clusters ) || ! is_array( $clusters ) ) {
				continue;
			}
			foreach ( $clusters as $cluster ) {
				if ( array_key_exists( $cluster->post_title, $serv_by_cat ) ) {
					array_push( $serv_by_cat[ $cluster->post_title ]['children'], $service );
				} else {
					$item                                = array(
						'title'    => $cluster->post_title,
						'item'     => $cluster,
						'children' => array( $service ),
					);
					$serv_by_cat[ $cluster->post_title ] = $item;
				}
			}
		}
		return $serv_by_cat;
	}


	/**
	 * Get service list order by the status of the user.
	 *
	 * @param string $status
	 * @return WP_Post[]
	 */
	public static function get_service_list_by_user_status( $status ) {
		$args  = array(
			'post_type'      => DIS_SERVICE_ITEM_POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'tax_query'      => array(
				array(
					'taxonomy' => DIS_USER_STATUS_TAXONOMY,
					'field'    => 'slug',
					'terms'    => $status,
				),
			),
		);
		$query = new WP_Query( $args );
		if ( $query->have_posts() ) {
			return $query->posts;
		}
		return array();
	}

	/**
	 * Get Home Page items by post-type.
	 *
	 * @param string $type Post type.
	 * @return WP_Post[]
	 */
	public static function get_hp_item_list( $type ) {
		$args  = array(
			'post_type'      => $type,
			'posts_per_page' => 4,
			'post_status'    => 'publish',
			'meta_query'     => array(
				array(
					'key'     => 'show_in_home_page',
					'value'   => '1',
					'compare' => '=',
				),
			),
		);
		$query = new WP_Query( $args );
		if ( $query->have_posts() ) {
			return $query->posts;
		}
		return array();
	}

	/**
	 * Get Home Page banners.
	 *
	 * @return WP_Post[]
	 */
	public static function get_hp_banner_list() {
		$args  = array(
			'post_type'      => DIS_BANNER_POST_TYPE,
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'meta_value_num',
			'meta_key'       => 'priority',
			'order'          => 'ASC',
		);
		$query = new WP_Query( $args );
		if ( $query->have_posts() ) {
			return $query->posts;
		}
		return array();
	}

	/**
	 * Get Home Page sponsors.
	 *
	 * @return WP_Post[]
	 */
	public static function get_hp_sponsor_list() {
		$args  = array(
			'post_type'      => DIS_SPONSOR_POST_TYPE,
			'posts_per_page' => 4,
			'post_status'    => 'publish',
			'orderby'        => 'meta_value_num',
			'meta_key'       => 'priority',
			'order'          => 'ASC',
		);
		$query = new WP_Query( $args );
		if ( $query->have_posts() ) {
			return $query->posts;
		}
		return array();
	}

	/**
	 * Featured image data of a post, with the post title as fallback text.
	 *
	 * @param WP_Post $item            The post.
	 * @param string  $image_size      Registered image size.
	 * @param string  $default_img_url Image used when the post has none, relative to the theme; '' for none.
	 * @return array{image_url: string|false, image_alt: mixed, image_title: string, image_caption: string}|null Null when there is no image and no default.
	 */
	public static function get_image_metadata( $item, $image_size = 'full', $default_img_url = '/assets/img/default-image.png' ): array|null {
		$result     = array(
			'image_url'     => '',
			'image_alt'     => '',
			'image_title'   => '',
			'image_caption' => '',
		);
		$image_id   = get_post_thumbnail_id( $item->ID );
		$post_title = $item->post_title;
		if ( 0 !== $image_id ) {
			$result['image_url']     = get_the_post_thumbnail_url( $item, $image_size );
			$image_title             = get_the_title( $image_id );
			$result['image_title']   = $image_title ? $image_title : $post_title;
			$image_alt               = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
			$result['image_alt']     = $image_alt ? $image_alt : $post_title;
			$image_caption           = wp_get_attachment_caption( $image_id );
			$result['image_caption'] = $image_caption ? $image_caption : $post_title;
		} elseif ( $default_img_url ) {
			$result['image_url']     = DIS_THEME_URL . $default_img_url;
			$result['image_title']   = $post_title;
			$result['image_alt']     = $post_title;
			$result['image_caption'] = $post_title;
		} else {
			$result = null;
		}
		return $result;
	}

	/**
	 * Get page anchestor.
	 *
	 * @param WP_Post $page
	 * @return int
	 */
	public static function get_page_anchestor_id( $page ) {
		if ( $page->post_parent ) {
			$ancestors = get_post_ancestors( $page->ID );
			$root      = count( $ancestors ) - 1;
			$parent    = $ancestors[ $root ];
		} else {
			$parent = $page->ID;
		}
		return $parent;
	}

	// RELATED ITEMS.

	/**
	 * Published FAQ linked to a service.
	 *
	 * @param WP_Post $post The service.
	 * @return WP_Post[]
	 */
	public static function get_related_faq( $post ) {
		$results = array();
		$args    = array(
			'post_type'      => DIS_FAQ_POST_TYPE,
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'meta_query'     => array(
				array(
					'key'     => 'service',
					'value'   => '"' . $post->ID . '"',
					'compare' => 'LIKE',
				),
			),
			'orderby'        => 'title',
			'order'          => 'ASC',
		);
		$query   = new WP_Query( $args );
		if ( $query->have_posts() ) {
			$results = $query->posts;
		}
		return $results;
	}

	/**
	 * Most visited published FAQ.
	 *
	 * @param int $max_items Maximum number of FAQ.
	 * @return WP_Post[]
	 */
	public static function get_top_faqs( $max_items ) {
		$results = array();
		$args    = array(
			'post_type'      => DIS_FAQ_POST_TYPE,
			'posts_per_page' => $max_items,
			'meta_key'       => 'visit_counter',
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
			'post_status'    => 'publish',
		);
		$query   = new WP_Query( $args );
		if ( $query->have_posts() ) {
			$results = $query->posts;
		}
		return $results;
	}


	/**
	 * Published FAQ of a topic.
	 *
	 * @param string $topic Topic slug.
	 * @return WP_Post[]
	 */
	public static function get_faq_by_topic( $topic ) {
		$results = array();
		$args    = array(
			'post_type'      => DIS_FAQ_POST_TYPE,
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'DESC',
			'post_status'    => 'publish',
			'tax_query'      => array(
				array(
					'taxonomy' => DIS_FAQ_TOPIC_TAXONOMY,
					'field'    => 'slug',
					'terms'    => $topic,
				),
			),
		);
		$query   = new WP_Query( $args );
		if ( $query->have_posts() ) {
			$results = $query->posts;
		}
		return $results;
	}

	/**
	 * Published offices a person belongs to.
	 *
	 * @param WP_Post $post The person.
	 * @return WP_Post[]
	 */
	public static function get_person_offices( $post ) {
		$results = array();
		$args    = array(
			'post_type'      => DIS_OFFICE_POST_TYPE,
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'meta_query'     => array(
				array(
					'key'     => 'members',
					'value'   => '"' . $post->ID . '"',
					'compare' => 'LIKE',
				),
			),
			'orderby'        => 'title',
			'order'          => 'ASC',
		);
		$query   = new WP_Query( $args );
		if ( $query->have_posts() ) {
			$results = $query->posts;
		}
		return $results;
	}

	/**
	 * Published offices located in a place.
	 *
	 * @param WP_Post $post The place.
	 * @return WP_Post[]
	 */
	public static function get_place_offices( $post ) {
		$results = array();
		$args    = array(
			'post_type'      => DIS_OFFICE_POST_TYPE,
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'meta_query'     => array(
				array(
					'key'     => 'places',
					'value'   => '"' . $post->ID . '"',
					'compare' => 'LIKE',
				),
			),
			'orderby'        => 'title',
			'order'          => 'ASC',
		);
		$query   = new WP_Query( $args );
		if ( $query->have_posts() ) {
			$results = $query->posts;
		}
		return $results;
	}

	/**
	 * Published projects of an office.
	 *
	 * @param WP_Post $post The office.
	 * @return WP_Post[]
	 */
	public static function get_office_projects( $post ) {
		$results = array();
		$args    = array(
			'post_type'      => DIS_PROJECT_POST_TYPE,
			'posts_per_page' => -1,
			'meta_query'     => array(
				array(
					'key'     => 'office',
					'value'   => '"' . $post->ID . '"',
					'compare' => 'LIKE',
				),
			),
			'orderby'        => 'title',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		);
		$query   = new WP_Query( $args );
		if ( $query->have_posts() ) {
			$results = $query->posts;
		}
		return $results;
	}

	// UTILITIES.

	/**
	 * Get the string of the objects.
	 *
	 * @param WP_Post[]|false|null|string $posts     Posts, or the empty value of an unset field.
	 * @param boolean                     $with_link
	 * @return string
	 */
	public static function get_string_list_from_posts( $posts, $with_link = false ): string {
		if ( ! empty( $posts ) && is_array( $posts ) ) {
			// Return list without links.
			if ( false === $with_link ) {
				return implode( ', ', wp_list_pluck( $posts, 'post_title' ) );
			}
			// Return the list with the links.
			$links = array();
			foreach ( $posts as $item ) {
				$links[] = sprintf(
					'<a href="%1$s">%2$s</a>',
					esc_url( get_permalink( $item ) ),
					esc_html( get_the_title( $item ) )
				);
			}
			return implode( ', ', $links );
		}
		return '';
	}

	/**
	 * Get a string of topics with the link.
	 *
	 * @param WP_Term[]|false|WP_Error|null $terms     Terms, as get_the_terms() returns them.
	 * @param boolean                      $with_link
	 * @return string
	 */
	public static function get_topic_string_from_terms( $terms, $with_link = false ): string {
		if ( ! empty( $terms ) && is_array( $terms ) ) {
			// Return list without links.
			if ( false === $with_link ) {
				return implode( ', ', wp_list_pluck( $terms, 'name' ) );
			}
			// Return the list with the links.
			$links          = array();
			$faq_topic_link = DIS_MultiLangManager::get_page_link( FAQ_TOPIC_PAGE_SLUG );
			foreach ( $terms as $item ) {
				$full_link = $faq_topic_link . '?topic=' . $item->slug;
				$links[]   = sprintf(
					'<a href="%1$s">%2$s</a>',
					esc_url( $full_link ),
					esc_html( $item->name )
				);
			}
			return implode( ', ', $links );
		}
		return '';
	}

	/**
	 * URL of the FAQ topic page filtered by a topic.
	 *
	 * @param string $slug Topic slug.
	 * @return string
	 */
	public static function get_topic_url_by_slug( $slug ): string {
		$faq_topic_link = DIS_MultiLangManager::get_page_link( FAQ_TOPIC_PAGE_SLUG );
		return $faq_topic_link . '?topic=' . $slug;
	}

	/**
	 * Strip the tags from a text and truncate it, adding an ellipsis.
	 *
	 * @param string $text  Text to clean.
	 * @param int    $size  Maximum length.
	 * @param bool   $split Whether to cut at $size bytes; otherwise cut at the last space within $size characters.
	 * @return string
	 */
	public static function clean_and_truncate_text( $text, $size = 500, $split = false ) {
		// Remove HTML tags.
		$clean_text = wp_strip_all_tags( $text );
		// Truncate tags.
		if ( strlen( $clean_text ) > $size ) {
			if ( $split ) {
				$truncated_text = substr( $clean_text, 0, $size ) . '...';
			} else {
				$truncated_text = mb_substr( $clean_text, 0, $size );
				$last_space     = mb_strrpos( $truncated_text, ' ' );
				if ( false !== $last_space ) {
					$truncated_text = mb_substr( $truncated_text, 0, $last_space ) . '...';
				}
			}
		} else {
			$truncated_text = $clean_text;
		}
		return $truncated_text;
	}

	/**
	 * Increment the visit counter of a content, when the counter is enabled in the options.
	 *
	 * Visits by administrators, AJAX calls and, if configured, known bots are ignored.
	 *
	 * @param string $counter Option that enables the counter.
	 * @param int    $page_id ID of the visited content.
	 * @return void
	 */
	public static function increment_visit_counter( $counter, $page_id ) {
		if ( DIS_OptionsManager::dis_get_option( $counter, 'dis_opt_advanced_settings' ) === 'true' ) {
			// Ignore ADMIN visits.
			if ( current_user_can( 'manage_options' ) ) {
				return;
			}
			// Ignore AJAX calls.
			if ( wp_doing_ajax() ) {
				return;
			}
			if ( DIS_OptionsManager::dis_get_option( 'ignore_robots', 'dis_opt_advanced_settings' ) === 'true' ) {
				// Ignore some bots.
				$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
				$bots       = BOT_LABEL;
				foreach ( $bots as $bot ) {
					if ( stripos( $user_agent, $bot ) !== false ) {
						return;
					}
				}
			}
			// Get actual value.
			$visits = DIS_CustomFieldsManager::get_field( 'visit_counter', $page_id );
			if ( ! is_numeric( $visits ) ) {
				$visits = 0;
			}
			// Update the counter.
			++$visits;
			DIS_CustomFieldsManager::update_field( 'visit_counter', $visits, $page_id );
		}
	}

	/**
	 * Returns the list of post types that are searchable.
	 *
	 * @return array<int, array{name: string, slug: string}>
	 */
	public static function searchable_post_types(): array {
		return array(
			array(
				'name' => dis_ct_data()[ DIS_EVENT_POST_TYPE ]['plural_name'],
				'slug' => DIS_EVENT_POST_TYPE,
			),
			array(
				'name' => dis_ct_data()[ DIS_NEWS_POST_TYPE ]['plural_name'],
				'slug' => DIS_NEWS_POST_TYPE,
			),
			array(
				'name' => dis_ct_data()[ DIS_PROJECT_POST_TYPE ]['plural_name'],
				'slug' => DIS_PROJECT_POST_TYPE,
			),
			array(
				'name' => dis_ct_data()[ DIS_SERVICE_CLUSTER_POST_TYPE ]['plural_name'],
				'slug' => DIS_SERVICE_CLUSTER_POST_TYPE,
			),
			array(
				'name' => dis_ct_data()[ DIS_SERVICE_ITEM_POST_TYPE ]['plural_name'],
				'slug' => DIS_SERVICE_ITEM_POST_TYPE,
			),
			array(
				'name' => dis_ct_data()[ DIS_DEFAULT_POST ]['plural_name'],
				'slug' => DIS_DEFAULT_POST,
			),
		);
	}

	/**
	 * Sort content types by name, case-insensitive.
	 *
	 * @param array<int, array{name: string, slug: string}> $items Content types.
	 * @return array<int, array{name: string, slug: string}>
	 */
	private static function sort_by_name( array $items ) {
		usort(
			$items,
			function ( $a, $b ) {
				return strcmp( strtolower( $a['name'] ), strtolower( $b['name'] ) );
			}
		);
		return $items;
	}

	/**
	 * Searchable content types with at least one published post, sorted by name.
	 *
	 * @return array<int, array{name: string, slug: string}>
	 */
	public static function get_content_types_with_results() {
		global $wpdb;

		$content_types = self::searchable_post_types();
		$slugs         = array_column( $content_types, 'slug' );

		// Single aggregated query instead of one WP_Query per post type.
		$placeholders = implode( ', ', array_fill( 0, count( $slugs ), '%s' ) );
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT post_type, COUNT(*) AS total FROM {$wpdb->posts} WHERE post_type IN ($placeholders) AND post_status = 'publish' GROUP BY post_type",
				$slugs
			)
		);

		// Index results by post_type for quick lookup.
		$counts = array();
		foreach ( $rows as $row ) {
			$counts[ $row->post_type ] = (int) $row->total;
		}

		// Keep only types that have at least one published post.
		$content_types_with_results = array_filter(
			$content_types,
			function ( $ct ) use ( $counts ) {
				return isset( $counts[ $ct['slug'] ] ) && $counts[ $ct['slug'] ] > 0;
			}
		);

		return self::sort_by_name( array_values( $content_types_with_results ) );
	}

	/**
	 * Build the paged query of the site search.
	 *
	 * @param string[] $selected_contents Post types to search; all when empty.
	 * @param string   $search_string     Text to search.
	 * @param int      $page_size         Results per page.
	 * @param int      $page_number       Page number, from 1.
	 * @return WP_Query
	 */
	public static function get_site_search_query( $selected_contents, $search_string, $page_size, $page_number = 1 ) {
		$params = array(
			'paged'          => max( 1, (int) $page_number ),
			'post_status'    => 'publish',
			'posts_per_page' => $page_size,
			'orderby'        => 'title',
			'order'          => 'ASC',
		);
		if ( $search_string ) {
			$params['s'] = $search_string;
		}
		if ( count( $selected_contents ) > 0 ) {
			$params['post_type'] = $selected_contents;
		}
		$the_query = new WP_Query( $params );
		return $the_query;
	}

	/**
	 * Content types of the posts matching a search.
	 *
	 * @param string[] $ct_list       Post types to search; all when empty.
	 * @param string   $search_string Text to search.
	 * @return array<int, array{name: string, slug: string}>
	 */
	public static function get_results_post_types( $ct_list, $search_string ): array {
		global $wpdb;

		// Step 1: fetch only IDs via WP_Query to preserve WP search logic (stop words, excerpt, etc.).
		$params = array(
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'orderby'        => 'none',
		);
		if ( ! empty( $search_string ) ) {
			$params['s'] = $search_string;
		}
		if ( count( $ct_list ) > 0 ) {
			$params['post_type'] = $ct_list;
		}
		$id_query = new WP_Query( $params );
		$ids      = $id_query->posts;

		if ( empty( $ids ) ) {
			return array();
		}

		// Step 2: get distinct post_types for those IDs with a single lightweight query.
		$placeholders = implode( ', ', array_fill( 0, count( $ids ), '%d' ) );
		$post_types = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT DISTINCT post_type FROM {$wpdb->posts} WHERE ID IN ($placeholders)",
				$ids
			)
		);

		$ct_data = dis_ct_data();
		$items   = array();
		foreach ( $post_types as $slug ) {
			if ( isset( $ct_data[ $slug ] ) ) {
				$items[] = array(
					'name' => $ct_data[ $slug ]['plural_name'],
					'slug' => $slug,
				);
			}
		}
		return $items;
	}

	/**
	 * First category of a post.
	 *
	 * @param WP_Post $post The post.
	 * @return WP_Term|null
	 */
	public static function get_main_category( $post ) {
		$categories = get_the_category( $post->ID );
		if ( ! empty( $categories ) ) {
			return $categories[0];
		}
		return null;
	}

	public static function format_long_date( string $date_str, bool $include_year = true ): string {
		if ( '' === $date_str ) {
			return '';
		}
		try {
			$tz   = new DateTimeZone( 'Europe/Rome' );
			$date = DateTime::createFromFormat( 'j/n/Y', $date_str, $tz );
			if ( ! $date ) {
				return '';
			}
			// Pattern based on the parameter.
			$pattern = $include_year ? 'd MMMM yyyy' : 'd MMMM';
			// Per performance, reuse IntlDateFormatter in static cache.
			static $formatters = array();
			if ( ! isset( $formatters[ $pattern ] ) ) {
				$formatters[ $pattern ] = new IntlDateFormatter(
					'it_IT',
					IntlDateFormatter::LONG,
					IntlDateFormatter::NONE,
					'Europe/Rome',
					IntlDateFormatter::GREGORIAN,
					$pattern
				);
			}
			return $formatters[ $pattern ]->format( $date );
		} catch ( Exception $e ) {
			return '';
		}
	}

	/**
	 * Wrap a specific content type into a generic Search Wrapper.
	 *
	 * @param mixed $post
	 * @return DIS_Search_Wrapper
	 */
	public static function wrap_search_result( $post ): DIS_Search_Wrapper {
		$item = null;
		switch ( $post->post_type ) {
			case DIS_EVENT_POST_TYPE:
				$item = self::wrap_event( $post );
				break;
			case DIS_OFFICE_POST_TYPE:
				$item = self::wrap_office( $post );
				break;
			case DIS_SERVICE_CLUSTER_POST_TYPE:
			case DIS_SERVICE_ITEM_POST_TYPE:
			case DIS_PROJECT_POST_TYPE:
			case DIS_NEWS_POST_TYPE:
			case DIS_PLACE_POST_TYPE:
				$item = self::wrap_service( $post );
				break;
			case DIS_DEFAULT_PAGE:
				$item = self::wrap_page( $post );
				break;
			default:
				$item = self::wrap_article( $post );
				break;
		}
		return $item;
	}

	/**
	 * Wrap a DIS-Event.
	 *
	 * @param mixed $post
	 * @return DIS_Search_Wrapper
	 */
	private static function wrap_event( $post ): DIS_Search_Wrapper {
		$result                = new DIS_Search_Wrapper();
		$result->id            = (string) $post->ID;
		$result->title         = $post->post_title;
		$result->slug          = $post->post_name;
		$result->content_type  = $post->post_type;
		$result->link          = get_permalink( $post );
		$start_date            = DIS_CustomFieldsManager::get_field( 'start_date', $post->ID );
		$result->date          = $start_date ? $start_date : '';
		$result->long_date     = self::format_long_date( $result->date );
		$description           = DIS_CustomFieldsManager::get_field( 'short_description', $post->ID );
		$result->description   = $description ? $description : '';
		$result->type          = dis_ct_data()[ $post->post_type ]['plural_name'];
		$result->type_link     = DIS_MultiLangManager::get_archive_link( $post->post_type );
		$category              = self::get_main_category( $post );
		$result->category      = $category ? $category->name : '';
		$result->category_link = $category ? DIS_MultiLangManager::get_archive_link( $post->post_type ) . '?category=' . $category->name : '';
		self::fill_image_data( $post, $result );
		return $result;
	}

	/**
	 * Search result data of an office.
	 *
	 * @param WP_Post $post The office.
	 * @return DIS_Search_Wrapper
	 */
	private static function wrap_office( $post ): DIS_Search_Wrapper {
		$result                = new DIS_Search_Wrapper();
		$result->id            = (string) $post->ID;
		$result->title         = $post->post_title;
		$result->slug          = $post->post_name;
		$result->content_type  = $post->post_type;
		$result->link          = get_permalink( $post );
		$result->date          = get_the_date( 'j/n/Y', $post );
		$result->long_date     = get_the_date( 'j F Y', $post );
		$result->description   = wp_strip_all_tags( get_the_content( null, false, $post ) );
		$result->type          = dis_ct_data()[ $post->post_type ]['plural_name'];
		$result->type_link     = DIS_MultiLangManager::get_archive_link( $post->post_type );
		$category              = self::get_main_category( $post );
		$result->category      = $category ? $category->name : '';
		$result->category_link = $category ? DIS_MultiLangManager::get_archive_link( $post->post_type ) . '?category=' . $category->name : '';
		self::fill_image_data( $post, $result );
		return $result;
	}

	/**
	 * Search result data of a service.
	 *
	 * @param WP_Post $post The service.
	 * @return DIS_Search_Wrapper
	 */
	private static function wrap_service( $post ): DIS_Search_Wrapper {
		$result                = new DIS_Search_Wrapper();
		$result->id            = (string) $post->ID;
		$result->title         = $post->post_title;
		$result->slug          = $post->post_name;
		$result->content_type  = $post->post_type;
		$result->link          = get_permalink( $post );
		$result->date          = get_the_date( 'j/n/Y', $post );
		$result->long_date     = get_the_date( 'j F Y', $post );
		$description           = DIS_CustomFieldsManager::get_field( 'short_description', $post->ID );
		$result->description   = $description;
		$result->type          = dis_ct_data()[ $post->post_type ]['plural_name'];
		$result->type_link     = DIS_MultiLangManager::get_archive_link( $post->post_type );
		$category              = self::get_main_category( $post );
		$result->category      = $category ? $category->name : '';
		$result->category_link = $category ? DIS_MultiLangManager::get_archive_link( $post->post_type ) . '?category=' . $category->name : '';
		self::fill_image_data( $post, $result );
		return $result;
	}

	/**
	 * Search result data of a page.
	 *
	 * @param WP_Post $post The page.
	 * @return DIS_Search_Wrapper
	 */
	private static function wrap_page( $post ): DIS_Search_Wrapper {
		$result               = new DIS_Search_Wrapper();
		$result->id           = (string) $post->ID;
		$result->title        = $post->post_title;
		$result->slug         = $post->post_name;
		$result->content_type = $post->post_type;
		$result->link         = get_permalink( $post );
		$result->date         = get_the_date( 'j/n/Y', $post );
		$result->long_date    = get_the_date( 'j F Y', $post );
		$description          = get_the_excerpt( $post->ID );
		if ( ! $description ) {
			$description = wp_strip_all_tags( get_the_content( null, false, $post ) );
		}
		$result->description   = $description;
		$result->type          = dis_ct_data()[ $post->post_type ]['plural_name'];
		$result->type_link     = DIS_MultiLangManager::get_archive_link( $post->post_type );
		$category              = self::get_main_category( $post );
		$result->category      = $category ? $category->name : '';
		$result->category_link = $category ? DIS_MultiLangManager::get_archive_link( $post->post_type ) . '?category=' . $category->name : '';
		self::fill_image_data( $post, $result );
		return $result;
	}

	/**
	 * Search result data of an article.
	 *
	 * @param WP_Post $post The article.
	 * @return DIS_Search_Wrapper
	 */
	private static function wrap_article( $post ) {
		$result                = new DIS_Search_Wrapper();
		$result->id            = (string) $post->ID;
		$result->title         = $post->post_title;
		$result->slug          = $post->post_name;
		$result->content_type  = $post->post_type;
		$result->link          = get_permalink( $post );
		$result->date          = get_the_date( 'j/n/Y', $post );
		$result->long_date     = get_the_date( 'j F Y', $post );
		$description           = DIS_CustomFieldsManager::get_field( 'short_description', $post->ID );
		$result->description   = $description ? $description : '';
		$result->type          = dis_ct_data()[ $post->post_type ]['plural_name'];
		$result->type_link     = DIS_MultiLangManager::get_archive_link( $post->post_type );
		$category              = self::get_main_category( $post );
		$result->category      = $category ? $category->name : '';
		$result->category_link = $category ? DIS_MultiLangManager::get_archive_link( $post->post_type ) . '?category=' . $category->name : '';
		self::fill_image_data( $post, $result );
		return $result;
	}

	/**
	 * Copy the thumbnail data of a post into a search result.
	 *
	 * @param WP_Post            $post   The post.
	 * @param DIS_Search_Wrapper $result The search result to fill.
	 * @return void
	 */
	private static function fill_image_data( $post, &$result ) {
		$image_data          = self::get_image_metadata( $post, 'thumbnail', '/assets/img/logo-default.png' );
		$result->image_url   = $image_data['image_url'];
		$result->image_alt   = $image_data['image_alt'];
		$result->image_title = $image_data['image_title'];
	}


	/**
	 * Return the list of the post of a certain type to show in the sitemap.
	 *
	 * @param string|string[] $post_type Post type, or list of post types.
	 * @return WP_Post[] Published posts, newest first.
	 */
	public static function get_sitemap_posts( $post_type ) {
		$query = new WP_Query(
			array(
				'posts_per_page' => -1,
				'post_type'      => $post_type,
				'post_status'    => 'publish',
				'orderby'        => 'post_date',
				'order'          => 'DESC',
			)
		);
		return $query->posts;
	}
}
