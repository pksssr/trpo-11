<?php
declare(strict_types=1);
namespace App\Repository;
use App\Model\OrderData;
final class OrderRepository
{
 public function __construct(private string $file){}
 public function save(OrderData $order):string
 {
  $orders=[];if(is_file($this->file)){$orders=json_decode((string)file_get_contents($this->file),true,flags:JSON_THROW_ON_ERROR);if(!is_array($orders))throw new \RuntimeException('Некорректный файл заказов.');}
  $id='ORD-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
  $orders[]=['id'=>$id,'created_at'=>date(DATE_ATOM),'customer'=>['name'=>$order->name,'email'=>$order->email,'phone'=>$order->phone],'delivery_id'=>$order->deliveryId,'items'=>$order->items,'total'=>$order->total];
  $json=json_encode($orders,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);$tmp=$this->file.'.tmp';if(file_put_contents($tmp,$json,LOCK_EX)===false||!rename($tmp,$this->file)){@unlink($tmp);throw new \RuntimeException('Не удалось сохранить заказ.');}return $id;
 }
 public function find(string $id):?array {if(!is_file($this->file))return null;$rows=json_decode((string)file_get_contents($this->file),true,flags:JSON_THROW_ON_ERROR);foreach($rows as $row)if(($row['id']??'')===$id)return $row;return null;}
}
