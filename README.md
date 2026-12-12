# Практическая работа №11 — PHP MVC интернет-магазин: рефакторинг и безопасность

Итоговая учебная версия магазина: каталог, корзина, оформление заказа, JSON-хранилище, namespace `App\`, автозагрузка, централизованный Router, обработка ошибок и CSRF-защита POST-форм. Исходные файлы этой работы находятся в `dataset/`; рабочие файлы приложения — в `data/`.

## Запуск
PHP 8.1+: `php -S 127.0.0.1:8000 -t public public/router.php`, затем http://127.0.0.1:8000.

## Проверки
`php tests/run.php`; синтаксис: `find src public views -name '*.php' -print0 | xargs -0 -n1 php -l`.

## MVC и зависимости
`public/index.php → autoload.php → Router → Controller → Service / Repository → Model → render() → View`.

- `Router` знает HTTP-метод и путь, но не формирует HTML.
- `CatalogController` использует `ProductRepository`.
- `CartController` использует `CartService`, который хранит только ID и количество в session и читает товары через Repository.
- `CheckoutController` использует `OrderValidator`, `DeliveryRepository`, `OrderRepository` и `CartService`.
- Модели не обращаются к `$_GET`, `$_POST`, `$_SESSION`.
- `render()` и `e()` централизованы в `src/helpers.php`.

## Регрессионные проверки
`route_tests.csv`: GET `/`, `/catalog`, `/cart` → 200; GET `/unknown` → 404; POST `/cart/add` → 302. `security_cases.json`: HTML-строка экранируется, отрицательное количество отклоняется, неизвестный ID товара не добавляется. `architecture_checklist.csv` содержит восемь проверяемых требований; соответствие отражено в `docs/architecture.md`.

## Безопасность
Все POST-формы содержат CSRF-токен. Он проверяется через `hash_equals` до dispatch. Неизвестные маршруты дают 404, пользовательские строки проходят `htmlspecialchars`, ошибки не раскрывают трассировку. `.gitignore` исключает секреты и временные файлы.

## Ограничения учебной версии
JSON не заменяет транзакционную БД; нет реальной оплаты, внешней доставки, учётных записей, промышленного логирования, rate limiting и системы управления секретами. Контактные данные заказа хранятся только для демонстрации сценария.

## Версия
`1.0.0` — итоговая версия практической работы №11.
