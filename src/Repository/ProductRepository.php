<?php

namespace App\Repository;

use App\Database\Database;
use App\Model\Product;
use App\Model\DVD;
use App\Model\Book;
use App\Model\Furniture;
use PDO;

class ProductRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Get all products from database
     * @return Product[]
     */
    public function getAll(): array
    {
        $sql = "SELECT * FROM products ORDER BY id ASC";
        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();

        $products = [];

        foreach ($rows as $row) {
            $products[] = $this->createProductFromRow($row);
        }

        return $products;
    }

    /**
     * Create the correct Product type from database row
     * Using match expression (PHP 8) - acceptable in factory/repository
     */
    private function createProductFromRow(array $row): Product
    {
        return match($row['type']) {
            'DVD' => new DVD(
                $row['sku'],
                $row['name'],
                (float) $row['price'],
                (int) $row['size'],
                (int) $row['id']
            ),
            'Book' => new Book(
                $row['sku'],
                $row['name'],
                (float) $row['price'],
                (float) $row['weight'],
                (int) $row['id']
            ),
            'Furniture' => new Furniture(
                $row['sku'],
                $row['name'],
                (float) $row['price'],
                (int) $row['height'],
                (int) $row['width'],
                (int) $row['length'],
                (int) $row['id']
            ),
            default => throw new \Exception("Unknown product type: " . $row['type'])
        };
    }

    /**
     * Check if SKU already exists
     */
    public function skuExists(string $sku): bool
    {
        $sql = "SELECT COUNT(*) FROM products WHERE sku = :sku";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':sku' => $sku]);

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Delete multiple products by IDs
     */
    public function deleteByIds(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }

        // Sanitize IDs - ensure they're integers
        $ids = array_map('intval', $ids);

        // Create placeholders: ?, ?, ?
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $sql = "DELETE FROM products WHERE id IN ($placeholders)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute($ids);
    }

    /**
     * Delete single product by ID
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }

    /**
     * Find product by SKU
     */
    public function findBySku(string $sku): ?Product
    {
        $sql = "SELECT * FROM products WHERE sku = :sku";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':sku' => $sku]);

        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return $this->createProductFromRow($row);
    }
}