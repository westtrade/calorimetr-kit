<?php

declare(strict_types=1);

/**
 * Загрузка для тестов бандла.
 *
 * Пакет не требует установки в проект: бандл подключается из рабочего дерева,
 * а PHPUnit берётся из соседнего ядра (`../bolt/vendor`). Так тесты идут и без
 * `composer install` в этом каталоге.
 */
$autoloads = [
	dirname(__DIR__) . '/vendor/autoload.php',
	dirname(__DIR__, 3) . '/bolt/vendor/autoload.php',
];

foreach ($autoloads as $autoload) {
	if (is_file($autoload)) {
		require $autoload;
		break;
	}
}

// Сессия нужна хелперам форм (CSRF), а системный temp в контейнере бывает
// только для чтения — тогда каждый `csrf_field()` в образце даёт warning.
$sessions = sys_get_temp_dir() . '/calorimetr-kit-tests-sessions';

if (!is_dir($sessions)) {
	mkdir($sessions, 0o777, true);
}

ini_set('session.save_path', $sessions);
