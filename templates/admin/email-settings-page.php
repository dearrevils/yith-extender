<div class="wrap">
    <h1><?php _e( 'Affiliate Email Settings', 'yith-affiliates-extender' ); ?></h1>
    <form method="post" action="options.php">
        <?php
        settings_fields( 'yith_aff_ext_emails_group' );
        do_settings_sections( 'yith_aff_ext_emails_group' );
        
        $email_templates = get_posts(array('post_type' => 'yith_aff_email_template', 'numberposts' => -1));
        
        function get_templates_by_type($templates, $type) {
            $options = array('<option value="">' . __( 'None', 'yith-affiliates-extender' ) . '</option>');
            foreach ($templates as $template) {
                if (get_post_meta($template->ID, '_template_type', true) == $type) {
                    $options[] = '<option value="' . $template->ID . '"' . selected(get_option('yith_aff_ext_' . str_replace('-', '_', $type) . '_template'), $template->ID, false) . '>' . $template->post_title . '</option>';
                }
            }
            return implode('', $options);
        }
        ?>
        <h2><?php _e( 'Sender Options', 'yith-affiliates-extender' ); ?></h2>
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><?php _e( 'Admin Notification Email', 'yith-affiliates-extender' ); ?></th>
                <td><input type="email" name="yith_aff_ext_admin_email" value="<?php echo esc_attr( get_option('yith_aff_ext_admin_email', get_option('admin_email')) ); ?>" class="regular-text" />
                <p class="description"><?php _e( 'The email address to receive admin notifications.', 'yith-affiliates-extender' ); ?></p></td>
            </tr>
            <tr valign="top">
                <th scope="row"><?php _e( 'Admin "From" Email', 'yith-affiliates-extender' ); ?></th>
                <td><input type="email" name="yith_aff_ext_admin_sender_email" value="<?php echo esc_attr( get_option('yith_aff_ext_admin_sender_email', 'noreply@' . parse_url(home_url(), PHP_URL_HOST)) ); ?>" class="regular-text" />
                <p class="description"><?php _e( 'The "From" email address for admin notifications.', 'yith-affiliates-extender' ); ?></p></td>
            </tr>
             <tr valign="top">
                <th scope="row"><?php _e( 'User Notification "From" Email', 'yith-affiliates-extender' ); ?></th>
                <td><input type="email" name="yith_aff_ext_user_sender_email" value="<?php echo esc_attr( get_option('yith_aff_ext_user_sender_email', 'notification@' . parse_url(home_url(), PHP_URL_HOST)) ); ?>" class="regular-text" />
                <p class="description"><?php _e( 'The "From" email address for notifications sent to affiliates.', 'yith-affiliates-extender' ); ?></p></td>
            </tr>
        </table>
        
        <hr/>
        
        <h2><?php _e( 'Email Templates', 'yith-affiliates-extender' ); ?></h2>
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><?php _e( 'New Registration (Admin)', 'yith-affiliates-extender' ); ?></th>
                <td><select name="yith_aff_ext_new_reg_admin_template"><?php echo get_templates_by_type($email_templates, 'new_registration_admin'); ?></select></td>
            </tr>
            <tr valign="top">
                <th scope="row"><?php _e( 'New Registration (User)', 'yith-affiliates-extender' ); ?></th>
                <td><select name="yith_aff_ext_new_reg_user_template"><?php echo get_templates_by_type($email_templates, 'new_registration_user'); ?></select></td>
            </tr>
            <tr valign="top">
                <th scope="row"><?php _e( 'Affiliate Approved (User)', 'yith-affiliates-extender' ); ?></th>
                <td><select name="yith_aff_ext_approval_user_template"><?php echo get_templates_by_type($email_templates, 'approval_user'); ?></select></td>
            </tr>
        </table>
        
        <?php submit_button(); ?>
    </form>
</div>