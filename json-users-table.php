<?php
/**
 * Plugin Name: JSON Users Table
 * Description: A WordPress plugin that creates a shortcode to display user data from a JSON file in a table format.
 * Version: 1.0.0
 */

if(!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

include_once plugin_dir_path( __FILE__ ) . 'includes/helpers.php';

define( 'JUT_TRANSIENT_KEY', 'json_users_table_data' );
define( 'JUT_TRANSIENT_EXPIRATION', 5 * MINUTE_IN_SECONDS ); // Cache for 5 minutes
/**
 * fetch users from cache or API
 * @return array | WP_Error
 */
function jut_fetch_users() {
  $cached = get_transient( JUT_TRANSIENT_KEY );
  if ( false !== $cached ) {
      return $cached;
  }

  $response - wp_remote_get(
    'https://jsonplaceholder.typicode.com/users',
    [
      'timeout' => 10,
      'headers' => [
        'Accept' => 'application/json',
      ],
    ]
 );

 if( is_wp_error( $response ) ) {
    return new WP_Error( 'api_error', 'Failed to fetch user data.' );
 };

 $code = (int) wp_remote_retrieve_response_code( $response ) ;
 if( $code !== 200 ) {
    return new WP_Error( 'bad_status', 'Unexpected response code: ' . $code );
 };

  $body = wp_remote_retrieve_body( $response );
  $data = json_decode( $body, true );
  set_transient( JUT_TRANSIENT_KEY, $data, JUT_TRANSIENT_EXPIRATION );
  return $data;
}

/**
 * Shortcode handler to display users table
 * @return string
 */
function jut_shortcode_json_users() {
  $result = jut_fetch_users();
  if( is_wp_error( $result ) ) {
    return '<p>Error fetching user data: ' . esc_html( $result->get_error_message() ) . '</p>';
  }

  $users = array_map('jut_normalize_user', $result);

  if( empty( $users ) ) {
    return '<p>No user data available.</p>';
  }

  ob_start();
  ?>
  <div class="overflow-x-auto my-6">
    <table class="min-w-full border border-gray-200 divide-y divide-gray-200">
      <caption class="sr-only">Users</caption>
      <thead>
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">City</th>
        </tr>
      </thead>
      <tbody>
        <?php
        foreach( $users as $user ) {
          ?>
          <tr class="bg-white">
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo esc_html( $user['id'] ); ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo esc_html( $user['name'] ); ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo esc_html( $user['email'] ); ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo esc_html( $user['city'] ); ?></td>
          </tr>
          <?php
        }
        ?>
      </tbody>
    </table>
  </div>
  <?php
  return ob_get_clean();
}
add_shortcode( 'json_users_table', 'jut_shortcode_json_users' );