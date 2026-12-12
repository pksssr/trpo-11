<?php
declare(strict_types=1);
namespace App\Repository;
use App\Model\Product;
final class ProductRepository
{
    private array $items = [];
    public function __construct(string $file)
    {
        $rows = json_decode((string) file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
        foreach ($rows as $row) { $product = new Product((int)$row['id'], (string)$row['name'], (float)$row['price']); $this->items[$product->id] = $product; }
    }
    public function all(): array { return array_values($this->items); }
    public function find(int $id): ?Product { return $this->items[$id] ?? null; }
}
