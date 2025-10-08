<?php

declare(strict_types=1);

namespace Macademy\Jumpstart\ViewModel;

use Magento\Framework\View\Element\Block\ArgumentInterface;
use Macademy\Jumpstart\Api\ProductRepositoryInterface;
use Macademy\Jumpstart\Api\CategoryRepositoryInterface;

class ProductList implements ArgumentInterface
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
        private CategoryRepositoryInterface $categoryRepository
    ) {}

    /**
     * Get all products
     *
     * @return \Macademy\Jumpstart\Model\Product[]
     */
    public function getProducts(): array
    {
        return $this->productRepository->getList();
    }

    /**
     * Get all categories
     *
     * @return \Macademy\Jumpstart\Api\CategoryInterface[]
     */
    public function getCategories(): array
    {
        return $this->categoryRepository->getList();
    }

    /**
     * Format price with currency symbol
     *
     * @param string $price
     * @return string
     */
    public function formatPrice(string $price): string
    {
        return '$' . number_format((float)$price, 2);
    }
}
