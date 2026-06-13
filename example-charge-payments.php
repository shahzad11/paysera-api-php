<?php
/**
 * Paysera API - Example Usage
 */

require_once 'paysera.class.php';

// ==================== EXAMPLE 1: Create Payment ====================
try {
    echo "=== Example 1: Create Payment Request ===\n\n";
    
    $config = [
        'projectId'     => 'your_project_id_here',
        'signPassword'  => 'your_sign_password_here',
        'testMode'      => true
    ];
    
    $paysera = new PayseraAPI($config);
    
    $orderId = 'ORDER-' . time();
    $request = $paysera->buildRequest([
        'orderId'         => $orderId,
        'amount'          => '149.99',
        'currency'        => 'EUR',
        'acceptUrl'       => 'https://yoursite.com/payment/success',
        'cancelUrl'       => 'https://yoursite.com/payment/cancel',
        'callbackUrl'     => 'https://yoursite.com/payment/callback',
        'lang'            => 'ENG',
        'orderDescription'=> 'Premium Subscription - 1 Year',
        'payer'           => [
            'email'     => 'customer@example.com',
            'firstName' => 'John',
            'lastName'  => 'Doe',
            'city'      => 'Vilnius',
            'country'   => 'LT'
        ]
    ]);
    
    echo "✓ Payment Request Built\n";
    echo "  Order ID: " . $orderId . "\n";
    echo "  Encoded data: " . $request['data'] . "\n";
    echo "  Signature: " . $request['sign'] . "\n\n";
    
    $paymentUrl = $paysera->getPaymentUrl();
    echo "  → Payment URL: " . $paymentUrl . "\n\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 2: Handle Callback ====================
echo "=== Example 2: Handle Callback ===\n\n";

$config = [
    'projectId'     => 'your_project_id_here',
    'signPassword'  => 'your_sign_password_here',
    'testMode'      => false
];

$paysera = new PayseraAPI($config);

// Simulated callback data (in production, this would be $_GET)
$callbackData = [
    'projectid' => 'your_project_id_here',
    'orderid'   => 'ORDER-12345',
    'requestid' => 'REQ-987654321',
    'amount'    => '14999',  // In cents
    'currency'  => 'EUR',
    'status'    => '1',      // 1 = confirmed
    'payment'   => 'card',
    'p_email'   => 'customer@example.com',
    'ss1'       => 'generated_signature_here'
];

try {
    // In production:
    // $paymentData = $paysera->parseCallback($_GET);
    
    // For demo, just show structure:
    echo "Callback Data Structure:\n";
    echo "  Project ID: " . $callbackData['projectid'] . "\n";
    echo "  Order ID: " . $callbackData['orderid'] . "\n";
    echo "  Amount: " . ($callbackData['amount'] / 100) . " " . $callbackData['currency'] . "\n";
    echo "  Status: " . $callbackData['status'] . " (1 = confirmed)\n";
    echo "  Payment Method: " . $callbackData['payment'] . "\n";
    echo "\n  Note: Use parseCallback(\$_GET) to verify signature\n";
    echo "  After processing, call confirmCallback() to send 'OK'\n\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 3: Specific Payment Method ====================
try {
    echo "=== Example 3: Request Specific Payment Method ===\n\n";
    
    $config = [
        'projectId'     => 'your_project_id_here',
        'signPassword'  => 'your_sign_password_here',
        'testMode'      => true
    ];
    
    $paysera = new PayseraAPI($config);
    
    $request = $paysera->buildRequest([
        'orderId'         => 'ORDER-CARD-' . time(),
        'amount'          => '99.99',
        'currency'        => 'EUR',
        'acceptUrl'       => 'https://yoursite.com/success',
        'cancelUrl'       => 'https://yoursite.com/cancel',
        'callbackUrl'     => 'https://yoursite.com/callback',
        'payment'         => 'card',  // Request card payment specifically
        'payer'           => [
            'email'     => 'customer@example.com',
            'firstName' => 'Jane',
            'lastName'  => 'Smith'
        ]
    ]);
    
    echo "✓ Card Payment Request Built\n";
    echo "  Payment Method: card\n";
    echo "  → Redirect URL: " . $paysera->getPaymentUrl() . "\n\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 4: Multi-Currency ====================
try {
    echo "=== Example 4: Different Currencies ===\n\n";
    
    $currencies = ['EUR', 'USD', 'GBP', 'PLN'];
    
    $config = [
        'projectId'     => 'your_project_id_here',
        'signPassword'  => 'your_sign_password_here',
        'testMode'      => true
    ];
    
    foreach ($currencies as $currency) {
        $paysera = new PayseraAPI($config);
        
        $orderId = 'ORDER-' . $currency . '-' . time();
        $request = $paysera->buildRequest([
            'orderId'   => $orderId,
            'amount'    => '100.00',
            'currency'  => $currency,
            'acceptUrl' => 'https://yoursite.com/success',
            'cancelUrl' => 'https://yoursite.com/cancel',
            'callbackUrl'=> 'https://yoursite.com/callback'
        ]);
        
        echo "  $currency: Order " . $orderId . "\n";
    }
    
    echo "\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

echo "=== End of Examples ===\n";
?>
