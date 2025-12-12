<?php

require_once 'vendor/autoload.php';

use App\Database\Database;
use App\Model\DVD;
use App\Model\Book;
use App\Model\Furniture;
use App\Repository\ProductRepository;

echo "=== Testing Database Connection ===\n";

try {
    $db = Database::getInstance();
    echo "✓ Database connected!\n\n";
} catch (Exception $e) {
    die("✗ Database connection failed: " . $e->getMessage());
}

echo "=== Testing Product Creation & Save ===\n";

$dvd = new DVD("DVD-TEST-001", "The Matrix", 19.99, 4700);
if ($dvd->save()) {
    echo "✓ DVD saved with ID: " . $dvd->getId() . "\n";
} else {
    echo "✗ DVD save failed\n";
}

$book = new Book("BOOK-TEST-001", "Clean Code", 29.99, 0.5);
if ($book->save()) {
    echo "✓ Book saved with ID: " . $book->getId() . "\n";
} else {
    echo "✗ Book save failed\n";
}

$furniture = new Furniture("FURN-TEST-001", "Office Chair", 199.99, 100, 60, 60);
if ($furniture->save()) {
    echo "✓ Furniture saved with ID: " . $furniture->getId() . "\n";
} else {
    echo "✗ Furniture save failed\n";
}

echo "\n=== Testing Repository - Fetch All ===\n";

$repository = new ProductRepository();
$products = $repository->getAll();

echo "Found " . count($products) . " products:\n";

foreach ($products as $product) {
    echo "  - [" . $product->getType() . "] " . $product->getSku() . ": " . $product->getName() . " | " . $product->getSpecificAttribute() . "\n";
}

echo "\n=== Testing SKU Exists ===\n";

if ($repository->skuExists("DVD-TEST-001")) {
    echo "✓ SKU 'DVD-TEST-001' exists\n";
}

if (!$repository->skuExists("NONEXISTENT-SKU")) {
    echo "✓ SKU 'NONEXISTENT-SKU' does not exist\n";
}

echo "\n=== Cleaning Up Test Data ===\n";

$repository->deleteByIds([$dvd->getId(), $book->getId(), $furniture->getId()]);
echo "✓ Test products deleted\n";

echo "\n✓ All tests passed!\n";