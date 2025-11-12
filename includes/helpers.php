<?php
// this file can be included to provide helper functions

if( ! function_exists( 'jut_normalize_user' ) ) {
    /**
     * Normalize user data structure
     * @param array $user
     * @return array
     */
    function jut_normalize_user( $user ) {
        $id = array_key_exists( 'id', $user ) ? intval( $user['id'] ) : 0;
        $name = array_key_exists( 'name', $user ) ? sanitize_text_field( $user['name'] ) : '';
        $email = array_key_exists( 'email', $user ) ? sanitize_email( $user['email'] ) : '';
        $city = array_key_exists( 'city', $user ) ? esc_url_raw( $user['city'] ) : '';

        return [
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'city' => $city,
        ];
    }
}