<?php

declare(strict_types=1);

/**
 * Форма нового замера: дата, время и поля всех параметров с историей.
 *
 * Параметры сгруппированы по `grp`, в фокусе (`$paramId`) остаётся один
 * параметр. Пустые поля не сохраняются: ноль считается незаполненным.
 *
 * @var list<array<string,mixed>> $spec     все параметры замеров
 * @var string|null               $paramId  один параметр (страница `?type=`)
 * @var string|null               $group    фильтр по группе
 * @var string                    $redirect адрес POST-формы
 * @var string                    $date     дата по умолчанию (ISO)
 * @var string                    $time     время по умолчанию
 */

use Calorimetr\KitDate;

$spec ??= [];
$paramId ??= null;
$group ??= null;
$redirect ??= '/measurements';
$date ??= KitDate::today();
$time ??= date('H:i');

$historySpec = array_values(array_filter($spec, static function (array $param) use ($paramId, $group): bool {
	if (empty($param['has_history'])) {
		return false;
	}

	if ($paramId !== null) {
		return (string) $param['id'] === $paramId;
	}

	return $group === null || (string) $param['grp'] === $group;
}));

$groups = [];

foreach ($historySpec as $param) {
	$name = (string) $param['grp'];

	if (!in_array($name, $groups, true)) {
		$groups[] = $name;
	}
}
?>
<div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
	<h2 class="mb-4 text-sm font-semibold text-gray-800">Новый замер</h2>

	<form name="save_measurement" id="form-save_measurement" method="post" action="<?= $this->e($redirect) ?>">
		<?= csrf_field() ?>
		<input type="hidden" name="action" value="save_measurement">

		<div class="mb-4 flex gap-4">
			<div>
				<label for="meas-date" class="mb-1 block text-xs font-medium text-gray-600">Дата</label>
				<input
					id="meas-date"
					type="date"
					name="date"
					value="<?= $this->e($date) ?>"
					class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
			</div>
			<div>
				<label for="meas-time" class="mb-1 block text-xs font-medium text-gray-600">Время</label>
				<input
					id="meas-time"
					type="time"
					name="time"
					value="<?= $this->e($time) ?>"
					class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
			</div>
		</div>

		<?php foreach ($groups as $groupName): ?>
			<div class="mb-4">
				<h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-400"><?= $this->e($groupName) ?></h3>
				<div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
					<?php foreach ($historySpec as $param): ?>
						<?php if ((string) $param['grp'] !== $groupName) { continue; } ?>
						<div>
							<label for="meas-<?= $this->e((string) $param['id']) ?>" class="mb-0.5 block text-xs text-gray-500">
								<?= $this->e((string) $param['label']) ?><?php if ((string) $param['unit'] !== ''): ?> (<?= $this->e((string) $param['unit']) ?>)<?php endif; ?>
							</label>
							<input
								id="meas-<?= $this->e((string) $param['id']) ?>"
								type="text"
								inputmode="decimal"
								autocomplete="off"
								data-decimal
								name="values[<?= $this->e((string) $param['id']) ?>]"
								placeholder="—"
								class="w-full rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endforeach; ?>

		<button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-blue-700 active:scale-[0.98]">
			Сохранить замер
		</button>
	</form>
</div>
