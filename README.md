# КОНТУР. — практическая работа №11

Самостоятельная версия учебного MVC-магазина. PHP 8.1+, без Composer.

## Запуск
```sh
php -S localhost:8000 -t public
```
Откройте http://localhost:8000.

## Архитектура
`public/index.php → bootstrap → Router → Controller → Repository / Service → View → layout`.
Dataset сохраняется по этапам, в №9 каталог заменяется на четыре товара текущего задания. Сессия хранит id и количество, flash и CSRF. Заказы сохраняются в runtime, который исключён из Git.

Маршруты: `/`, `/catalog`, `/about`, `/missing` (404), неизвестный путь (404). С №8 `/product?id=1`, с №9 `/cart` и POST `/cart/add`, `/cart/set`, `/cart/remove`. С №10 GET/POST `/checkout`, GET `/success`.

GET checkout → Controller → View; POST → CSRF → Validator → OrderData → сохранение → очистка корзины → redirect → подтверждение.

## Проверка
```sh
php tests/check.php
```
Проверка синтаксиса: `find . -name '*.php' -not -path './.git/*' -exec php -l {} \;`.

## Ограничения
Учебный проект, без оплаты, аккаунтов и базы данных. Запись заказов защищена блокировкой, но нет резервирования остатков.
