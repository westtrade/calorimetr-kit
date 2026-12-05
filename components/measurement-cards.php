<?php

declare(strict_types=1);

/**
 * Карточки параметров с историей: группы и последнее значение.
 *
 * Карточка ведёт на страницу параметра `/measurements/<id>`.
 *
 * @var list<array<string,mixed>> $spec   все параметры замеров
 * @var array<string,float>       $latest последнее значение по id параметра
 */

use Calorimetr\KitMath;

$spec ??= [];
$latest ??= [];

$historySpec = array_values(array_filter($spec, static fn (array $param): bool => !empty($param['has_history'])));
$groups = [];

foreach ($historySpec as $param) {
	$name = (string) $param['grp'];

	if (!in_array($name, $groups, true)) {
		$groups[] = $name;
	}
}
?>
<?php foreach ($groups as $group): ?>
	<div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
		<h2 class="mb-3 text-xs font-semibold uppercase tracking-wide text-gray-400"><?= $this->e($group) ?></h2>
		<div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
			<?php foreach ($historySpec as $param): ?>
				<?php if ((string) $param['grp'] !== $group) { continue; } ?>
				<?php $paramId = (string) $param['id']; ?>
				<a href="/measurements/<?= $this->e(rawurlencode($paramId)) ?>" class="group rounded-lg border border-gray-200 bg-gray-50/50 px-4 py-3 transition-all hover:border-blue-300 hover:bg-blue-50 hover:shadow-sm">
					<div class="flex items-center justify-between">
						<div class="min-w-0 flex-1">
							<div class="text-sm font-medium text-gray-700 group-hover:text-blue-700"><?= $this->e((string) $param['label']) ?></div>
							<?php if (isset($latest[$paramId])): ?>
								<div class="mt-0.5 text-lg font-bold text-gray-900"><?= $this->e(calorimetr_kit_num($latest[$paramId], 2, true)) ?><?php if ((string) $param['unit'] !== ''): ?> <?= $this->e((string) $param['unit']) ?><?php endif; ?></div>
							<?php else: ?>
								<div class="mt-0.5 text-xs text-gray-300">нет данных</div>
							<?php endif; ?>
						</div>
						<?= calorimetr_kit_icon('chevron-right', 'h-4 w-4 shrink-0 text-gray-300 transition-colors group-hover:text-blue-400') ?>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
<?php endforeach; ?>
