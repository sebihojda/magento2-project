<?php

declare(strict_types=1);

namespace Macademy\Jumpstart\Api;

interface CategoryInterface
{
    /**
     * Get category ID
     *
     * @return int
     */
    public function getId(): int;

    /**
     * Get category name
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Set category ID
     *
     * @param int $id
     * @return void
     */
    public function setId(int $id): void;

    /**
     * Set category name
     *
     * @param string $name
     * @return void
     */
    public function setName(string $name): void;
}
