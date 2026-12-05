<?php

declare(strict_types=1);

/**
 * Блок «Как это работает»: три пронумерованных шага.
 *
 * @var list<array{title: string, text: string}> $steps шаги по порядку
 */

$steps ??= [
	['title' => 'Добавьте продукты', 'text' => 'Создайте справочник продуктов с КБЖУ и стоимостью. Или используйте встроенные данные.'],
	['title' => 'Фиксируйте приёмы пищи', 'text' => 'Добавляйте продукты в приёмы пищи. Welby автоматически считает КБЖУ и стоимость.'],
	['title' => 'Отслеживайте прогресс', 'text' => 'Смотрите графики калорийности и замеров тела. Следите за динамикой веса.'],
];
?>
<section class="bg-gray-50 py-20">
	<div class="mx-auto max-w-5xl px-4">
		<div class="mb-14 text-center">
			<h2 class="mb-3 text-3xl font-bold text-gray-900">Как это работает</h2>
			<p class="text-gray-500">Три простых шага к контролю над питанием</p>
		</div>
		<div class="grid grid-cols-1 gap-12 md:grid-cols-3">
			<?php foreach ($steps as $index => $step): ?>
				<div class="text-center">
					<div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-blue-600 text-2xl font-bold text-white"><?= $index + 1 ?></div>
					<h3 class="mb-2 text-lg font-semibold text-gray-900"><?= $this->e($step['title']) ?></h3>
					<p class="text-sm text-gray-500"><?= $this->e($step['text']) ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
