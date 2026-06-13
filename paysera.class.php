<?php
/**
 * Paysera (WebToPay) Payment Gateway API PHP Wrapper Class
 * 
 * A simple, lightweight PHP library for integrating Paysera payments.
 * 
 * Developed by: WebZeto (webzeto.com) & Shahzad Mirza (shahzadmirza.com)
 * 
 * @author Shahzad Mirza
 * @website https://webzeto.com
 * @portfolio https://shahzadmirza.com
 * @version 1.0.0
 * @license MIT
 */

class PayseraAPI {

    /**
     * Configuration
     */
    private $projectId;
    private $signPassword;
    private $testMode;
    
    /**
     * Request Data Storage
     */
    private $requestData = [];

    /**
     * Constructor
     * 
     * @param array $config Configuration array
     */
    public function __construct($config = []) {
        $this->projectId = isset($config['projectId']) ? $config['projectId'] : '';
        $this->signPassword = isset($config['signPassword']) ? $config['signPassword'] : '';
        $this->testMode = isset($config['testMode']) ? $config['testMode'] : true;
    }
    
    /**
     * Build the Paysera (WebToPay) payment request.
     *
     * Paysera expects every parameter packed into a single URL-safe
     * base64 "data" string, signed with md5(data + sign_password).
     *
     * @param array $params Payment parameters
     * @return array ['data' => string, 'sign' => string]
     */
    public function buildRequest($params) {
        if (empty($this->projectId) || empty($this->signPassword)) {
            throw new Exception('Missing required credentials: projectId and signPassword.');
        }
        
        $data = [
            'projectid'   => $this->projectId,
            'orderid'     => isset($params['orderId']) ? $params['orderId'] : ('ORDER-' . time()),
            'amount'      => isset($params['amount']) ? $this->formatAmount($params['amount']) : '0',
            'currency'    => isset($params['currency']) ? $params['currency'] : 'EUR',
            'accepturl'   => isset($params['acceptUrl']) ? $params['acceptUrl'] : '',
            'cancelurl'   => isset($params['cancelUrl']) ? $params['cancelUrl'] : '',
            'callbackurl' => isset($params['callbackUrl']) ? $params['callbackUrl'] : '',
            'version'     => '1.6',
            'lang'        => isset($params['lang']) ? $params['lang'] : 'ENG',
            'test'        => $this->testMode ? '1' : '0'
        ];
        
        // Add payer information
        if (isset($params['payer'])) {
            $data['p_email']     = isset($params['payer']['email']) ? $params['payer']['email'] : '';
            $data['p_firstname'] = isset($params['payer']['firstName']) ? $params['payer']['firstName'] : '';
            $data['p_lastname']  = isset($params['payer']['lastName']) ? $params['payer']['lastName'] : '';
            $data['p_city']      = isset($params['payer']['city']) ? $params['payer']['city'] : '';
            $data['p_countrycode'] = isset($params['payer']['country']) ? $params['payer']['country'] : '';
        }
        
        // Add payment method if specified
        if (isset($params['payment'])) {
            $data['payment'] = $params['payment'];
        }
        
        // Add order description
        if (isset($params['orderDescription'])) {
            $data['paytext'] = $params['orderDescription'];
        }
        
        // Remove empty values to keep the request clean
        $data = array_filter($data, function ($value) {
            return $value !== '' && $value !== null;
        });
        
        $encoded = $this->safeBase64Encode(http_build_query($data, '', '&'));
        
        $this->requestData = [
            'data' => $encoded,
            'sign' => md5($encoded . $this->signPassword)
        ];
        
        return $this->requestData;
    }
    
    /**
     * Generate the redirect URL the customer should be sent to.
     */
    public function getPaymentUrl() {
        if (empty($this->requestData)) {
            throw new Exception('Call buildRequest() before getPaymentUrl().');
        }
        
        return 'https://www.paysera.com/pay/?' . http_build_query($this->requestData);
    }
    
    /**
     * URL-safe base64 encode (Paysera replaces "+" with "-" and "/" with "_").
     */
    private function safeBase64Encode($text) {
        return strtr(base64_encode($text), ['+' => '-', '/' => '_']);
    }
    
    /**
     * URL-safe base64 decode.
     */
    private function safeBase64Decode($text) {
        return base64_decode(strtr($text, ['-' => '+', '_' => '/']));
    }
    
    /**
     * Verify a Paysera callback using the SS1 (md5) signature.
     *
     * @param array $request The raw callback request ($_GET / $_REQUEST)
     * @return bool
     */
    public function verifyCallback($request) {
        if (!isset($request['data']) || !isset($request['ss1'])) {
            return false;
        }
        
        $expectedSs1 = md5($request['data'] . $this->signPassword);
        
        return hash_equals($expectedSs1, (string)$request['ss1']);
    }
    
    /**
     * Get payment methods
     */
    public function getPaymentMethods($currency = 'EUR', $amount = 0) {
        $url = 'https://www.paysera.com/new/payment/methods/' . $this->projectId . '/currency/' . $currency . '/amount/' . $this->formatAmount($amount);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($curlError) {
            throw new Exception('cURL Error: ' . $curlError);
        }
        
        return json_decode($response, true);
    }
    
    /**
     * Format amount to cents
     */
    private function formatAmount($amount) {
        return number_format((float)$amount * 100, 0, '', '');
    }
    
    /**
     * Parse callback data
     */
    public function parseCallback($request) {
        if (!$this->verifyCallback($request)) {
            throw new Exception('Invalid callback signature');
        }
        
        parse_str($this->safeBase64Decode($request['data']), $data);
        
        return [
            'projectId'     => isset($data['projectid']) ? $data['projectid'] : '',
            'orderId'       => isset($data['orderid']) ? $data['orderid'] : '',
            'requestId'     => isset($data['requestid']) ? $data['requestid'] : '',
            'amount'        => isset($data['amount']) ? ($data['amount'] / 100) : 0,
            'currency'      => isset($data['currency']) ? $data['currency'] : '',
            'status'        => isset($data['status']) ? $data['status'] : '',
            'payment'       => isset($data['payment']) ? $data['payment'] : '',
            'payerEmail'    => isset($data['p_email']) ? $data['p_email'] : '',
            'rawData'       => $data
        ];
    }
    
    /**
     * Confirm callback
     */
    public function confirmCallback() {
        echo 'OK';
        exit;
    }
}
?>
