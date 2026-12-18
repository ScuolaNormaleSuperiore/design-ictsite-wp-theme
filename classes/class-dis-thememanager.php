<?php
/**
 * Theme manager bootstrap.
 *
 * @package Design_ICT_Site
 */

/**
 * Definition of the ThemeManager used to create the custom content types.
 * In this file we define the structure of the site.
 *
 * @package Design_ICT_Site
 */

if ( ! class_exists( 'DIS_MultiLangManager' ) ) {
	include_once 'class-dis-multilangmanager.php';
}
if ( ! class_exists( 'DIS_CustomFieldsManager' ) ) {
	include_once 'class-dis-customfieldsmanager.php';
}
if ( ! class_exists( 'DIS_LayoutManager' ) ) {
	include_once 'class-dis-layoutmanager.php';
}
if ( ! class_exists( 'DIS_OptionsManager' ) ) {
	include_once 'class-dis-optionsmanager.php';
}
if ( ! class_exists( 'DIS_ExportManager' ) ) {
	include_once 'class-dis-exportmanager.php';
}
if ( ! class_exists( 'DIS_ActivationManager' ) ) {
	include_once 'class-dis-activationmanager.php';
}
if ( ! class_exists( 'DIS_ContentsManager' ) ) {
	include_once 'class-dis-contentsmanager.php';
}
if ( ! class_exists( 'DIS_NavigationManager' ) ) {
	include_once 'class-dis-navigationmanager.php';
}
if ( ! class_exists( 'DIS_ServiceClusterManager' ) ) {
	include_once 'class-dis-serviceclustermanager.php';
}
if ( ! class_exists( 'DIS_ServiceManager' ) ) {
	include_once 'class-dis-servicemanager.php';
}
if ( ! class_exists( 'DIS_OfficeManager' ) ) {
	include_once 'class-dis-officemanager.php';
}
if ( ! class_exists( 'DIS_PersonManager' ) ) {
	include_once 'class-dis-personmanager.php';
}
if ( ! class_exists( 'DIS_ProjectManager' ) ) {
	include_once 'class-dis-projectmanager.php';
}
if ( ! class_exists( 'DIS_EventManager' ) ) {
	include_once 'class-dis-eventmanager.php';
}
if ( ! class_exists( 'DIS_NewsManager' ) ) {
	include_once 'class-dis-newsmanager.php';
}
if ( ! class_exists( 'DIS_PlaceManager' ) ) {
	include_once 'class-dis-placemanager.php';
}
if ( ! class_exists( 'DIS_PostManager' ) ) {
	include_once 'class-dis-postmanager.php';
}
if ( ! class_exists( 'DIS_PageManager' ) ) {
	include_once 'class-dis-pagemanager.php';
}
if ( ! class_exists( 'DIS_AttachmentManager' ) ) {
	include_once 'class-dis-attachmentmanager.php';
}
if ( ! class_exists( 'DIS_BannerManager' ) ) {
	include_once 'class-dis-bannermanager.php';
}
if ( ! class_exists( 'DIS_SponsorManager' ) ) {
	include_once 'class-dis-sponsormanager.php';
}
if ( ! class_exists( 'DIS_FaqManager' ) ) {
	include_once 'class-dis-faqmanager.php';
}
if ( ! class_exists( 'DIS_AutocompleteManager' ) ) {
	include_once 'class-dis-autocompletemanager.php';
}
if ( ! class_exists( 'DIS_PwaManager' ) ) {
	include_once 'class-dis-pwamanager.php';
}
/**
 * The manager that builds the tool and configures WordPress.
 * How to get a manger?
 * $theme_manager = DIS_ThemeManager::get_instance();
 */
class DIS_ThemeManager {
	/**
	 * The static instance of the ThemeManager.
	 *
	 * @var self|null
	 */
	protected static $instance = null;

	/**
	 * Custom fields manager instance.
	 *
	 * @var DIS_CustomFieldsManager|null
	 */
	public $cfm = null;

	/**
	 * Multilanguage manager instance.
	 *
	 * @var DIS_MultiLangManager|null
	 */
	public $mlm = null;

