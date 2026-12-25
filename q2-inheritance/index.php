<?php
declare(strict_types=1);

// Name: Zephaniah Kwaku Akuffo
// Student ID: 22460437
// Question 2: Inheritance (Campus Shop Products)

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-25'; // fixed so the output is the same every time

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25.5, 'FD-002', '2026-12-01');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2400, 'PH-001', 24, 128);

echo "--- Summaries ---\n";
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

echo "--- Expiry check on $today ---\n";
echo 'Rice expired: ' . ($rice->isExpired($today) ? 'yes' : 'no') . "\n";
echo 'Milk expired: ' . ($milk->isExpired($today) ? 'yes' : 'no') . "\n";

echo "--- Discount ---\n";
printf("Phone price before: GHS %.2f\n", $phone->getPrice());
$phone->applyDiscount(10);
echo "After 10% off: {$phone->getSummary()}\n";
try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "150% off: {$e->getMessage()}\n";
}

echo "--- Inheritance ---\n";
echo "Phone SKU, using getSku() from Product: {$phone->getSku()}\n";
echo 'Phone is a SmartPhone: ' . ($phone instanceof SmartPhone ? 'yes' : 'no') . "\n";
echo 'Phone is an ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'yes' : 'no') . "\n";
echo 'Phone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'Phone is a FoodItem: ' . ($phone instanceof FoodItem ? 'yes' : 'no') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . "\n";
