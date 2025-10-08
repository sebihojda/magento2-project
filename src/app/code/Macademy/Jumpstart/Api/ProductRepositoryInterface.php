<?php

declare(strict_types=1);

namespace Macademy\Jumpstart\Api;

use Macademy\Jumpstart\Model\Product;

interface ProductRepositoryInterface
{
    /**
     * Get all products from CSV with their categories
     *
     * @return Product[]
     */
    public function getList(): array;
}
