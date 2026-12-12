<?php
declare(strict_types=1);
namespace App\Controller;
use App\Repository\ProductRepository;use App\Service\CartService;
final class CatalogController {public function __construct(private ProductRepository $products,private CartService $cart){} public function index():void{\render('catalog',['products'=>$this->products->all(),'count'=>$this->cart->count()]);}}
