<?php

declare(strict_types=1);

/**
 * Кнопки входа через внешние сервисы (Google, Яндекс, …).
 *
 * Список приходит из `\Calorimetr\KitData::get('oauth.providers')`: у проекта
 * это провайдеры, для которых заданы ключи, у кита — демонстрационная пара,
 * чтобы кнопки было видно. Ссылка ведёт на `/auth/<provider>`, оттуда —
 * на экран согласия провайдера.
 *
 * `hx-boost="false"` обязателен: на страницах с htmx буст попытался бы
 * забрать чужой редирект через XHR и упёрся бы в CORS.
 *
 * @var string $redirect куда вернуться после входа (локальный путь)
 */

$redirect ??= '/now';
$providers = (array) \Calorimetr\KitData::get('oauth.providers');
?>
<?php if ($providers !== []): ?>
	<div class="space-y-2">
		<?php foreach ($providers as $key => $provider): ?>
			<a href="/auth/<?= $this->e($key) ?>?redirect=<?= $this->e(rawurlencode((string) $redirect)) ?>"
				hx-boost="false"
				class="flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
				<span class="flex h-5 w-5 items-center justify-center rounded-full bg-gray-100 text-[10px] font-bold text-gray-600">
					<?= $this->e(mb_substr($provider['label'], 0, 1)) ?>
				</span>
				Продолжить с <?= $this->e($provider['label']) ?>
			</a>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
