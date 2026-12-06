<?php
function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function money(int $v):string{return number_format($v,0,',',' ').' ₽';}
function readJson(string $path):array{if(!is_readable($path))throw new RuntimeException('Dataset missing');return json_decode(file_get_contents($path),true,512,JSON_THROW_ON_ERROR);}
function field(array $source,string $key):string{$v=$source[$key]??'';return is_string($v)?trim($v):'';}
function integer(array $source,string $key):int{$v=filter_var(field($source,$key),FILTER_VALIDATE_INT);return $v===false?0:$v;}
function csrf():void{if(!hash_equals($_SESSION['csrf'],field($_POST,'csrf')))throw new App\Core\HttpError(403,'Обновите страницу и повторите действие.');}
function redirect(string $path,int $status=302):never{header('Location: '.$path,true,$status);exit;}
