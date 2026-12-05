<?php

declare(strict_types=1);

/**
 * Страница «Элементы» кита: мелочи, из которых собраны компоненты.
 *
 * Один приём на всю страницу: разметка образца лежит строкой (`$code`), и эта
 * же строка и печатается в пример, и показывается в «Исходнике». Поэтому
 * пример и исходник разойтись не могут — расхождение появляется именно там,
 * где их пишут дважды.
 *
 * Значки в примерах — готовый SVG, а не вызов `calorimetr_kit_icon()`: страница
 * показывает то, что реально уходит в браузер, и разметку можно скопировать
 * как есть.
 */

$specimens = [];

$specimens[] = [
	'title' => 'Кнопки',
	'note' => 'Главная — на действие, ради которого открыли экран; рядом с ней вторичная.',
	'code' => <<<'HTML'
		<div class="flex flex-wrap items-center gap-2">
			<button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700">Сохранить</button>
			<button type="button" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">Отмена</button>
		</div>
		HTML,
];

$specimens[] = [
	'title' => 'Кнопка-значок с подсказкой',
	'note' => 'Надпись уходит в `data-tip`: четыре подписи подряд растягивали шапку приёма на две строки.',
	'code' => <<<'HTML'
		<button type="button" data-tip="Удалить приём" aria-label="Удалить приём" class="rounded p-1 text-gray-400 transition-colors hover:bg-red-50 hover:text-red-500">
			<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12" stroke-linecap="round"/></svg>
		</button>
		HTML,
];

$specimens[] = [
	'title' => 'Поля ввода',
	'note' => 'Подпись и поле — служебные классы `.field-label` и `.field-input`: в проекте их объявляет его CSS, в ките — `static/kit.css`.',
	'code' => <<<'HTML'
		<div class="grid max-w-md gap-3">
			<label class="block">
				<span class="field-label">Название</span>
				<input type="text" class="field-input" value="Творог 5%">
			</label>
			<label class="block">
				<span class="field-label">Единица</span>
				<select class="field-input">
					<option>г</option>
					<option>мл</option>
				</select>
			</label>
			<label class="flex items-center gap-2 text-sm text-gray-700">
				<input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" checked>
				Считать составным
			</label>
		</div>
		HTML,
];

$specimens[] = [
	'title' => 'Бейджи',
	'note' => 'Короткая пометка рядом со значением: тип продукта, источник замера, состояние нормы.',
	'code' => <<<'HTML'
		<div class="flex flex-wrap items-center gap-2">
			<span class="inline-flex items-center rounded-full bg-purple-100 px-1.5 py-0.5 text-[10px] font-medium text-purple-700">сост.</span>
			<span class="inline-flex items-center rounded-full bg-blue-100 px-1.5 py-0.5 text-[10px] font-medium text-blue-700">шаблон</span>
			<span class="inline-flex items-center rounded-full bg-emerald-100 px-1.5 py-0.5 text-[10px] font-medium text-emerald-700">набрано</span>
			<span class="ml-1 inline-flex h-4 w-4 items-center justify-center rounded-full bg-gray-100 text-[9px] font-bold text-gray-500" data-tip="Из Google Health">G</span>
		</div>
		HTML,
];

$specimens[] = [
	'title' => 'Сообщения',
	'note' => 'Уведомление — одной строкой, ошибка — с кодом моноширинным: по коду её ищут в справочнике кодов проекта.',
	'code' => <<<'HTML'
		<div class="space-y-2">
			<div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
				<svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/></svg>
				Приём пищи сохранён
			</div>
			<div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
				<svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 9v4m0 4h.01M12 3l9 16H3l9-16z" stroke-linecap="round" stroke-linejoin="round"/></svg>
				<div>
					<p class="font-medium">Неверный email или пароль</p>
					<p class="mt-0.5 font-mono text-xs text-red-500">auth_failed</p>
				</div>
			</div>
		</div>
		HTML,
];

$specimens[] = [
	'title' => 'Таблица',
	'note' => 'Заголовок карточки с рамкой снизу, шапка таблицы — мелкая и серая, цифры справа.',
	'code' => <<<'HTML'
		<div class="rounded-xl border border-gray-200 bg-white shadow-sm">
			<div class="border-b border-gray-100 px-5 py-4">
				<h2 class="text-sm font-semibold text-gray-800">История замеров</h2>
			</div>
			<table class="w-full text-sm">
				<thead>
					<tr class="border-b border-gray-100 bg-gray-50/50 text-left text-xs text-gray-400">
						<th class="px-4 py-2.5 font-medium">Дата</th>
						<th class="px-3 py-2.5 text-right font-medium">Вес, кг</th>
					</tr>
				</thead>
				<tbody>
					<tr class="border-b border-gray-50 last:border-0">
						<td class="px-4 py-2.5 text-gray-700">22 ноября</td>
						<td class="px-3 py-2.5 text-right font-medium text-gray-900">77.4</td>
					</tr>
				</tbody>
			</table>
		</div>
		HTML,
];

$specimens[] = [
	'title' => 'Пустое состояние',
	'note' => 'Вместо пустой таблицы — одна строка, которая говорит, что делать дальше.',
	'code' => <<<'HTML'
		<div class="rounded-xl border border-gray-200 bg-white">
			<div class="px-5 py-8 text-center text-sm text-gray-400">Пока нет замеров. Добавьте первый замер выше.</div>
		</div>
		HTML,
];

$specimens[] = [
	'title' => 'Поле с кнопкой-значком',
	'note' => 'Значок лежит внутри поля: справа `pr-10`, чтобы текст не заезжал под кнопку.',
	'code' => <<<'HTML'
		<div class="relative max-w-md">
			<input type="text" class="field-input pr-10" placeholder="Найти продукт">
			<button type="button" aria-label="Найти" class="absolute top-1/2 right-1 -translate-y-1/2 rounded p-1.5 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600">
				<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5" stroke-linecap="round"/></svg>
			</button>
		</div>
		HTML,
];
?>
<div class="space-y-4">
	<?php foreach ($specimens as $specimen): ?>
		<?php
		// Гибкий heredoc сам срезает отступ по закрывающему маркеру, здесь
		// остаётся только убрать пустые строки по краям.
		$code = trim($specimen['code']);

		$this->insert('calorimetr-kit://kit/specimen', [
			'title' => $specimen['title'],
			'note' => $specimen['note'],
			'code' => $code,
			'body' => function () use ($code): void {
				echo $code;
			},
		]);
		?>
	<?php endforeach; ?>
</div>
