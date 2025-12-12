<?php

namespace App\Model;

abstract class Product
{
    protected ?int $id;
    protected string $sku;
    protected string $name;
    protected float $price;

    public function __construct(
        string $sku,
        string $name,
        float $price,
        ?int $id = null
    ) {
        $this->sku = $sku;
        $this->name = $name;
        $this->price = $price;
        $this->id = $id;
    }

    // ===== GETTERS =====
    
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSku(): string
    {
        return $this->sku;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    // ===== SETTERS =====
    
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setSku(string $sku): void
    {
        $this->sku = $sku;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setPrice(float $price): void
    {
        $this->price = $price;
    }

    // ===== HELPER METHODS =====
    
    public function getFormattedPrice(): string
    {
        return number_format($this->price, 2) . ' $';
    }

    // ===== ABSTRACT METHODS =====
    // Child classes MUST implement these
    
    abstract public function getSpecificAttribute(): string;
    abstract public function getType(): string;
    abstract public function save(): bool;
}