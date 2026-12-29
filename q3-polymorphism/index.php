<?php
declare(strict_types=1);

// Name: Blemano Frederick Kabu
// Student ID: 22457215
// Question: 3

require_once 'Payments.php';

echo "===== CHECKOUT PAYMENT METHODS =====\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . "\n";
    $totalFees += $payment->getFee(200.00);
}

echo "\nTotal Fees: GHS " . number_format($totalFees, 2) . "\n";

echo "\nTesting Invalid Mobile Money Number:\n";

try {
    new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}
