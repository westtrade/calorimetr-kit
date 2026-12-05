<?php

declare(strict_types=1);

/**
 * Компактная навигация по дням для телефона: `‹ дата ›` и «Сегодня».
 *
 * До `lg` календарь в колонке не показывается, и единственным способом попасть
 * на другой день были «Сегодня →» и правка адреса. Здесь шаг по дням плюс
 * нативный выбор даты: `<input type="date">` открывает системный календарь,
 * поэтому листать месяцы на телефоне можно без собственной сетки.
 *
 * @var string $date ISO-дата открытого дня
 */

use Calorimetr\KitDate;

$date ??= KitDate::today();
$today = KitDate::today();
$button = 'grid h-11 w-11 shrink-0 place-items-center rounded-xl border border-gray-200 bg-white text-gray-500 shadow-sm transition-colors hover:bg-gray-50 hover:text-gray-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2';
?>
<div class="mb-4 flex items-center gap-2 lg:hidden">
	<a href="<?= $this->e(calorimetr_kit_day_url(KitDate::addDays($date, -1))) ?>"
		class="<?= $button ?>"
		aria-label="Предыдущий день, <?= $this->e(calorimetr_kit_date_label(KitDate::addDays($date, -1))) ?>">
		<?= calorimetr_kit_icon('chevron-left', 'h-4 w-4') ?>
	</a>

	<label class="min-w-0 flex-1">
		<span class="sr-only">Открыть другой день</span>
		<input type="date"
			value="<?= $this->e($date) ?>"
			data-today="<?= $this->e($today) ?>"
			x-on:change="goDay($event.target.value, $event.target.dataset.today)"
			class="block w-full rounded-xl border border-gray-200 bg-white px-2 py-2.5 text-center text-sm font-medium text-gray-700 shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
	</label>

	<a href="<?= $this->e(calorimetr_kit_day_url(KitDate::addDays($date, 1))) ?>"
		class="<?= $button ?>"
		aria-label="Следующий день, <?= $this->e(calorimetr_kit_date_label(KitDate::addDays($date, 1))) ?>">
		<?= calorimetr_kit_icon('chevron-right', 'h-4 w-4') ?>
	</a>

	<?php if ($date !== $today): ?>
		<a href="<?= $this->e(calorimetr_kit_day_url($today)) ?>"
			class="<?= $button ?>"
			aria-label="Сегодня, <?= $this->e(calorimetr_kit_date_label($today)) ?>">
			<?= calorimetr_kit_icon('home', 'h-4 w-4') ?>
		</a>
	<?php endif; ?>
</div>
