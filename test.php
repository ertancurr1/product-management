<?php

require_once 'vendor/autoload.php';

use App\Database\Database;
use App\Model\DVD;
use App\Model\Book;
use App\Model\Furniture;

echo "=== Testing Database Connection ===\n";

try {
    $db = Database::getInstance();
    echo "✓ Database connected!\n\n";
} catch (Exception $e) {
    die("✗ Database connection failed: " . $e->getMessage());
}

echo "=== Testing Product Creation (No DB Save) ===\n";

$dvd = new DVD("DVD001", "The Matrix", 19.99, 4700);
echo "DVD: " . $dvd->getName() . " - " . $dvd->getSpecificAttribute() . "\n";

$book = new Book("BOOK001", "Clean Code", 29.99, 0.5);
echo "Book: " . $book->getName() . " - " . $book->getSpecificAttribute() . "\n";

$furniture = new Furniture("FURN001", "Office Chair", 199.99, 100, 60, 60);
echo "Furniture: " . $furniture->getName() . " - " . $furniture->getSpecificAttribute() . "\n";

echo "\n=== Testing Polymorphism (No if-else!) ===\n";

$products = [$dvd, $book, $furniture];

foreach ($products as $product) {
    echo $product->getType() . ": " . $product->getName() . " | " . $product->getSpecificAttribute() . "\n";
}

echo "\n✓ All tests passed!\n";