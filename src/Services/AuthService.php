<?php
/**
 * AuthService class for handling user registration and authentication.
 *
 * @package ThreeDMed\Services
 */

namespace ThreeDMed\Services;

use ThreeDMed\Config\Pages;

class AuthService {

	/**
	 * Authenticates a user with the provided credentials.
	 *
	 * @param string $email User's email address.
	 * @param string $password User's password.
	 * @param bool $remember Whether to remember the user for future logins.
	 * @return array Result of the authentication process.
	 */
	public function authenticate( $email, $password, $remember = false ) {

		$credentials = array(
			'user_login'    => $email,
			'user_password' => $password,
			'remember'      => $remember,
		);

		$user = \wp_signon( $credentials, \is_ssl() );

		if ( \is_wp_error( $user ) ) {
			return array(
				'success' => false,
				'errors'  => array( 'general' => \__( 'Invalid email or password.', 'threedmed' ) ),
			);
		}

		return array(
			'success'      => true,
			'redirect_url' => $this->get_redirect_url( $user ),
		);
	}

	/**
	 * Gets the redirect URL based on the user's role.
	 *
	 * @param \WP_User $user The user object.
	 * @return string The redirect URL.
	 */
	private function get_redirect_url( $user ) {
		$roles = $user->roles[0] ?? '';

		switch ( $roles ) {
			case 'administrator':
				return \admin_url();
			case '3dmed_admin':
				return \home_url( '' );
			case '3dmed_stranka':
				return Pages::get_page_url( Pages::MY_ACCOUNT );
			default:
				return \home_url();
		}
	}
}
