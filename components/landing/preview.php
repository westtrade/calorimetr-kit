<?php

declare(strict_types=1);

/**
 * Макет окна приложения для лендинга: три колонки-заглушки.
 *
 * Данные вымышленные и статичные — это картинка, а не выборка из базы:
 * лендинг открывается без сессии, читать чужие дни ему нечего.
 *
 * @var list<array{title: string, text: string}>|null $meals  приёмы пищи в колонке «Сегодня»
 * @var array{label: string, value: string}|null      $totals итог дня
 * @var list<array{label: string, value: string}>|null $measures замеры в колонке «Замеры»
 * @var array{label: string, value: string}|null      $change  строка динамики
 * @var list<int>|null                                $bars    высоты столбиков графика, %
 */

$meals ??= [
	['title' => 'Завтрак · 08:30', 'text' => 'Овсянка, молоко, банан · 420 ккал'],
	['title' => 'Обед · 13:00', 'text' => 'Курица, рис, салат · 580 ккал'],
];

$totals ??= ['label' => 'Итого: 1000 ккал', 'value' => 'Б 65г · Ж 28г · У 120г · 285₽'];

$measures ??= [
	['label' => 'Вес', 'value' => '75.2 кг'],
	['label' => 'Талия', 'value' => '82 см'],
];

$change ??= ['label' => 'Динамика', 'value' => '-1.2 кг'];

$bars ??= [40, 65, 55, 80, 70, 90, 75];

$barColors = [
	'bg-blue-200',
	'bg-blue-300',
	'bg-blue-200',
	'bg-blue-400',
	'bg-blue-300',
	'bg-blue-500',
	'bg-blue-400',
];

$weekdays = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
?>
<section class="bg-gradient-to-b from-gray-50/30 to-white py-20">
	<div class="mx-auto max-w-5xl px-4">
		<div class="mb-14 text-center">
			<h2 class="mb-3 text-3xl font-bold text-gray-900">Удобный интерфейс</h2>
			<p class="text-gray-500">Всё под рукой — от приёмов пищи до графиков</p>
		</div>
		<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xl">
			<div class="flex items-center gap-2 border-b border-gray-100 bg-gray-50 px-4 py-3">
				<div class="h-3 w-3 rounded-full bg-red-400"></div>
				<div class="h-3 w-3 rounded-full bg-yellow-400"></div>
				<div class="h-3 w-3 rounded-full bg-green-400"></div>
				<span class="ml-3 text-xs text-gray-400">welby.app/now</span>
			</div>
			<div class="grid grid-cols-1 divide-y divide-gray-100 lg:grid-cols-3 lg:divide-x">
				<div class="p-6">
					<div class="mb-3 text-xs font-semibold uppercase tracking-wide text-gray-400">Сегодня</div>
					<div class="space-y-3">
						<?php foreach ($meals as $meal): ?>
							<div class="rounded-lg bg-gray-50 p-3">
								<div class="text-sm font-medium text-gray-700"><?= $this->e($meal['title']) ?></div>
								<div class="mt-1 text-xs text-gray-400"><?= $this->e($meal['text']) ?></div>
							</div>
						<?php endforeach; ?>
						<div class="rounded-lg bg-blue-50 p-3">
							<div class="text-sm font-medium text-blue-700"><?= $this->e($totals['label']) ?></div>
							<div class="mt-1 text-xs text-blue-500"><?= $this->e($totals['value']) ?></div>
						</div>
					</div>
				</div>
				<div class="p-6">
					<div class="mb-3 text-xs font-semibold uppercase tracking-wide text-gray-400">Замеры</div>
					<div class="space-y-3">
						<?php foreach ($measures as $measure): ?>
							<div class="flex items-center justify-between rounded-lg bg-gray-50 p-3">
								<span class="text-sm text-gray-700"><?= $this->e($measure['label']) ?></span>
								<span class="text-sm font-semibold text-gray-900"><?= $this->e($measure['value']) ?></span>
							</div>
						<?php endforeach; ?>
						<div class="flex items-center justify-between rounded-lg bg-green-50 p-3">
							<span class="text-sm text-green-700"><?= $this->e($change['label']) ?></span>
							<span class="text-sm font-semibold text-green-600"><?= $this->e($change['value']) ?></span>
						</div>
					</div>
				</div>
				<div class="p-6">
					<div class="mb-3 text-xs font-semibold uppercase tracking-wide text-gray-400">График</div>
					<div class="flex h-32 items-end gap-1">
						<?php foreach ($bars as $index => $height): ?>
							<div class="w-full rounded-t <?= $barColors[$index % count($barColors)] ?>" style="height: <?= (int) $height ?>%"></div>
						<?php endforeach; ?>
					</div>
					<div class="mt-2 flex justify-between text-[10px] text-gray-400">
						<?php foreach ($weekdays as $day): ?>
							<span><?= $day ?></span>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
