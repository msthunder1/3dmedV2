<?php
/**
 * Page slugs configuration
 *
 * @package ThreeDMed\Config
 */

namespace ThreeDMed\Config;

/**
 * Names of the pages the theem links to, and a helper to build their addresses
 */
class Pages {

	const LOGIN        = 'login';
	const MY_ACCOUNT   = 'my-account';
	const REGISTRATION = 'registration';
	const TERMS        = 'terms-of-use';

	/**
	 * Helper method that returns the full address of the page based on the slug
	 *
	 * @param string $slug The slug of the page
	 * @return string The full URL of the page
	 */
	public static function get_page_url( $slug ) {
		$page = \get_page_by_path( $slug );
		if ( $page ) {
			return \get_permalink( $page->ID );
		}

		return \home_url( '/' . $slug . '/' );
	}
}
