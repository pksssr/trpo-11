<?php
declare(strict_types=1);
namespace App\Model;
final class Product
{
    public function __construct(public readonly int $id, public readonly string $name, public readonly float $price)
    { if ($id < 1 || trim($name) === '' || $price < 0) throw new \InvalidArgumentException('Некорректный товар.'); }
    public function formattedPrice(): string { return number_format($this->price, 2, ',', ' ') . ' ₽'; }
}
