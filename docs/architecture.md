# Структура проекта — практика №11

Исходные материалы задания сохранены в `dataset/`. Рабочие данные находятся в `data/` и используются приложением.

`public/index.php` — единая точка входа; `autoload.php` загружает классы `App\`; `Router`, Controllers, Services, Repositories, Models и Views разделены по ответственности; POST защищён CSRF.
