<?php
declare(strict_types=1);

// Name: Zephaniah Kwaku Akuffo
// Student ID: 22460437
// Question 3: Polymorphism (Checkout Payment Methods)

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200;
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4242424242424242'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

echo "--- Checkout ---\n";
$totalFees = 0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}
printf("Total of all fees: GHS %.2f\n", $totalFees);

echo "--- Networks ---\n";
foreach (Network::cases() as $network) {
    echo "{$network->value}\n";
}

echo "--- Invalid mobile money numbers ---\n";
foreach (['12345', '2412345678', '02412345678', '024123456a'] as $phone) {
    try {
        new MobileMoney(Network::Telecel, $phone);
        echo "$phone was accepted\n";
    } catch (InvalidArgumentException $e) {
        echo "$phone rejected: {$e->getMessage()}\n";
    }
}
