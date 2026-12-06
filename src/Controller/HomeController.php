<?php namespace App\Controller;
use App\Core\View;
final class HomeController{public function __construct(private View $view,private array $pages){}public function index():void{$this->view->render('home',['page'=>$this->pages]);}public function about():void{$this->view->render('about',['page'=>$this->pages]);}}
