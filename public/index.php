<?php

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load Composer autoloader
require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Repository\ProductRepository;
use App\Model\DVD;
use App\Model\Book;
use App\Model\Furniture;

// Get the request URI and method
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Remove base path if accessing from subdirectory
$basePath = '/product-management/public';
$requestUri = str_replace($basePath, '', $requestUri);

// Default to '/' if empty
if (empty($requestUri)) {
    $requestUri = '/';
}

// Initialize repository
$repository = new ProductRepository();

// Simple router
switch ($requestUri) {
    case '/':
        // Product List Page
        $products = $repository->getAll();
        require_once dirname(__DIR__) . '/src/View/product-list.php';
        break;

    case '/add-product':
        if ($requestMethod === 'POST') {
            // Handle form submission
            $errors = [];
            
            // Get form data
            $sku = trim($_POST['sku'] ?? '');
            $name = trim($_POST['name'] ?? '');
            $price = floatval($_POST['price'] ?? 0);
            $type = $_POST['productType'] ?? '';

            // Validate common fields
            if (empty($sku)) {
                $errors[] = "SKU is required";
            } elseif ($repository->skuExists($sku)) {
                $errors[] = "SKU already exists";
            }

            if (empty($name)) {
                $errors[] = "Name is required";
            }

            if ($price <= 0) {
                $errors[] = "Price must be greater than 0";
            }

            if (empty($type)) {
                $errors[] = "Please select a product type";
            }

            // Create product based on type
            $product = null;

            if (empty($errors)) {
                switch ($type) {
                    case 'DVD':
                        $size = intval($_POST['size'] ?? 0);
                        if ($size <= 0) {
                            $errors[] = "Size must be greater than 0";
                        } else {
                            $product = new DVD($sku, $name, $price, $size);
                        }
                        break;

                    case 'Book':
                        $weight = floatval($_POST['weight'] ?? 0);
                        if ($weight <= 0) {
                            $errors[] = "Weight must be greater than 0";
                        } else {
                            $product = new Book($sku, $name, $price, $weight);
                        }
                        break;

                    case 'Furniture':
                        $height = intval($_POST['height'] ?? 0);
                        $width = intval($_POST['width'] ?? 0);
                        $length = intval($_POST['length'] ?? 0);
                        if ($height <= 0 || $width <= 0 || $length <= 0) {
                            $errors[] = "All dimensions must be greater than 0";
                        } else {
                            $product = new Furniture($sku, $name, $price, $height, $width, $length);
                        }
                        break;

                    default:
                        $errors[] = "Invalid product type";
                }
            }

            // Save product if no errors
            if (empty($errors) && $product !== null) {
                if ($product->save()) {
                    header('Location: ' . $basePath . '/');
                    exit;
                } else {
                    $errors[] = "Failed to save product";
                }
            }

            // If errors, show form again with errors
            require_once dirname(__DIR__) . '/src/View/add-product.php';
        } else {
            // Show add product form
            $errors = [];
            require_once dirname(__DIR__) . '/src/View/add-product.php';
        }
        break;

    case '/delete':
        if ($requestMethod === 'POST') {
            $ids = $_POST['ids'] ?? [];
            if (!empty($ids)) {
                $repository->deleteByIds($ids);
            }
            header('Location: ' . $basePath . '/');
            exit;
        }
        break;

    default:
        http_response_code(404);
        echo "Page not found";
        break;
}