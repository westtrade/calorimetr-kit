# standalone — приёмка самодостаточности

Проект без единого своего шаблона: подключён только `calorimetr-kit`.
Страница `/ui-kit` обязана открыться на демо-каталоге бандла.

    cd tests/standalone
    php -S 127.0.0.1:8090 -t public public/index.php

те же страницы, что проверяет `tests/StandaloneTest.php`:

    /ui-kit              индекс на демо-каталоге
    /ui-kit/tokens       демо-токены
    /ui-kit/meal-card    компонент с Alpine-моделью
    /static/calorimetr-kit/kit.css   собранные стили

Путь `../../` в конфиге считается от его каталога и ведёт из `tests/standalone`
в корень бандла. Фронт-контроллер поднимает `bolt/vendor/autoload.php` из
соседнего ядра, поэтому `composer install` в бандле не нужен.

Порт 8098 занят другим стендом — берите свободный и проверяйте, что сервер
жив: `ss -ltnp | grep <порт>`.
