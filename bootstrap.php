<?php
declare(strict_types=1);
spl_autoload_register(function(string $class):void { if(str_starts_with($class,'App\\')) { $file=__DIR__.'/src/'.str_replace('\\','/',substr($class,4)).'.php'; if(is_file($file)) require $file; }});
require __DIR__.'/src/helpers.php';
$stage=require __DIR__.'/config.php';
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(24));
$view=new App\Core\View(__DIR__.'/views',$stage);
try {
 $repo=new App\Repository\ProductRepository(__DIR__.'/dataset',$stage);
 $home=new App\Controller\HomeController($view, readJson(__DIR__.'/dataset/pages.json'));
 $catalog=new App\Controller\CatalogController($view,$repo,$stage);
 $cart=new App\Service\CartService($repo,$_SESSION['cart']??[]);
 $actions=new App\Controller\CartController($view,$cart);
 $router=new App\Core\Router();
 $router->add('GET','/',[$home,'index']); $router->add('GET','/about',[$home,'about']);
 $router->add('GET','/catalog',[$catalog,'index']); $router->add('GET','/missing',fn()=> $view->error(404,'Страница не найдена'));
 if($stage>=8) $router->add('GET','/product',[$catalog,'show']);
 if($stage>=9){$router->add('GET','/cart',[$actions,'index']);foreach(['add','set','remove'] as $a)$router->add('POST','/cart/'.$a,fn()=> $actions->change($a));}
 if($stage>=10){$checkout=new App\Controller\CheckoutController($view,$cart,new App\Service\OrderService(__DIR__.'/dataset',__DIR__.'/runtime'));$router->add('GET','/checkout',[$checkout,'index']);$router->add('POST','/checkout',[$checkout,'submit']);$router->add('GET','/success',[$checkout,'success']);}
 $router->dispatch($_SERVER['REQUEST_METHOD'],parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH)?:'/');
} catch(App\Core\HttpError $e){$view->error($e->status,$e->getMessage());} catch(Throwable $e){error_log((string)$e);$view->error(500,'Не удалось обработать запрос.');}
