<?php

declare(strict_types=1);

namespace Macademy\Jumpstart\Model;

use Macademy\Jumpstart\Api\ProductRepositoryInterface;
use Macademy\Jumpstart\Api\CategoryRepositoryInterface;
//use Magento\Catalog\Model\ProductFactory;
use Magento\Framework\Module\Dir;
use Magento\Framework\Filesystem\Driver\File;

class ProductRepository implements ProductRepositoryInterface
{
    private array $products = [];

    public function __construct(
        private Dir $moduleDir,
        private File $file,
        private CategoryRepositoryInterface $categoryRepository,
        //private ProductFactory $productFactory
    ) {
        $this->loadProducts();
    }

    /**
     * Load products from CSV file
     */
    private function loadProducts(): void
    {
        $csvPath = $this->moduleDir->getDir('Macademy_Jumpstart') . '/files/products.csv';

        if (!$this->file->isExists($csvPath)) {
            return;
        }

        $csvFile = fopen($csvPath, 'r');
        $headers = fgetcsv($csvFile); // Skip header row

        while (($row = fgetcsv($csvFile)) !== false) {
            $categoryId = (int)$row[3];
            $category = $this->categoryRepository->getById($categoryId);

            if ($category) {
                $product = new Product((int)$row[0], $category, $row[1], $row[2])/*$this->productFactory->create([
                    'category' => $category,
                    'name' => $row[1],
                    'price' => $row[2]
                ])*/;

                $this->products[] = $product;
            }
        }

        fclose($csvFile);
    }

    /**
     * @inheritDoc
     */
    public function getList(): array
    {
        return $this->products;
    }
}
