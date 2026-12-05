<?php

declare(strict_types=1);

/**
 * Настройка параметров замеров: чипы по группам, добавление, сброс.
 *
 * Раскрытие — Alpine (`expanded`),
 * удаление и добавление — POST-формы. Код нового параметра собирает
 * страница: транслит названия плюс короткий случайный хвост.
 *
 * @var list<array<string,mixed>> $spec     все параметры замеров
 * @var string                    $redirect адрес POST-формы
 */

$spec ??= [];
$redirect ??= '/measurements';

$groups = [];

foreach ($spec as $param) {
	$name = (string) $param['grp'];

	if (!in_array($name, $groups, true)) {
		$groups[] = $name;
	}
}

$defaultGroup = in_array('Тело', $groups, true) ? 'Тело' : ($groups[0] ?? 'Прочее');
?>
<div class="rounded-xl border border-gray-200 bg-white shadow-sm" x-data="{ expanded: false, group: <?= $this->e((string) json_encode($defaultGroup, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT)) ?> }">
	<button type="button" x-on:click="expanded = !expanded" class="flex w-full items-center justify-between px-5 py-4 text-left">
		<span class="text-sm font-semibold text-gray-800">Настройка параметров</span>
		<?= calorimetr_kit_icon('chevron-down', 'h-4 w-4 text-gray-400 transition-transform', '2', "x-bind:class=\"expanded ? 'rotate-180' : ''\"") ?>
	</button>

	<div class="border-t border-gray-100 px-5 py-4" x-show="expanded" x-cloak>
			<div class="mb-4 space-y-2">
				<?php foreach ($groups as $group): ?>
					<div>
						<h4 class="mb-1 text-xs font-semibold uppercase tracking-wide text-gray-400"><?= $this->e($group) ?></h4>
						<div class="flex flex-wrap gap-2">
							<?php foreach ($spec as $param): ?>
								<?php if ((string) $param['grp'] !== $group) { continue; } ?>
								<div class="flex items-center gap-1 rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs">
									<span class="text-gray-700"><?= $this->e((string) $param['label']) ?></span>
									<?php if ((string) $param['unit'] !== ''): ?>
										<span class="text-gray-400">(<?= $this->e((string) $param['unit']) ?>)</span>
									<?php endif; ?>
									<?php if (empty($param['has_history'])): ?>
										<span class="rounded bg-gray-200 px-1 py-0.5 text-[10px] text-gray-500">профиль</span>
									<?php endif; ?>
									<?php if (!empty($param['own'])): ?>
										<span class="rounded bg-blue-50 px-1 py-0.5 text-[10px] text-blue-600">свой</span>
									<?php endif; ?>
									<form name="remove_spec" id="form-remove_spec-<?= $this->e((string) $param['id']) ?>" method="post" action="<?= $this->e($redirect) ?>">
										<?= csrf_field() ?>
										<input type="hidden" name="action" value="remove_spec">
										<input type="hidden" name="id" value="<?= $this->e((string) $param['id']) ?>">
										<button type="submit" class="ml-1 rounded text-gray-400 transition-colors hover:bg-red-100 hover:text-red-500" aria-label="<?= empty($param['own']) ? 'Скрыть у себя' : 'Удалить' ?>" title="<?= empty($param['own']) ? 'Скрыть у себя' : 'Удалить' ?>">×</button>
									</form>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<form name="add_spec" id="form-add_spec" method="post" action="<?= $this->e($redirect) ?>" class="mb-4 rounded-lg border border-gray-200 bg-gray-50 p-3">
				<?= csrf_field() ?>
				<input type="hidden" name="action" value="add_spec">
				<h4 class="mb-2 text-xs font-semibold text-gray-600">Добавить параметр</h4>
				<div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
					<input type="text" name="label" required placeholder="Название" class="rounded-lg border border-gray-300 px-2 py-1.5 text-xs focus:border-blue-500 focus:outline-none">
					<input type="text" name="unit" placeholder="Ед. изм." class="rounded-lg border border-gray-300 px-2 py-1.5 text-xs focus:border-blue-500 focus:outline-none">
					<select name="grp" x-model="group" class="rounded-lg border border-gray-300 px-2 py-1.5 text-xs focus:border-blue-500 focus:outline-none">
						<?php foreach ($groups as $group): ?>
							<option value="<?= $this->e($group) ?>"><?= $this->e($group) ?></option>
						<?php endforeach; ?>
						<option value="Новая группа">Новая группа</option>
					</select>
					<label class="flex items-center gap-2 text-xs text-gray-600">
						<input type="checkbox" name="has_history" value="1" checked class="rounded">
						История
					</label>
				</div>
				<input type="text" name="grp_new" placeholder="Название новой группы" x-show="group === 'Новая группа'" x-cloak class="mt-2 w-full rounded-lg border border-gray-300 px-2 py-1.5 text-xs focus:border-blue-500 focus:outline-none">
				<button type="submit" class="mt-2 rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700">Добавить</button>
			</form>

			<form name="reset_spec" id="form-reset_spec" method="post" action="<?= $this->e($redirect) ?>">
				<?= csrf_field() ?>
				<input type="hidden" name="action" value="reset_spec">
				<button type="submit" class="text-xs text-gray-400 transition-colors hover:text-red-500">Сбросить к стандартным</button>
			</form>
	</div>
</div>
