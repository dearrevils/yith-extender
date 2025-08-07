<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class YITH_Aff_Ext_Email_Templates_CPT {

    protected static $_instance = null;

    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        add_action( 'init', array( $this, 'register_cpt' ) );
        add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
        add_action( 'save_post', array( $this, 'save_meta_box_data' ) );
    }

    public function register_cpt() {
        $labels = array(
            'name'               => _x( 'Email Templates', 'post type general name', 'yith-affiliates-extender' ),
            'singular_name'      => _x( 'Email Template', 'post type singular name', 'yith-affiliates-extender' ),
            'menu_name'          => _x( 'Email Templates', 'admin menu', 'yith-affiliates-extender' ),
            'add_new'            => _x( 'Add New', 'email template', 'yith-affiliates-extender' ),
            'add_new_item'       => __( 'Add New Email Template', 'yith-affiliates-extender' ),
            'edit_item'          => __( 'Edit Email Template', 'yith-affiliates-extender' ),
            'new_item'           => __( 'New Email Template', 'yith-affiliates-extender' ),
            'all_items'          => __( 'All Email Templates', 'yith-affiliates-extender' ),
            'view_item'          => __( 'View Email Template', 'yith-affiliates-extender' ),
            'search_items'       => __( 'Search Email Templates', 'yith-affiliates-extender' ),
            'not_found'          => __( 'No email templates found', 'yith-affiliates-extender' ),
            'not_found_in_trash' => __( 'No email templates found in the Trash', 'yith-affiliates-extender' ),
        );
        $args = array(
            'labels'        => $labels,
            'public'        => false,
            'publicly_queryable' => false,
            'show_ui'       => true,
            'show_in_menu'  => false,
            'query_var'     => true,
            'rewrite'       => array( 'slug' => 'email-template' ),
            'capability_type' => 'post',
            'has_archive'   => false,
            'hierarchical'  => false,
            'menu_position' => null,
            'supports'      => array( 'title', 'editor' ),
        );
        register_post_type( 'yith_aff_email_tmpl', $args ); // <-- CORRECTED POST TYPE NAME
    }
    
    public function add_meta_boxes() {
        add_meta_box( 'yith_aff_ext_template_type', __( 'Template Settings', 'yith-affiliates-extender' ), array( $this, 'render_template_type_meta_box' ), 'yith_aff_email_tmpl', 'side', 'high' );
        add_meta_box( 'yith_aff_ext_shortcodes', __( 'Available Shortcodes', 'yith-affiliates-extender' ), array( $this, 'render_shortcodes_meta_box' ), 'yith_aff_email_tmpl', 'side', 'default' );
    }

    public function render_template_type_meta_box( $post ) {
        wp_nonce_field( 'yith_aff_ext_save_meta_box_data', 'yith_aff_ext_meta_box_nonce' );
        $value = get_post_meta( $post->ID, '_template_type', true );
        ?>
        <label for="yith_aff_ext_template_type_field"><?php _e( 'Template Type', 'yith-affiliates-extender' ); ?></label>
        <select name="yith_aff_ext_template_type_field" id="yith_aff_ext_template_type_field" class="widefat">
            <option value=""><?php _e( 'Select a type', 'yith-affiliates-extender' ); ?></option>
            <option value="new_registration_admin" <?php selected( $value, 'new_registration_admin' ); ?>><?php _e( 'New Registration (Admin)', 'yith-affiliates-extender' ); ?></option>
            <option value="new_registration_user" <?php selected( $value, 'new_registration_user' ); ?>><?php _e( 'New Registration (User)', 'yith-affiliates-extender' ); ?></option>
            <option value="approval_user" <?php selected( $value, 'approval_user' ); ?>><?php _e( 'Affiliate Approved (User)', 'yith-affiliates-extender' ); ?></option>
        </select>
        <?php
    }
    
    public function render_shortcodes_meta_box() {
        ?>
        <p><?php _e( 'Use these shortcodes in your email content:', 'yith-affiliates-extender' ); ?></p>
        <ul>
            <li><code>{user_name}</code></li>
            <li><code>{user_email}</code></li>
            <li><code>{first_name}</code></li>
            <li><code>{last_name}</code></li>
            <li><code>{roles}</code></li>
            <li><code>{site_name}</code></li>
        </ul>
        <?php
    }

    public function save_meta_box_data( $post_id ) {
        if ( ! isset( $_POST['yith_aff_ext_meta_box_nonce'] ) ) { return; }
        if ( ! wp_verify_nonce( $_POST['yith_aff_ext_meta_box_nonce'], 'yith_aff_ext_save_meta_box_data' ) ) { return; }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
        if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }

        if ( isset( $_POST['yith_aff_ext_template_type_field'] ) ) {
            update_post_meta( $post_id, '_template_type', sanitize_text_field( $_POST['yith_aff_ext_template_type_field'] ) );
        }
    }
}