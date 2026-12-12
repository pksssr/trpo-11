<?php
declare(strict_types=1);
namespace App\Model;
final class DeliveryMethod { public function __construct(public readonly string $id,public readonly string $title,public readonly float $price) { if($id===''||$title===''||$price<0)throw new \InvalidArgumentException('Некорректный способ доставки.'); } }
