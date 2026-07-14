<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Midtrans_lib {
    protected $ci;
    protected $server_key;
    protected $is_production;

    public function __construct($params = []) {
        $this->ci =& get_instance();
        
        if (isset($params['server_key'])) {
            $this->server_key = $params['server_key'];
            $this->is_production = $params['is_production'] ?? false;
        } else {
            // Coba ambil dari config file jika ada
            if (file_exists(APPPATH . 'config/midtrans.php')) {
                $this->ci->config->load('midtrans', TRUE);
                $config = $this->ci->config->item('midtrans');
                $this->server_key = $config['server_key'] ?? '';
                $this->is_production = $config['is_production'] ?? false;
            } else {
                $this->server_key = '';
                $this->is_production = false;
            }
        }
    }

    public function get_snap_token($transaction_details, $item_details, $customer_details) {
        $url = $this->is_production ? 'https://app.midtrans.com/snap/v1/transactions' : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
        
        $payload = array(
            'transaction_details' => $transaction_details,
            'item_details' => $item_details,
            'customer_details' => $customer_details,
            'enabled_payments' => array('gopay', 'shopeepay', 'other_qris')
        );

        $options = array(
            'http' => array(
                'header'  => "Authorization: Basic " . base64_encode($this->server_key . ':') . "\r\n" .
                             "Content-Type: application/json\r\n" .
                             "Accept: application/json\r\n",
                'method'  => 'POST',
                'content' => json_encode($payload),
                'ignore_errors' => true // Agar tetap bisa baca response json meski error 400
            )
        );

        $context  = stream_context_create($options);
        $response = @file_get_contents($url, false, $context);

        if ($response === FALSE) {
            return false;
        }

        $res_json = json_decode($response);
        if (isset($res_json->token)) {
            return $res_json->token;
        }

        return false;
    }
}
