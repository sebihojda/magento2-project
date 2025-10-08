<?php

declare(strict_types=1);

namespace Macademy\Jumpstart\Api;

interface CategoryRepositoryInterface
{
    /**
     * Get all categories from CSV
     *
     * @return CategoryInterface[]
     */
    public function getList(): array;

    /**
     * Get category by ID
     *
     * @param int $categoryId
     * @return CategoryInterface|null
     */
    public function getById(int $categoryId): ?CategoryInterface;
}
