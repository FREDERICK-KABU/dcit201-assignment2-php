<?php
declare(strict_types=1);

// Name: Blemano Frederick Kabu
// Student ID: 22457215
// Question: 2

require_once 'Product.php';

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

// Create two food items
$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-01-01");
$food2 = new FoodItem("Fresh Milk", 35.00, "FD-002", "2027-12-30");

// Create an electronic item
$electronic = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);

// Create a smartphone
$phone = new SmartPhone("Samsung Galaxy", 5000.00, "SP-001", 12, 256);

// Display product summaries
echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check expiry dates
echo "\nExpiry Checks:\n";

echo "Rice expired: " .
    ($food1->isExpired("2026-12-29") ? "Yes" : "No") . "\n";

echo "Milk expired: " .
    ($food2->isExpired("2026-12-29") ? "Yes" : "No") . "\n";

// Apply a 10% discount to the smartphone
echo "\nApplying 10% discount to phone:\n";

$phone->applyDiscount(10);

echo $phone->getSummary() . "\n";

// Demonstrate inheritance
echo "\nInheritance Checks:\n";

var_dump($phone instanceof Product);

echo "Parent class: " . get_parent_class($phone) . "\n";

// Demonstrate final method
echo "\nTesting final method:\n";
echo "getSku() is final. PHP prevents subclasses from overriding it.\n";
echo "\nInheritance Checks:\n";
var_dump($phone instanceof Product);

echo "Parent class: " . get_parent_class($phone) . "\n";

echo "\nTesting final method:\n";
echo "getSku() is final. PHP prevents subclasses from overriding it.\n";

?>
```