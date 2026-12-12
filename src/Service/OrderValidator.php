<?php
declare(strict_types=1);
namespace App\Service;
use App\Repository\DeliveryRepository;
final class OrderValidator
{
 public function __construct(private DeliveryRepository $deliveries){}
 public function validate(array $input):array
 {
  $values=['name'=>trim((string)($input['name']??'')),'email'=>trim((string)($input['email']??'')),'phone'=>trim((string)($input['phone']??'')),'address'=>trim((string)($input['address']??'')),'delivery'=>trim((string)($input['delivery']??''))];$errors=[];
  if($values['name']===''||mbLen($values['name'])>80)$errors['name']='Укажите имя (до 80 символов).';
  if($values['email']==='' && $values['phone']==='')$errors['contact']='Укажите email или телефон.';
  elseif($values['email']!=='' && !filter_var($values['email'],FILTER_VALIDATE_EMAIL))$errors['email']='Введите корректный email.';
  if($values['phone']!==''&&!preg_match('/^[+0-9() .-]{6,24}$/',$values['phone']))$errors['phone']='Укажите корректный телефон.';
  $method=$this->deliveries->find($values['delivery']);
  if($method===null)$errors['delivery']='Выберите доступный способ доставки.';
  elseif($method->id==='courier' && ($values['address']===''||mbLen($values['address'])>180))$errors['address']='Укажите адрес доставки.';
  return ['values'=>$values,'errors'=>$errors];
 }
}
function mbLen(string $value):int { preg_match_all('/./us',$value,$m); return count($m[0]); }
