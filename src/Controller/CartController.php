<?php
declare(strict_types=1);
namespace App\Controller;
use App\Service\CartService;
final class CartController
{
 public function __construct(private CartService $cart){}
 public function index():void{\render('cart',['items'=>$this->cart->items(),'total'=>$this->cart->total(),'count'=>$this->cart->count()]);}
 public function add():void{$this->cart->add((int)($_POST['product_id']??0));$_SESSION['flash']='Товар добавлен в корзину.';\redirect('/cart');}
 public function update():void{$this->cart->setQuantity((int)($_POST['product_id']??0),(int)($_POST['quantity']??0));$_SESSION['flash']='Количество обновлено.';\redirect('/cart');}
 public function remove():void{$this->cart->remove((int)($_POST['product_id']??0));$_SESSION['flash']='Товар удалён из корзины.';\redirect('/cart');}
}
