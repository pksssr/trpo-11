<?php
declare(strict_types=1);
namespace App\Service;
use App\Repository\ProductRepository;
final class CartService
{
    public function __construct(private ProductRepository $products, private array &$state) { $this->state = $this->normalize($state); }
    private function normalize(array $state): array
    {
        $clean=[]; foreach ($state as $id=>$qty) { $id=(int)$id; $qty=filter_var($qty,FILTER_VALIDATE_INT); if ($id>0 && $qty!==false && $qty>0 && $this->products->find($id)) $clean[$id]=min(99,(int)$qty); } return $clean;
    }
    public function add(int $id): void { if (!$this->products->find($id)) throw new \InvalidArgumentException('Товар не найден.'); $this->state[$id]=min(99,($this->state[$id]??0)+1); }
    public function setQuantity(int $id,int $quantity): void { if (!$this->products->find($id)) throw new \InvalidArgumentException('Товар не найден.'); if ($quantity<1 || $quantity>99) throw new \InvalidArgumentException('Количество должно быть от 1 до 99.'); $this->state[$id]=$quantity; }
    public function remove(int $id): void { unset($this->state[$id]); }
    public function clear(): void { $this->state=[]; }
    public function items(): array { $result=[]; foreach($this->state as $id=>$qty){$p=$this->products->find((int)$id);if($p)$result[]=['product'=>$p,'quantity'=>$qty,'lineTotal'=>$p->price*$qty];} return $result; }
    public function total(): float { return array_sum(array_map(static fn($row)=>(float)$row['lineTotal'],$this->items())); }
    public function count(): int { return array_sum($this->state); }
    public function state(): array { return $this->state; }
}
