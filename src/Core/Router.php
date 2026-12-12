<?php
declare(strict_types=1);
namespace App\Core;
final class Router {private array $routes=[];public function add(string $method,string $path,callable $handler):void{$this->routes[]=[$method,$path,$handler];}public function dispatch(string $method,string $path):void{foreach($this->routes as [$verb,$route,$handler])if($verb===$method&&$route===$path){$handler();return;}http_response_code(404);\render('404',['path'=>$path]);}}
