<?php

declare(strict_types=1);

/**
 * Подвал лендинга: бренд, ссылки и строка копирайта.
 *
 * @var bool $authed вошёл ли посетитель — тогда ссылки входа и регистрации не нужны
 */

$authed ??= false;

$features = ['Приёмы пищи', 'Справочник продуктов', 'Замеры тела', 'Запасы продуктов', 'Графики', 'Шаблоны', 'Учёт цен'];
?>
<footer class="border-t border-gray-100 bg-gradient-to-b from-gray-50 to-gray-100/50">
	<div class="mx-auto max-w-6xl px-4 py-12">
		<div class="grid grid-cols-1 gap-8 md:grid-cols-3">
			<div>
				<div class="flex items-center gap-2.5">
					<img src="/assets/logo.svg" alt="Welby" class="h-7 w-7">
					<span class="wordmark text-lg">Welby</span>
				</div>
				<p class="mt-3 text-sm text-gray-500">Трекер питания и замеров тела для тех, кто следит за здоровьем.</p>
			</div>
			<div>
				<h4 class="mb-3 text-sm font-semibold text-gray-900">Продукт</h4>
				<ul class="space-y-2 text-sm text-gray-500">
					<li><a href="#features" hx-boost="false" class="hover:text-gray-700">Возможности</a></li>
					<?php if ($authed): ?>
						<li><a href="/now" class="hover:text-gray-700">День</a></li>
					<?php else: ?>
						<li><a href="/register" class="hover:text-gray-700">Регистрация</a></li>
						<li><a href="/login" class="hover:text-gray-700">Вход</a></li>
					<?php endif; ?>
				</ul>
			</div>
			<div>
				<h4 class="mb-3 text-sm font-semibold text-gray-900">Функции</h4>
				<ul class="space-y-2 text-sm text-gray-500">
					<?php foreach ($features as $feature): ?>
						<li><?= $this->e($feature) ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		<div class="mt-10 border-t border-gray-200 pt-6 text-center text-xs text-gray-400">
			&copy; 2026 Welby. Сделано с заботой о здоровье.
		</div>
	</div>
</footer>