	/**
	 * Options manager instance.
	 *
	 * @var DIS_OptionsManager|null
	 */
	public $cnm = null;

	/**
	 * Constructor.
	 */
	public function __construct() {}

	/**
	 * Create the instance of the manager.
	 *
	 * @return self
	 */
	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Used to install and configure the plugin.
	 *
	 * @return void
	 */
	public function theme_setup() {

		// Setup security configurations.
		$this->enable_security_configurations();

		// Setup internationalisation.
		$this->setup_internationalisation();

		// Setup permalink structure.
		$this->setup_site_structure();

		// Setup upload limits structure.
		$this->setup_upload_limits();

		// Setup new roles.
		$this->setup_roles();

		// Setup of the tool to manage multiple languages.
		$this->mlm = new DIS_MultiLangManager();
		$this->mlm->setup();

		// Setup of the tool to manage custom fields.
		$this->cfm = new DIS_CustomFieldsManager();

		// Setup of the layout of the theme.
		$lym = new DIS_LayoutManager();
		$lym->setup();

		// Setup of the Options Configuration Section of the the.
		$this->cnm = new DIS_OptionsManager();
		$this->cnm->build_conf_menu();

		// Setup the export manager.
		$exm = new DIS_ExportManager();
		$exm->setup();

		// Setup the reload data section.
		$acm = new DIS_ActivationManager();
		$acm->setup();

		/***
		 * Setup custom post types and associated taxonomies.
		 */

		// Setup of the Service Cluster post-type.
		$srcm = new DIS_ServiceClusterManager();
		$srcm->setup();

		// Setup of the Service post-type.
		$srvpt = new DIS_ServiceManager();
		$srvpt->setup();

		// Setup of the Office post-type.
		$offm = new DIS_OfficeManager();
		$offm->setup();

		// Setup of the People post-type.
		$prsm = new DIS_PersonManager();
		$prsm->setup();

		// Setup of the DIS-Project post-type.
		$prjm = new DIS_ProjectManager();
		$prjm->setup();

		// Setup of the DIS-Event post-type.
		$evnm = new DIS_EventManager();
		$evnm->setup();

		// Setup of the DIS-News post-type.
		$nwsm = new DIS_NewsManager();
		$nwsm->setup();

		// Setup of the Place post-type.
		$plcm = new DIS_PlaceManager();
		$plcm->setup();

		// Setup of the Post post-type.
		$pstm = new DIS_PostManager();
		$pstm->setup();

		// Setup of the Page post-type.
		$pgm = new DIS_PageManager();
		$pgm->setup();

		// Setup of the Attachment post-type.
		$attachment_manager = new DIS_AttachmentManager();
		$attachment_manager->setup();

		// Setup of the Banner post-type.
		$bnm = new DIS_BannerManager();
		$bnm->setup();

		// Setup of the Sponsor post-type.
		$spm = new DIS_SponsorManager();
		$spm->setup();

		// Setup of the Faq post-type.
		$fqm = new DIS_FaqManager();
		$fqm->setup();

		// Setup of Autocomplete Manager.
		$autocomplete_manager = new DIS_AutocompleteManager();
		$autocomplete_manager->setup();

		// Setup progressive web app support.
		$pwa_manager = new DIS_PwaManager();
		$pwa_manager->setup();

		// Setup of sitemap renderers and XML endpoints.
		$nvm = new DIS_NavigationManager();
		$nvm->setup();
	}

	/**
	 * Defines the folder with the translation files.
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 *
	 * @return void
	 */
	public function configure_languages() {
		// For the labels of the theme.
		load_theme_textdomain( 'design_ict_site', get_template_directory() . '/languages' );
	}

	/**
	 * Set a sensible default permalink structure once, on theme activation.
	 *
	 * Hooked to after_switch_theme (not init) so the global site option is not
	 * overridden on every request: the administrator stays free to change the
	 * permalink structure afterwards. The structure is only set when permalinks
	 * are still "Plain" (empty), so an existing pretty structure is preserved.
	 *
	 * The rewrite flush is deferred to the next init (see
	 * maybe_flush_rewrite_rules()) because custom post types are not yet
	 * registered when after_switch_theme fires.
	 *
	 * @return void
	 */
	public function configure_permalink() {
		if ( '' === get_option( 'permalink_structure' ) ) {
			update_option( 'permalink_structure', '/%postname%/' );
		}
		// Defer the rewrite flush to the next init, when CPT rules exist.
		update_option( 'dis_flush_rewrite_needed', '1' );
	}

