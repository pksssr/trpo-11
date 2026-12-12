<?php
declare(strict_types=1);
namespace App\Repository;
use App\Model\DeliveryMethod;
final class DeliveryRepository { private array $items=[]; public function __construct(string $file){$rows=json_decode((string)file_get_contents($file),true,flags:JSON_THROW_ON_ERROR);foreach($rows as $r){$m=new DeliveryMethod((string)$r['id'],(string)$r['title'],(float)$r['price']);$this->items[$m->id]=$m;}} public function all():array{return array_values($this->items);} public function find(string $id):?DeliveryMethod{return $this->items[$id]??null;} }
