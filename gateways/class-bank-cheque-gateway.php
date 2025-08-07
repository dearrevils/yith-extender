<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( class_exists( 'YITH_WCAF_Abstract_Gateway' ) ) {
    class YITH_WCAF_Bank_Cheque_Gateway extends YITH_WCAF_Abstract_Gateway {
        public function __construct() {
            $this->id   = 'bank_cheque';
            $this->name = _x( 'Bank Cheque', '[ADMIN] Gateway name', 'yith-woocommerce-affiliates' );
            parent::__construct();
        }

        protected function init_fields() {
            $this->fields = array(
                'payee_legal_name'  => array(
                    'label'   => _x( 'Payee Legal Name', '[ADMIN] Bank Cheque gateway affiliate settings.', 'yith-woocommerce-affiliates' ),
                    'type'    => 'text',
                    'desc'    => _x( 'Enter the full legal name of the payee.', '[ADMIN] Bank Cheque gateway affiliate settings.', 'yith-woocommerce-affiliates' ),
                    'default' => '',
                ),
                'date_of_cheque_issue'  => array(
                    'label'   => _x( 'Date of Cheque Issue', '[ADMIN] Bank Cheque gateway affiliate settings.', 'yith-woocommerce-affiliates' ),
                    'type'    => 'text',
                    'class'   => 'datepicker',
                    'desc'    => _x( 'Enter the date the cheque was issued.', '[ADMIN] Bank Cheque gateway affiliate settings.', 'yith-woocommerce-affiliates' ),
                    'default' => '',
                ),
            );
        }

        public function process_payment( $payment_ids ) {
            if ( is_array( $payment_ids ) ) {
                $payment_id = array_shift( $payment_ids );
            } else {
                $payment_id = (int) $payment_ids;
            }

            $payment = YITH_WCAF_Payment_Factory::get_payment( (int) $payment_id );
            if ( ! $payment ) { return; }

            $payment->add_note( _x( 'Payment marked as paid via Bank Cheque.', '[ADMIN] Payment notes.', 'yith-woocommerce-affiliates' ) );
            $payment->set_status( 'completed' );
            $payment->save();

            return array( 'status' => true, 'messages' => 'Payment sent.' );
        }
    }
}