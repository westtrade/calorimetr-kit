<?php

declare(strict_types=1);

/**
 * Фронт-контроллер приёмки: приложение Bolt без проекта вокруг.
 */

require dirname(__DIR__, 5) . '/bolt/vendor/autoload.php';

$app = Bolt\Core\Application::boot(dirname(__DIR__));

(new Bolt\Core\Http\Kernel($app))->run();
