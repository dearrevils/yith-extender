<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class YITH_Aff_Ext_Admin {
    
    protected static $_instance = null;

    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_submenus' ), 20 );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
    }

    public function add_admin_submenus() {
        add_submenu_page(
            'yith_plugin_panel',
            __( 'Email Settings', 'yith-affiliates-extender' ),
            __( 'Email Settings', 'yith-affiliates-extender' ),
            'manage_options',
            'yith-aff-ext-email-settings',
            array( $this, 'render_settings_page' )
        );
        add_submenu_page(
            'yith_plugin_panel',
            __( 'Email Templates', 'yith-affiliates-extender' ),
            __( 'Email Templates', 'yith-affiliates-extender' ),
            'manage_options',
            'edit.php?post_type=yith_aff_email_tmpl' // <-- CORRECTED LINK
        );
    }
    
    public function register_settings() {
        register_setting( 'yith_aff_ext_emails_group', 'yith_aff_ext_admin_email' );
        register_setting( 'yith_aff_ext_emails_group', 'yith_aff_ext_admin_sender_email' );
        register_setting( 'yith_aff_ext_emails_group', 'yith_aff_ext_user_sender_email' );
        
        register_setting( 'yith_aff_ext_emails_group', 'yith_aff_ext_new_reg_admin_template' );
        register_setting( 'yith_aff_ext_emails_group', 'yith_aff_ext_new_reg_user_template' );
        register_setting( 'yith_aff_ext_emails_group', 'yith_aff_ext_approval_user_template' );
    }

    public function render_settings_page() {
        include_once( YITH_AFF_EXT_PLUGIN_PATH . 'templates/admin/email-settings-page.php' );
    }
}