	/**
	 * Flush rewrite rules once after activation, when CPTs are registered.
	 *
	 * Runs on init at a late priority so custom post type rewrite rules are
	 * already registered; clears the one-shot flag set by configure_permalink().
	 *
	 * @return void
	 */
	public function maybe_flush_rewrite_rules() {
		if ( get_option( 'dis_flush_rewrite_needed' ) ) {
			flush_rewrite_rules();
			delete_option( 'dis_flush_rewrite_needed' );
		}
	}

	/**
	 * Enforce upload limits based on file type.
	 *
	 * @param array{name: string, type: string, tmp_name: string, size: int, error: int|string} $file Uploaded file metadata, as wp_handle_upload_prefilter passes it.
	 * @return array{name: string, type: string, tmp_name: string, size: int, error: int|string}
	 */
	public function configure_upload_limits( $file ) {
		$image_max_size = 1024 * 1024;     // 1MB for images.
		$pdf_max_size   = 2 * 1024 * 1024; // 2MB for PDF files.
		$type           = $file['type'];
		$size           = $file['size'];
		// Images limits.
		$image_types = array( 'image/jpeg', 'image/png', 'image/gif', 'image/webp' );
		if ( in_array( $type, $image_types, true ) && $size > $image_max_size ) {
			$file['error'] = __( 'The image is too big. The maximum allowed is: 1MB.', 'design_ict_site' );
		}
		// PDF size attachment limit.
		if ( 'application/pdf' === $type && $size > $pdf_max_size ) {
			$file['error'] = __( 'The PDF file is too big. the maximum allowed is: 2MB.', 'design_ict_site' );
		}
		return $file;
	}

	/**
	 * Set minimal security configurations.
	 *
	 * @return void
	 */
	private function enable_security_configurations() {
		// Hook to hide the login error message.
		add_filter(
			'login_errors',
			function () {
				return __( 'Invalid username or password', 'design_ict_site' );
			}
		);
		// Hook per nascondere la versione del CMS (tag generator).
		add_filter( 'the_generator', '__return_null' );
		// XML-RPC: disabled unless explicitly enabled via the theme option.
		if ( 'true' !== DIS_OptionsManager::dis_get_option( 'xmlrpc_api_enabled', 'dis_opt_advanced_settings' ) ) {
			add_filter( 'xmlrpc_enabled', '__return_false' );
		}
		// REST API: restricted to authenticated users unless explicitly enabled
		// via the theme option (a full disable would break the block editor/admin).
		if ( 'true' !== DIS_OptionsManager::dis_get_option( 'rest_api_enabled', 'dis_opt_advanced_settings' ) ) {
			add_filter( 'rest_authentication_errors', array( $this, 'restrict_rest_to_authenticated' ) );
		}

		/*
		 * Core WordPress sitemap (/wp-sitemap.xml), controlled by the theme option.
		 * It is published unless the administrator turns it off: the check is written
		 * against the 'false' value on purpose, so that an installation that has never
		 * saved the advanced settings keeps the sitemap, which is the WordPress default.
		 * The theme sitemap at /sitemap-index.xml is served by DIS_NavigationManager and
		 * is not affected by this option.
		 */
		if ( 'false' === DIS_OptionsManager::dis_get_option( 'wp_sitemap_enabled', 'dis_opt_advanced_settings' ) ) {
			add_filter( 'wp_sitemaps_enabled', '__return_false' );
		}

		// Security headers sent on every front-end response.
		add_action( 'send_headers', array( $this, 'send_security_headers' ) );
	}

