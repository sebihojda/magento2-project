<?php

declare(strict_types=1);

namespace Macademy\Jumpstart\Model;

use Macademy\Jumpstart\Api\CategoryInterface;

class Product
{
    public function __construct(
        private int $id = 0,
        private ?CategoryInterface $category = null,
        private string $name = '',
        private string $price = '',
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getCategoryName(): string
    {
        return $this->category?->getName() ?? '';
    }

    public function getCategory(): ?CategoryInterface
    {
        return $this->category;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): string
    {
        return $this->price;
    }

    public function setCategory(CategoryInterface $category): void
    {
        $this->category = $category;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setPrice(string $price): void
    {
        $this->price = $price;
    }
}
