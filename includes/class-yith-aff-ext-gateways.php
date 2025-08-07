<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class YITH_Aff_Ext_Gateways {

    protected static $_instance = null;

    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        add_filter( 'yith_wcaf_payment_gateways', array( $this, 'register_gateways' ) );
    }

    public function register_gateways( $gateways ) {
        // Include the new gateway class file
        require_once( YITH_AFF_EXT_PLUGIN_PATH . 'gateways/class-bank-cheque-gateway.php' );

        // Add the new gateway to the list of gateways
        $gateways[] = 'bank_cheque';
        
        // Add your other custom gateway here if you have one.
        // For example:
        // require_once( YITH_AFF_EXT_PLUGIN_PATH . 'gateways/class-other-gateway.php' );
        // $gateways[] = 'other_gateway_id';

        return $gateways;
    }
}