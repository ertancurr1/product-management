<?php

namespace App\Model;

use App\Database\Database;

class Book extends Product
{
    private float $weight; // Weight in KG

    public function __construct(
        string $sku,
        string $name,
        float $price,
        float $weight,
        ?int $id = null
    ) {
        parent::__construct($sku, $name, $price, $id);
        $this->weight = $weight;
    }

    public function getWeight(): float
    {
        return $this->weight;
    }

    public function setWeight(float $weight): void
    {
        $this->weight = $weight;
    }

    public function getSpecificAttribute(): string
    {
        return "Weight: " . $this->weight . "KG";
    }

    public function getType(): string
    {
        return "Book";
    }

    public function save(): bool
    {
        $db = Database::getInstance()->getConnection();

        $sql = "INSERT INTO products (sku, name, price, type, weight) 
                VALUES (:sku, :name, :price, :type, :weight)";

        $stmt = $db->prepare($sql);
        $result = $stmt->execute([
            ':sku' => $this->sku,
            ':name' => $this->name,
            ':price' => $this->price,
            ':type' => 'Book',
            ':weight' => $this->weight
        ]);

        if ($result) {
            $this->id = (int) $db->lastInsertId();
        }

        return $result;
    }
}