	/**
	 * Send the security headers the theme is responsible for.
	 *
	 * Only fixed-value headers are sent here, the ones that declare a behaviour
	 * without restricting what the page may load:
	 *
	 * - X-Content-Type-Options stops MIME sniffing. Harmless as long as assets are
	 *   served with the right Content-Type, which was verified for every CSS and JS
	 *   file of the theme.
	 * - X-Frame-Options prevents the site from being framed by another origin. It
	 *   does NOT affect the iframes the site embeds itself, such as the YouTube
	 *   players. SAMEORIGIN rather than DENY, so the site can still frame its own
	 *   pages.
	 * - Referrer-Policy makes explicit what current browsers already do by default.
	 *
	 * Content-Security-Policy is deliberately NOT sent here: the theme still has
	 * inline <script> and <style> blocks and loads an external stylesheet, so a
	 * restrictive policy would break the pages and a permissive one would protect
	 * nothing. It is tracked as a separate issue.
	 *
	 * If the web server already sets these headers, remove this hook instead of
	 * setting them twice: PHP overrides the server value for the same header name.
	 *
	 * @return void
	 */
	public function send_security_headers() {
		if ( is_admin() ) {
			return;
		}

		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	}

	/**
	 * Restrict REST API access to authenticated users.
	 *
	 * Used when the "Enable the REST API" option is off. Authenticated users keep
	 * full access (so the block editor and admin REST calls keep working); anonymous
	 * requests are rejected.
	 *
	 * @param WP_Error|null|true $result Current authentication result.
	 * @return WP_Error|null|true
	 */
	public function restrict_rest_to_authenticated( $result ) {
		if ( ! empty( $result ) ) {
			return $result;
		}
		if ( ! is_user_logged_in() ) {
			return new WP_Error(
				'rest_not_logged_in',
				__( 'The REST API is restricted to authenticated users.', 'design_ict_site' ),
				array( 'status' => rest_authorization_required_code() )
			);
		}
		return $result;
	}

	/**
	 * Setup internationalisation.
	 *
	 * @return void
	 */
	private function setup_internationalisation() {
		add_action( 'init', array( $this, 'configure_languages' ) );
	}
	/**
	 * Ensure the super editor role exists and has the expected capabilities.
	 *
	 * @return void
	 */
	public function add_super_editor() {
		// Recupera il ruolo Editor.
		$base_role = get_role( 'editor' );
		// Controlla se il ruolo Editor esiste.
		if ( $base_role ) {
			// Aggiungi un nuovo ruolo basato sul ruolo Editor, se non esiste.
			$new_role = get_role( DIS_SUPER_EDITOR_ROLE_SLUG );
			if ( ! $new_role ) {
				$new_role = add_role( DIS_SUPER_EDITOR_ROLE_SLUG, DIS_SUPER_EDITOR_ROLE_NAME, $base_role->capabilities );
			}
			// Assegna al nuovo ruolo il permesso di lavorare sul tema e sul menu del sito.
			// Abilita la voce: Aspetto/Appearance del backoffice di WP.
			$new_role->add_cap( 'edit_theme_options' );
			// Assegna il permesso di modificare le configurazioni del tema al nuovo ruolo.
			$new_role->add_cap( DIS_EDIT_CONFIG_PERMISSION );
			// Assegna il permesso di modificare le configurazioni del tema all'amministratore del sito.
			$admin_role = get_role( 'administrator' );
			if ( $admin_role ) {
				$admin_role->add_cap( DIS_EDIT_CONFIG_PERMISSION );
			}
		}
	}

	/**
	 * Setup site structure.
	 *
	 * @return void
	 */
	private function setup_site_structure() {
		// Set the default permalink structure once, on activation, then flush
		// rewrite rules on the following init when CPT rules are available.
		add_action( 'after_switch_theme', array( $this, 'configure_permalink' ) );
		add_action( 'init', array( $this, 'maybe_flush_rewrite_rules' ), 99 );
	}

	/**
	 * Hook upload limit filtering.
	 *
	 * @return void
	 */
	private function setup_upload_limits() {
		add_filter( 'wp_handle_upload_prefilter', array( $this, 'configure_upload_limits' ) );
	}

	/**
	 * Hook role setup.
	 *
	 * @return void
	 */
	private function setup_roles() {
		add_action( 'after_switch_theme', array( $this, 'add_super_editor' ) );
	}
}
