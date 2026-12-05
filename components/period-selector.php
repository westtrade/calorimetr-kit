<?php

declare(strict_types=1);

/**
 * Копирование периода: «Неделя / Месяц / Квартал / Полгода».
 *
 * Границы периода считаются на сервере, поэтому каждая кнопка — отдельная
 * форма, которая отправляет готовые `start` и `end`: клиенту не нужно
 * пересчитывать даты.
 *
 * @var string $date   ISO-дата дня, в который вернёмся после копирования
 * @var string $cancel выражение Alpine для кнопки «Отмена»
 */

use Calorimetr\KitDate;

$date ??= KitDate::today();
$cancel ??= 'period = false';

$periods = [
	['label' => 'Неделя', 'days' => 7],
	['label' => 'Месяц', 'days' => 30],
	['label' => 'Квартал', 'days' => 90],
	['label' => 'Полгода', 'days' => 180],
];
?>
<div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
	<h3 class="mb-3 text-sm font-semibold text-gray-800">Копировать период</h3>
	<div class="grid grid-cols-2 gap-2">
		<?php foreach ($periods as $period): ?>
			<?php $range = calorimetr_kit_period_range($period['days']); ?>
			<form name="copy_period" id="form-copy_period-<?= $this->e((string) $period['days']) ?>" method="post" action="<?= $this->e(calorimetr_kit_day_url($date)) ?>">
				<?= csrf_field() ?>
				<input type="hidden" name="action" value="copy_period">
				<input type="hidden" name="start" value="<?= $this->e($range['start']) ?>">
				<input type="hidden" name="end" value="<?= $this->e($range['end']) ?>">
				<button type="submit" class="w-full rounded-lg border border-gray-200 bg-gray-50/50 px-4 py-3 text-left transition-all hover:border-blue-300 hover:bg-blue-50">
					<span class="block text-sm font-medium text-gray-700"><?= $this->e($period['label']) ?></span>
					<span class="mt-0.5 block text-xs text-gray-400">
						<?= $this->e(KitDate::datePath($range['start'])) ?> – <?= $this->e(KitDate::datePath($range['end'])) ?>
					</span>
				</button>
			</form>
		<?php endforeach; ?>
	</div>
	<button type="button" @click="<?= $this->e($cancel) ?>" class="mt-3 w-full rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-50">Отмена</button>
</div>
