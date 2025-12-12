<?php

namespace App\Model;

use App\Database\Database;

class DVD extends Product
{
    private int $size; // Size in MB

    public function __construct(
        string $sku,
        string $name,
        float $price,
        int $size,
        ?int $id = null
    ) {
        parent::__construct($sku, $name, $price, $id);
        $this->size = $size;
    }

    // Getter
    public function getSize(): int
    {
        return $this->size;
    }

    // Setter
    public function setSize(int $size): void
    {
        $this->size = $size;
    }

    // Implementing abstract method - POLYMORPHISM!
    public function getSpecificAttribute(): string
    {
        return "Size: " . $this->size . " MB";
    }

    // Implementing abstract method
    public function getType(): string
    {
        return "DVD";
    }

    // Implementing abstract method
    public function save(): bool
    {
        $db = Database::getInstance()->getConnection();

        $sql = "INSERT INTO products (sku, name, price, type, size) 
                VALUES (:sku, :name, :price, :type, :size)";

        $stmt = $db->prepare($sql);
        $result = $stmt->execute([
            ':sku' => $this->sku,
            ':name' => $this->name,
            ':price' => $this->price,
            ':type' => 'DVD',
            ':size' => $this->size
        ]);

        if ($result) {
            $this->id = (int) $db->lastInsertId();
        }

        return $result;
    }
}