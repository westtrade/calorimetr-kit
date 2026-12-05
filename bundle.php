<?php

declare(strict_types=1);

/**
 * Бандл кита: плейграунд компонентов.
 *
 * Бандл приносит и движок, и образцы: демо-каталог, демо-токены и копию
 * компонентов лежат в нём, поэтому `/ui-kit` открывается в любом Bolt-проекте
 * сразу после подключения. Проекту, у которого есть свои компоненты, достаточно
 * назвать свой файл каталога в `config.php` — настройки `catalog` и `tokens`
 * заменяют демо-данные, а `layout` вставляет страницы в оформление проекта.
 *
 * Движок добавляет страницы `<path>` и `<path>/<name>`, где `<path>` —
 * настройка `path` (по умолчанию `ui-kit`).
 */

use Bolt\Core\Application;
use Bolt\Core\Bundle\BundleBootInterface;
use Bolt\Core\Bundle\BundleConfigInterface;
use Bolt\Core\Bundle\BundleInterface;
use Bolt\Core\Routing\Route;
use Calorimetr\Kit;

return new class implements BundleInterface, BundleBootInterface, BundleConfigInterface {
	public function name(): string
	{
		return 'calorimetr-kit';
	}

	public function boot(Application $app): void
	{
		require_once __DIR__ . '/src/Kit.php';
		require_once __DIR__ . '/src/KitDate.php';
		require_once __DIR__ . '/src/KitMath.php';
		require_once __DIR__ . '/src/KitData.php';
		require_once __DIR__ . '/support/kit.php';

		Kit::configure($app->bundles()->get('calorimetr-kit')->configValues(), $app->basePath());

		$path = trim((string) Kit::config('path', 'ui-kit'), '/');

		if ($path === '') {
			return;
		}

		$app->router()->add(new Route($path, bundle: 'calorimetr-kit', dir: 'kit/index', name: 'calorimetr-kit', methods: ['GET', 'POST']));
		$app->router()->add(new Route($path . '/<str:name>', bundle: 'calorimetr-kit', dir: 'kit/show', name: 'calorimetr-kit-show', methods: ['GET', 'POST']));
	}

	/**
	 * @return array<string, array<string, mixed>>
	 */
	public function configSchema(): array
	{
		return [
			'path' => [
				'type' => 'string',
				'default' => 'ui-kit',
				'description' => 'Адрес плейграунда без слэшей: `ui-kit` открывает `/ui-kit`.',
			],
			'catalog' => [
				'type' => 'string',
				'default' => '',
				'description' => 'Файл каталога от корня проекта, например `bundles/welby/data/ui-kit.php`; пусто — демо-каталог бандла.',
			],
			'tokens' => [
				'type' => 'string',
				'default' => '',
				'description' => 'Файл токенов оформления для страницы «Токены»; пусто — демо-токены бандла.',
			],
			'layout' => [
				'type' => 'string',
				'default' => '',
				'description' => 'Макет страниц кита; пусто — макет бандла `calorimetr-kit://layouts/base`.',
			],
			'title' => [
				'type' => 'string',
				'default' => 'UI-кит',
				'description' => 'Заголовок каталога, если каталог его не задал.',
			],
		];
	}
};