<?php
declare(strict_types=1);
namespace App\Controller;
use App\Repository\DeliveryRepository;use App\Repository\OrderRepository;use App\Service\CartService;use App\Service\OrderValidator;use App\Model\OrderData;
final class CheckoutController
{
 public function __construct(private CartService $cart,private DeliveryRepository $deliveries,private OrderRepository $orders,private OrderValidator $validator){}
 public function form():void { \render('checkout',['deliveries'=>$this->deliveries->all(),'errors'=>[],'old'=>[],'count'=>$this->cart->count()]); }
 public function submit():void
 {
  $check=$this->validator->validate($_POST);$errors=$check['errors'];$old=$check['values'];if($this->cart->items()===[])$errors['cart']='Корзина пуста.';
  if($errors!==[]){http_response_code(422);\render('checkout',['deliveries'=>$this->deliveries->all(),'errors'=>$errors,'old'=>$old,'count'=>$this->cart->count()]);return;}
  $method=$this->deliveries->find($old['delivery']);$items=[];foreach($this->cart->items() as $row)$items[]=['product_id'=>$row['product']->id,'name'=>$row['product']->name,'quantity'=>$row['quantity'],'unit_price'=>$row['product']->price,'line_total'=>$row['lineTotal']];
  $total=$this->cart->total()+$method->price;$dto=new OrderData($old['name'],$old['email'],$old['phone'],$old['address'],$method->id,$items,$total);$id=$this->orders->save($dto);$this->cart->clear();$_SESSION['last_order']=$id;\redirect('/checkout/success');
 }
 public function success():void { $id=(string)($_SESSION['last_order']??'');$order=$id!==''?$this->orders->find($id):null;\render('success',['order'=>$order,'count'=>$this->cart->count()]); }
}
