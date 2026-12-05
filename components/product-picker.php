<?php

declare(strict_types=1);

/**
 * Поле названия продукта с подсказками из справочника.
 *
 * Ввод фильтрует справочник по подстроке, клик по подсказке заполняет КБЖУ,
 * вес упаковки и цену. Подсказки живут
 * в Alpine: `catalog` приходит из `x-data` карточки или формы приёма,
 * поэтому компоненту передают только выражение модели.
 *
 * @var string $model  выражение Alpine с полями продукта, например `row` или `edit`
 * @var string $id     `id` поля (пустой — без `id`, чтобы не дублировать в цикле)
 */

$model ??= 'row';
$id ??= '';
?>
<div class="relative">
	<input
		<?php if ($id !== ''): ?>id="<?= $this->e($id) ?>"<?php endif; ?>
		type="text"
		x-model="<?= $this->e($model) ?>.name"
		@input="<?= $this->e($model) ?>.open = true"
		@focus="<?= $this->e($model) ?>.open = true"
		@blur="setTimeout(() => <?= $this->e($model) ?>.open = false, 200)"
		placeholder="Название продукта"
		autocomplete="off"
		class="w-full rounded border border-gray-300 px-3 py-1.5 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none">
	<div
		x-show="<?= $this->e($model) ?>.open && welbySuggest(catalog, <?= $this->e($model) ?>.name).length > 0"
		x-cloak
		class="absolute z-10 mt-1 max-h-40 w-full overflow-y-auto rounded border border-gray-200 bg-white shadow-lg">
		<template x-for="item in welbySuggest(catalog, <?= $this->e($model) ?>.name)" :key="item.id">
			<button type="button" class="w-full px-3 py-1.5 text-left text-sm hover:bg-blue-50" @click="welbyPick(<?= $this->e($model) ?>, item)">
				<span class="flex items-center gap-1.5">
					<span x-text="item.name"></span>
					<span x-show="item.composite" class="inline-flex items-center rounded-full bg-purple-100 px-1.5 py-0.5 text-[10px] font-medium text-purple-700">сост.</span>
				</span>
				<span class="ml-2 text-gray-400">
					<span x-text="item.calories + 'ккал | Б' + item.protein + ' Ж' + item.fat + ' У' + item.carbs"></span>
					<template x-if="item.weight > 0">
						<span x-text="' | ' + item.weight + 'г'"></span>
					</template>
					<template x-if="item.cost > 0">
						<span x-text="' | ' + item.cost + '₽'"></span>
					</template>
				</span>
			</button>
		</template>
	</div>
</div>
