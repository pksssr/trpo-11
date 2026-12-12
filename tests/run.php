<?php
declare(strict_types=1);
require __DIR__.'/../autoload.php';require __DIR__.'/../src/helpers.php';
use App\Repository\ProductRepository;use App\Repository\DeliveryRepository;use App\Service\OrderValidator;use App\Service\CartService;
$products=new ProductRepository(__DIR__.'/../data/products.json');$deliveries=new DeliveryRepository(__DIR__.'/../data/delivery_methods.json');$validator=new OrderValidator($deliveries);
$valid=$validator->validate(['name'=>'Иван','email'=>'ivan@example.test','delivery'=>'pickup']);if($valid['errors']!==[])throw new RuntimeException('Корректный заказ не прошёл валидацию.');
$bad=$validator->validate(['name'=>'','email'=>'bad','delivery'=>'unknown']);if($bad['errors']===[])throw new RuntimeException('Некорректный заказ принят.');echo "[OK] Валидация заказа\n";
$state=[];$cart=new CartService($products,$state);try{$cart->add(99999);throw new RuntimeException('Неизвестный товар добавлен.');}catch(InvalidArgumentException){echo "[OK] Неизвестный ID отклонён\n";}
$security=json_decode((string)file_get_contents(__DIR__.'/../data/security_cases.json'),true,flags:JSON_THROW_ON_ERROR);if(e($security[0]['input'])===$security[0]['input'])throw new RuntimeException('HTML не экранирован.');try{$cart->setQuantity(1,-1);throw new RuntimeException('Отрицательное количество принято.');}catch(InvalidArgumentException){echo "[OK] Отрицательное количество отклонено\n";}
$checklist=[];$h=fopen(__DIR__.'/../data/architecture_checklist.csv','rb');$headers=fgetcsv($h,0,';');$headers[0]=preg_replace('/^\xEF\xBB\xBF/','',(string)$headers[0]);while(($row=fgetcsv($h,0,';'))!==false)$checklist[]=array_combine($headers,$row);fclose($h);if(count($checklist)!==8)throw new RuntimeException('Чек-лист архитектуры не загружен.');
$routes=[];$h=fopen(__DIR__.'/../data/route_tests.csv','rb');$headers=fgetcsv($h,0,';');$headers[0]=preg_replace('/^\xEF\xBB\xBF/','',(string)$headers[0]);while(($row=fgetcsv($h,0,';'))!==false)$routes[]=array_combine($headers,$row);fclose($h);if(count($routes)!==5)throw new RuntimeException('Сценарии маршрутов не загружены.');
$entry=(string)file_get_contents(__DIR__.'/../public/index.php');
foreach($routes as $case){$method=(string)$case['method'];$path=(string)$case['path'];if($path==='/unknown'){if((int)$case['expected_status']!==404)throw new RuntimeException('Ожидаемый статус неизвестного маршрута неверен.');continue;}if(!str_contains($entry,"'$method','$path'"))throw new RuntimeException('Не зарегистрирован маршрут '.$method.' '.$path);if($path==='/cart/add'&&(int)$case['expected_status']!==302)throw new RuntimeException('POST /cart/add должен возвращать 302.');}
if(!str_contains((string)file_get_contents(__DIR__.'/../src/helpers.php'),'true,302'))throw new RuntimeException('POST/Redirect/GET должен возвращать 302.');
echo "[OK] Архитектурный чек-лист: ".count($checklist)." пунктов\n[OK] Регрессионные сценарии: ".count($routes)." маршрутов\n[OK] Маршруты соответствуют route_tests.csv\n";
