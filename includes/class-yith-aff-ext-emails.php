<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class YITH_Aff_Ext_Emails {

    protected static $_instance = null;

    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        add_action( 'yith_wcaf_new_affiliate_registration', array( $this, 'send_new_registration_emails' ), 10, 2 );
        add_action( 'yith_wcaf_affiliate_enabled', array( $this, 'send_approval_email' ), 10, 2 );
    }

    public function send_new_registration_emails( $affiliate_id, $affiliate ) {
        $user = $affiliate->get_user();
        
        // Send to admin
        $this->send_email( 'new_registration_admin', get_option('yith_aff_ext_admin_email', get_option('admin_email')), $user );
        
        // Send to user
        $this->send_email( 'new_registration_user', $user->user_email, $user );
    }
    
    public function send_approval_email( $affiliate_id, $affiliate ) {
        $user = $affiliate->get_user();
        $this->send_email( 'approval_user', $user->user_email, $user );
    }
    
    private function send_email( $template_type, $recipient, $user_obj ) {
        $template_id = get_option( 'yith_aff_ext_' . str_replace('-', '_', $template_type) . '_template' );

        if ( ! $template_id ) return;

        $template = get_post( $template_id );
        if ( ! $template ) return;

        $subject = $this->replace_shortcodes( $template->post_title, $user_obj );
        $body    = $this->replace_shortcodes( apply_filters( 'the_content', $template->post_content ), $user_obj );

        $headers = array('Content-Type: text/html; charset=UTF-8');
        
        if ( strpos($template_type, 'admin') !== false ) {
             $sender_email = get_option('yith_aff_ext_admin_sender_email', 'noreply@' . parse_url(home_url(), PHP_URL_HOST));
        } else {
             $sender_email = get_option('yith_aff_ext_user_sender_email', 'notification@' . parse_url(home_url(), PHP_URL_HOST));
        }
        
        // Use the site name as the "From" name
        $site_name = get_bloginfo('name');
        $headers[] = "From: {$site_name} <{$sender_email}>";

        wp_mail( $recipient, $subject, $body, $headers );
    }
    
    private function replace_shortcodes( $content, $user ) {
        $shortcodes = array(
            '{user_name}'  => $user->user_login,
            '{user_email}' => $user->user_email,
            '{first_name}' => $user->first_name,
            '{last_name}'  => $user->last_name,
            '{roles}'      => implode( ', ', $user->roles ),
            '{site_name}'  => get_bloginfo('name'),
        );

        foreach ( $shortcodes as $code => $value ) {
            $content = str_replace( $code, $value, $content );
        }

        return $content;
    }
}