<?php

declare(strict_types=1);

/**
 * История замеров: таблица дат и значений с удалением строки.
 *
 * Кнопка удаления — POST-форма (`action=delete_measurement`), поэтому
 * работает без JavaScript. В фокусе
 * (`$paramId`) остаётся одна колонка и только записи с этим параметром.
 *
 * У записи, приехавшей из Google Health, рядом с датой стоит значок «G»:
 * иначе непонятно, откуда взялся замер, которого человек не вводил.
 *
 * @var list<array<string,mixed>> $entries  записи из `Measurements::entries()`
 * @var list<array<string,mixed>> $spec     все параметры замеров
 * @var string|null               $paramId  один параметр (страница `?type=`)
 * @var string|null               $group    фильтр по группе
 * @var string                    $redirect адрес POST-формы удаления
 */

use Calorimetr\KitMath;

$entries ??= [];
$spec ??= [];
$paramId ??= null;
$group ??= null;
$redirect ??= '/measurements';

$historySpec = array_values(array_filter($spec, static function (array $param) use ($paramId, $group): bool {
	if (empty($param['has_history'])) {
		return false;
	}

	if ($paramId !== null) {
		return (string) $param['id'] === $paramId;
	}

	return $group === null || (string) $param['grp'] === $group;
}));

$sorted = array_values(array_filter($entries, static function (array $entry) use ($paramId): bool {
	return $paramId === null || isset($entry['values'][$paramId]);
}));

usort($sorted, static function (array $left, array $right): int {
	$byDate = strcmp((string) $right['date'], (string) $left['date']);

	return $byDate !== 0 ? $byDate : strcmp((string) $right['time'], (string) $left['time']);
});
?>
<div class="rounded-xl border border-gray-200 bg-white shadow-sm">
	<div class="border-b border-gray-100 px-5 py-4">
		<h2 class="text-sm font-semibold text-gray-800">История замеров</h2>
	</div>

	<?php if ($sorted === []): ?>
		<div class="px-5 py-8 text-center text-sm text-gray-400">
			Пока нет замеров. Добавьте первый замер выше.
		</div>
	<?php else: ?>
		<div class="overflow-x-auto">
			<table class="w-full text-sm">
				<thead>
					<tr class="border-b border-gray-100 bg-gray-50/50 text-left text-xs text-gray-400">
						<th class="px-4 py-2.5 font-medium">Дата</th>
						<th class="px-3 py-2.5 font-medium">Время</th>
						<?php foreach ($historySpec as $param): ?>
							<th class="px-3 py-2.5 text-right font-medium">
								<?= $this->e((string) $param['label']) ?><?php if ((string) $param['unit'] !== ''): ?><span class="text-gray-300"> (<?= $this->e((string) $param['unit']) ?>)</span><?php endif; ?>
							</th>
						<?php endforeach; ?>
						<th class="px-3 py-2.5"></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($sorted as $entry): ?>
						<tr class="border-b border-gray-50 transition-colors hover:bg-gray-50/50">
							<td class="px-4 py-2.5 text-gray-600">
								<?= $this->e((string) $entry['date']) ?>
								<?php if (($entry['source'] ?? 'manual') !== 'manual'): ?>
									<span class="ml-1 inline-flex h-4 w-4 items-center justify-center rounded-full bg-gray-100 align-middle text-[9px] font-bold text-gray-500" data-tip="Из Google Health">G</span>
								<?php endif; ?>
							</td>
							<td class="px-3 py-2.5 text-gray-500"><?= $this->e((string) $entry['time']) ?></td>
							<?php foreach ($historySpec as $param): ?>
								<?php $value = $entry['values'][$param['id']] ?? null; ?>
								<td class="px-3 py-2.5 text-right text-gray-600">
									<?php if ($value !== null): ?>
										<?= calorimetr_kit_num($value, 2, true) ?>
									<?php else: ?>
										<span class="text-gray-300">—</span>
									<?php endif; ?>
								</td>
							<?php endforeach; ?>
							<td class="px-3 py-2.5">
								<form name="delete_measurement" id="form-delete_measurement-<?= $this->e((string) $entry['id']) ?>" method="post" action="<?= $this->e($redirect) ?>">
									<?= csrf_field() ?>
									<input type="hidden" name="action" value="delete_measurement">
									<input type="hidden" name="id" value="<?= $this->e((string) $entry['id']) ?>">
									<button type="submit" class="rounded p-1 text-gray-400 transition-colors hover:bg-red-50 hover:text-red-500" aria-label="Удалить">
										<?= calorimetr_kit_icon('x', 'h-3.5 w-3.5') ?>
									</button>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	<?php endif; ?>
</div>
