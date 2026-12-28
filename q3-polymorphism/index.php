<?php
declare(strict_types=1);

// Name: Ernestina Sarpong
// Student ID: 22451011
// Question: 3

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return $method->getName()
        . " | Amount: GHS " . number_format($amount, 2)
        . " | Fee: GHS " . number_format($fee, 2)
        . " | Total: GHS " . number_format($total, 2);
}

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("First National Bank"),
];

echo "CHECKOUT PAYMENTS\n";
$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . "\n";
    $totalFees += $payment->getFee(200.00);
}

echo "Total fees: GHS " . number_format($totalFees, 2) . "\n\n";

try {
    $badPayment = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $error) {
    echo "Invalid mobile money number rejected: " . $error->getMessage() . "\n";
}
