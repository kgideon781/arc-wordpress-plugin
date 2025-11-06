<?php
/**
 * Fired during plugin activation
 *
 * @link       https://research-nexus.net/
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    AR
 * @subpackage AR/includes
 */
class AR_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		
		# create default pages
		self::create_page_if_not_exists('paper', 'Paper');
		self::create_page_if_not_exists('author', 'Author');
		self::create_page_if_not_exists('institution', 'Institution');
		self::create_page_if_not_exists('sponsor', 'Sponsor');
		self::create_page_if_not_exists('summary', 'Summary');
		self::create_page_if_not_exists('country', 'Country');
		self::create_page_if_not_exists('journal', 'Journal');
		
		# https://developer.wordpress.org/reference/functions/flush_rewrite_rules/
		delete_option('rewrite_rules');
	}

	private static function create_page_if_not_exists($slug, $title) {
		if (!get_page_by_path($slug)) {
			$page_data = array(
				'post_title'    => $title,
				'post_name'     => $slug,
				'post_status'   => 'publish',
				'post_type'     => 'page',
				'post_content'  => '',
			);
			wp_insert_post($page_data);
		}
	}
}
