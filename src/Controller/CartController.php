<?php namespace App\Controller;
use App\Core\View;use App\Service\CartService;
final class CartController{public function __construct(private View $view,private CartService $cart){}public function index():void{$this->view->render('cart',['lines'=>$this->cart->lines(),'total'=>$this->cart->total()]);}public function change(string $action):void{\csrf();$qty=$action==='add'?1:\integer($_POST,'qty');$this->cart->change($action,\integer($_POST,'product_id'),$qty);$_SESSION['cart']=$this->cart->state();$_SESSION['flash']='Корзина обновлена';\redirect('/cart');}}
