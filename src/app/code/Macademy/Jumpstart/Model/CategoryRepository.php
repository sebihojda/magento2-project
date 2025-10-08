<?php

declare(strict_types=1);

namespace Macademy\Jumpstart\Model;

use Macademy\Jumpstart\Api\CategoryRepositoryInterface;
use Macademy\Jumpstart\Api\CategoryInterface;
use Magento\Framework\Module\Dir;
use Magento\Framework\Filesystem\Driver\File;

class CategoryRepository implements CategoryRepositoryInterface
{
    private array $categories = [];

    public function __construct(
        private Dir $moduleDir,
        private File $file,
        //private CategoryFactory $categoryFactory
    ) {
        $this->loadCategories();
    }

    /**
     * Load categories from CSV file
     */
    private function loadCategories(): void
    {
        $csvPath = $this->moduleDir->getDir('Macademy_Jumpstart') . '/files/categories.csv';

        if (!$this->file->isExists($csvPath)) {
            return;
        }

        $csvFile = fopen($csvPath, 'r');
        $headers = fgetcsv($csvFile); // Skip header row

        while (($row = fgetcsv($csvFile)) !== false) {
            $category = new Category()/*$this->categoryFactory->create()*/;
            $category->setId((int)$row[0]);
            $category->setName($row[1]);

            $this->categories[$row[0]] = $category;
        }

        fclose($csvFile);
    }

    /**
     * @inheritDoc
     */
    public function getList(): array
    {
        return array_values($this->categories);
    }

    /**
     * @inheritDoc
     */
    public function getById(int $categoryId): ?CategoryInterface
    {
        return $this->categories[$categoryId] ?? null;
    }
}
