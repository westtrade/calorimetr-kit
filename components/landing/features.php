<?php

declare(strict_types=1);

/**
 * Блок возможностей: семь карточек с иконкой, заголовком и описанием.
 *
 * Цвета вынесены в карту целиком (`bg-blue-50`, `hover:border-blue-200`, …),
 * а не склеиваются из `bg-<?= $color ?>-50`: Tailwind ищет готовые имена
 * классов в исходниках, и склейка дала бы пустые стили.
 *
 * @var list<array{color: string, path: string, title: string, text: string}>|null $features карточки
 */

$palette = [
	'blue' => [
		'card' => 'hover:border-blue-200',
		'icon' => 'bg-blue-50 group-hover:bg-blue-100',
		'stroke' => 'text-blue-600',
	],
	'green' => [
		'card' => 'hover:border-green-200',
		'icon' => 'bg-green-50 group-hover:bg-green-100',
		'stroke' => 'text-green-600',
	],
	'purple' => [
		'card' => 'hover:border-purple-200',
		'icon' => 'bg-purple-50 group-hover:bg-purple-100',
		'stroke' => 'text-purple-600',
	],
	'amber' => [
		'card' => 'hover:border-amber-200',
		'icon' => 'bg-amber-50 group-hover:bg-amber-100',
		'stroke' => 'text-amber-600',
	],
	'red' => [
		'card' => 'hover:border-red-200',
		'icon' => 'bg-red-50 group-hover:bg-red-100',
		'stroke' => 'text-red-500',
	],
	'indigo' => [
		'card' => 'hover:border-indigo-200',
		'icon' => 'bg-indigo-50 group-hover:bg-indigo-100',
		'stroke' => 'text-indigo-600',
	],
	'emerald' => [
		'card' => 'hover:border-emerald-200',
		'icon' => 'bg-emerald-50 group-hover:bg-emerald-100',
		'stroke' => 'text-emerald-600',
	],
];

$features ??= [
	[
		'color' => 'blue',
		'path' => 'M12 6v6m0 0v6m0-6h6m-6 0H6',
		'title' => 'Приёмы пищи',
		'text' => 'Добавляйте продукты с автодополнением из справочника. КБЖУ и стоимость считаются автоматически.',
	],
	[
		'color' => 'green',
		'path' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
		'title' => 'Справочник продуктов',
		'text' => 'Собственная база продуктов с КБЖУ, весом и стоимостью. Сортировка, поиск, составные продукты.',
	],
	[
		'color' => 'purple',
		'path' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
		'title' => 'Замеры тела',
		'text' => '30+ параметров: вес, рост, объёмы, давление, сахар. История и графики для каждого замера.',
	],
	[
		'color' => 'amber',
		'path' => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4',
		'title' => 'Запасы продуктов',
		'text' => 'Учёт запасов дома. Автоматическое списание при добавлении приёма пищи. История операций.',
	],
	[
		'color' => 'red',
		'path' => 'M7 12l3-3 3 3 4-4M8 21l4-4 4 4M4 4h16M4 4v16',
		'title' => 'Графики',
		'text' => 'Визуализация калорийности и замеров на одном графике. Двойные оси для удобства.',
	],
	[
		'color' => 'indigo',
		'path' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
		'title' => 'Шаблоны',
		'text' => 'Сохраняйте любимые приёмы пищи и целые дни как шаблоны. Вставляйте одним кликом.',
	],
	[
		'color' => 'emerald',
		'path' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
		'title' => 'Учёт цен',
		'text' => 'Стоимость каждого продукта, расходы за день и месяц. Анализ затрат на питание.',
	],
];
?>
<section id="features" class="bg-gradient-to-b from-white to-gray-50/50 py-20">
	<div class="mx-auto max-w-6xl px-4">
		<div class="mb-14 text-center">
			<h2 class="mb-3 text-3xl font-bold text-gray-900">Всё что нужно</h2>
			<p class="text-gray-500">Мощные инструменты для контроля питания и здоровья</p>
		</div>
		<div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
			<?php foreach ($features as $feature): ?>
				<?php $tone = $palette[$feature['color']] ?? $palette['blue']; ?>
				<div class="group rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all hover:shadow-md <?= $tone['card'] ?>">
					<div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl transition-colors <?= $tone['icon'] ?>">
						<svg class="h-6 w-6 <?= $tone['stroke'] ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $this->e($feature['path']) ?>" />
						</svg>
					</div>
					<h3 class="mb-2 text-lg font-semibold text-gray-900"><?= $this->e($feature['title']) ?></h3>
					<p class="text-sm leading-relaxed text-gray-500"><?= $this->e($feature['text']) ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
