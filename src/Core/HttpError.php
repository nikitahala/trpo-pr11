<?php namespace App\Core;
final class HttpError extends \RuntimeException{public function __construct(public readonly int $status,string $message){parent::__construct($message);}}
