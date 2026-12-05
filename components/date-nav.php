<?php

declare(strict_types=1);

/**
 * Календарь месяца: строка с месяцем и сетка на 42 клетки.
 *
 * Строки «‹ 5 ноября ›» над сеткой больше нет. Она делала ровно то же, что
 * сетка — шаг на соседний день, — только по одной клетке за клик, а открытый
 * день и так стоит в заголовке страницы. На телефоне этой карточки нет вовсе:
 * там свою строку рисует `date-bar.php`.
 *
 * «Сегодня» остался один и живёт в строке месяца. Он появляется, когда
 * календарь ушёл с текущего месяца, и возвращает его обратно — тем же
 * htmx-фрагментом, что и стрелки, поэтому адрес и содержимое дня не меняются.
 * Пока календарь стоит на текущем месяце, ссылки нет: возвращаться некуда.
 * Без JavaScript `href` ведёт на сегодняшний день, то есть ссылка и тогда
 * делает что-то осмысленное.
 *
 * Стрелки месяца не уводят со страницы: `hx-get` запрашивает htmx-фрагмент
 * `?_fragments=calendar` и подменяет только эту карточку, адрес и содержимое
 * дня остаются прежними. Без JavaScript остаются обычные ссылки, поэтому
 * календарь работает и без него.
 *
 * Точка под числом — день, в котором есть приёмы пищи (`Days::datesBetween`).
 * Вся сетка — одна точка входа в tab-порядке (`calendarKeys` в kit.js):
 * дальше по дням двигают стрелки клавиатуры, а не 42 таба подряд.
 *
 * @var string $date ISO-дата открытого дня
 * @var string|null $month первое число месяца, который показывает календарь
 * @var string $id идентификатор карточки — по нему htmx подменяет её
 * @var string|null $nav чем листали (`prev`/`next`/`today`), для возврата фокуса
 */

use Calorimetr\KitDate;

$date ??= KitDate::today();
$month ??= substr($date, 0, 7) . '-01';
$id ??= 'welby-calendar';
$nav ??= null;

$today = KitDate::today();
$todayMonth = substr($today, 0, 7) . '-01';
$offMonth = $month !== $todayMonth;
$filled = calorimetr_kit_month_filled($month);
$prevMonth = calorimetr_kit_month_shift($month, -1);
$nextMonth = calorimetr_kit_month_shift($month, 1);
$prevMonthDate = calorimetr_kit_month_keep_day($date, $prevMonth);
$nextMonthDate = calorimetr_kit_month_keep_day($date, $nextMonth);
$fragment = calorimetr_kit_day_url($date) . '?_fragments=calendar&date=' . $date . '&month=';
$arrow = 'grid shrink-0 place-items-center rounded-lg text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-inset';
?>
<div id="<?= $this->e($id) ?>" data-calendar class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm"
	<?= $nav !== null ? 'data-month-focus="' . $this->e($nav) . '"' : '' ?>>
	<div class="mb-1 flex items-center justify-between gap-1">
		<a href="<?= $this->e(calorimetr_kit_day_url($prevMonthDate)) ?>"
			hx-get="<?= $this->e($fragment . substr($prevMonth, 0, 7) . '&nav=prev') ?>"
			hx-target="#<?= $this->e($id) ?>"
			hx-swap="outerHTML"
			hx-push-url="false"
			data-month-nav="prev"
			class="<?= $arrow ?> h-8 w-8"
			aria-label="Предыдущий месяц, <?= $this->e(calorimetr_kit_month_title($prevMonth)) ?>">
			<?= calorimetr_kit_icon('chevron-left', 'h-3.5 w-3.5') ?>
		</a>
		<span class="flex min-w-0 items-center gap-1.5">
			<span class="truncate text-xs font-semibold text-gray-700"><?= $this->e(calorimetr_kit_month_title($month)) ?></span>
			<?php if ($offMonth): ?>
				<a href="<?= $this->e(calorimetr_kit_day_url($today)) ?>"
					hx-get="<?= $this->e($fragment . substr($todayMonth, 0, 7) . '&nav=today') ?>"
					hx-target="#<?= $this->e($id) ?>"
					hx-swap="outerHTML"
					hx-push-url="false"
					data-month-nav="today"
					class="shrink-0 rounded-md px-1.5 py-0.5 text-xs font-medium text-blue-700 transition-colors hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">Сегодня</a>
			<?php endif; ?>
		</span>
		<a href="<?= $this->e(calorimetr_kit_day_url($nextMonthDate)) ?>"
			hx-get="<?= $this->e($fragment . substr($nextMonth, 0, 7) . '&nav=next') ?>"
			hx-target="#<?= $this->e($id) ?>"
			hx-swap="outerHTML"
			hx-push-url="false"
			data-month-nav="next"
			class="<?= $arrow ?> h-8 w-8"
			aria-label="Следующий месяц, <?= $this->e(calorimetr_kit_month_title($nextMonth)) ?>">
			<?= calorimetr_kit_icon('chevron-right', 'h-3.5 w-3.5') ?>
		</a>
	</div>

	<div class="grid grid-cols-7 gap-0.5 text-center"
		x-data="calendarKeys('<?= $this->e($today) ?>', '<?= $this->e(substr($month, 0, 7)) ?>')"
		x-on:keydown.arrow-left.prevent="move(-1)"
		x-on:keydown.arrow-right.prevent="move(1)"
		x-on:keydown.arrow-up.prevent="move(-7)"
		x-on:keydown.arrow-down.prevent="move(7)"
		x-on:keydown.home.prevent="focusToday()">
		<?php foreach (calorimetr_kit_weekdays() as $weekday): ?>
			<div class="py-1 text-[11px] font-medium text-gray-500"><?= $this->e($weekday) ?></div>
		<?php endforeach; ?>

		<?php foreach (calorimetr_kit_month_grid($month) as $cell): ?>
			<?php
				$selected = $cell['date'] === $date;
				$hasMeals = isset($filled[$cell['date']]);
				$aria = calorimetr_kit_date_label($cell['date']);

				if ($selected) {
					$aria .= ', выбран';
				} elseif ($cell['today']) {
					$aria .= ', сегодня';
				}

				if ($hasMeals) {
					$aria .= ', есть записи';
				}

				$state = match (true) {
					$selected => 'bg-blue-600 font-semibold text-white shadow-sm',
					$cell['today'] => 'font-semibold text-blue-700 ring-1 ring-inset ring-blue-200 hover:bg-blue-50',
					$cell['current'] => 'text-gray-700 hover:bg-blue-50',
					// Соседний месяц: приглушён, но всё ещё читаем и кликабелен
					// (gray-500 — 4.6:1, проходит AA; gray-400 давал 2.6:1).
					default => 'text-gray-500 hover:bg-gray-100 hover:text-gray-900',
				};
			?>
			<a href="<?= $this->e($cell['url']) ?>"
				data-date="<?= $this->e($cell['date']) ?>"
				<?= $selected ? 'aria-current="page"' : ($cell['today'] ? 'aria-current="date"' : '') ?>
				aria-label="<?= $this->e($aria) ?>"
				class="relative flex min-h-8 flex-col items-center justify-center rounded-md text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-inset <?= $state ?>">
				<?= $cell['day'] ?>
				<?php if ($hasMeals): ?>
					<span class="absolute bottom-1 left-1/2 h-1 w-1 -translate-x-1/2 rounded-full <?= $selected ? 'bg-white' : 'bg-blue-400' ?>"></span>
				<?php endif; ?>
			</a>
		<?php endforeach; ?>
	</div>
</div>
