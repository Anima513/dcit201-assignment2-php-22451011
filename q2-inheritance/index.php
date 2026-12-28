<?php
declare(strict_types=1);

// Name: Ernestina Sarpong
// Student ID: 22451011
// Question: 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-12-01");
$milk = new FoodItem("Fresh Milk", 28.50, "FD-002", "2027-06-30");
$laptop = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);
$phone = new SmartPhone("Smartphone", 3200.00, "EL-002", 12, 256);

echo "CAMPUS SHOP PRODUCTS\n";
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "Jasmine Rice expired: " . ($rice->isExpired("2026-12-28") ? "Yes" : "No") . "\n";
echo "Fresh Milk expired: " . ($milk->isExpired("2026-12-28") ? "Yes" : "No") . "\n\n";

$phone->applyDiscount(10);
echo "Phone after 10% discount:\n";
echo $phone->getSummary() . "\n\n";

echo "SmartPhone is a Product: " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";
