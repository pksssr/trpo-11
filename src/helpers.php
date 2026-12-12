<?php
declare(strict_types=1);
function e(string|int|float|null $value):string{return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function redirect(string $path):never{header('Location: '.$path,true,302);exit;}
function render(string $view,array $data=[]):void{extract($data,EXTR_SKIP);ob_start();require __DIR__.'/../views/'.$view.'.php';$content=(string)ob_get_clean();require __DIR__.'/../views/layout.php';}
function csrfToken():string{if(empty($_SESSION['_csrf']))$_SESSION['_csrf']=bin2hex(random_bytes(32));return (string)$_SESSION['_csrf'];}
function verifyCsrf():bool{$sent=(string)($_POST['_csrf']??'');return $sent!==''&&hash_equals((string)($_SESSION['_csrf']??''),$sent);}
