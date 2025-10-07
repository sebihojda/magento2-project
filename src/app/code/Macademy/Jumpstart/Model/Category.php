<?php

declare(strict_types=1);

namespace Macademy\Jumpstart\Model;

use Macademy\Jumpstart\Api\CategoryInterface;

class Category implements CategoryInterface
{
    protected string $name;

    public function getName(): string
    {
        return 'Category ' . $this->name;
    }
}
