<?php
/**
 * Plugin Name: YITH WooCommerce Affiliates Extender
 * Plugin URI: https://wa.me/8801625966289
 * Description: Extends the YITH WooCommerce Affiliates plugin with custom payment gateways and email templates.
 * Version: 1.1.0
 * Author: Akash sarder
 * Author URI: https://wa.me/8801625966289
 * License: GPLv2
 * Text Domain: yith-affiliates-extender
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

if ( ! class_exists( 'YITH_Affiliates_Extender' ) ) {

    final class YITH_Affiliates_Extender {

        public $version = '1.1.0';
        protected static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }
            return self::$_instance;
        }

        public function __construct() {
            $this->define_constants();
            $this->includes();
            $this->init_hooks();
        }

        private function define_constants() {
            define( 'YITH_AFF_EXT_PLUGIN_FILE', __FILE__ );
            define( 'YITH_AFF_EXT_PLUGIN_PATH', plugin_dir_path( YITH_AFF_EXT_PLUGIN_FILE ) );
            define( 'YITH_AFF_EXT_VERSION', $this->version );
        }

        public function includes() {
            require_once( YITH_AFF_EXT_PLUGIN_PATH . 'includes/class-yith-aff-ext-admin.php' );
            require_once( YITH_AFF_EXT_PLUGIN_PATH . 'includes/class-yith-aff-ext-gateways.php' );
            require_once( YITH_AFF_EXT_PLUGIN_PATH . 'includes/class-yith-aff-ext-email-templates-cpt.php' );
            require_once( YITH_AFF_EXT_PLUGIN_PATH . 'includes/class-yith-aff-ext-emails.php' );
        }

        private function init_hooks() {
            add_action( 'plugins_loaded', array( $this, 'on_plugins_loaded' ), 15 );
        }
        
        public function on_plugins_loaded() {
            if ( class_exists( 'YITH_WCAF' ) ) {
                YITH_Aff_Ext_Admin::instance();
                YITH_Aff_Ext_Gateways::instance();
                YITH_Aff_Ext_Email_Templates_CPT::instance();
                YITH_Aff_Ext_Emails::instance();
            } else {
                add_action( 'admin_notices', array( $this, 'admin_notice_missing_main_plugin' ) );
            }
        }
        
        public function admin_notice_missing_main_plugin() {
            ?>
            <div class="notice notice-warning is-dismissible">
                <p><?php _e( '<strong>YITH WooCommerce Affiliates Extender</strong> requires <strong>YITH WooCommerce Affiliates</strong> to be installed and active.', 'yith-affiliates-extender' ); ?></p>
            </div>
            <?php
        }
    }
}

function YITH_Affiliates_Extender() {
    return YITH_Affiliates_Extender::instance();
}

$GLOBALS['yith_affiliates_extender'] = YITH_Affiliates_Extender();
