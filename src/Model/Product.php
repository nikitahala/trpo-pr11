<?php namespace App\Model;
final class Product{public function __construct(public readonly int $id,public readonly string $name,public readonly int $price,public readonly int $categoryId=0,public readonly int $stock=99){if($id<1||$price<0||$stock<0||trim($name)==='')throw new \InvalidArgumentException('Invalid product');}}
