<?php

namespace App\Model;

use App\Database\Database;

class Furniture extends Product
{
    private int $height;
    private int $width;
    private int $length;

    public function __construct(
        string $sku,
        string $name,
        float $price,
        int $height,
        int $width,
        int $length,
        ?int $id = null
    ) {
        parent::__construct($sku, $name, $price, $id);
        $this->height = $height;
        $this->width = $width;
        $this->length = $length;
    }

    public function getHeight(): int
    {
        return $this->height;
    }

    public function getWidth(): int
    {
        return $this->width;
    }

    public function getLength(): int
    {
        return $this->length;
    }

    public function setHeight(int $height): void
    {
        $this->height = $height;
    }

    public function setWidth(int $width): void
    {
        $this->width = $width;
    }

    public function setLength(int $length): void
    {
        $this->length = $length;
    }

    public function getSpecificAttribute(): string
    {
        return "Dimension: " . $this->height . "x" . $this->width . "x" . $this->length;
    }

    public function getType(): string
    {
        return "Furniture";
    }

    public function save(): bool
    {
        $db = Database::getInstance()->getConnection();

        $sql = "INSERT INTO products (sku, name, price, type, height, width, length) 
                VALUES (:sku, :name, :price, :type, :height, :width, :length)";

        $stmt = $db->prepare($sql);
        $result = $stmt->execute([
            ':sku' => $this->sku,
            ':name' => $this->name,
            ':price' => $this->price,
            ':type' => 'Furniture',
            ':height' => $this->height,
            ':width' => $this->width,
            ':length' => $this->length
        ]);

        if ($result) {
            $this->id = (int) $db->lastInsertId();
        }

        return $result;
    }
}