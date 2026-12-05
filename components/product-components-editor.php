<?php

declare(strict_types=1);

/**
 * Редактор состава составного продукта: строки «продукт + граммы», кнопки
 * «+ Компонент» и «Рассчитать КБЖУ», чекбокс «Свои значения КБЖУ».
 *
 * Живёт внутри формы с `x-data="productForm(...)"`, поэтому обращается к её полям
 * (`composite`, `custom`, `components`, `catalog`) без префикса. Поле продукта —
 * не `<select>`, а текстовое поле с подсказками:
 * выбранный продукт пишется в `productId`, видимое имя — в `name`.
 *
 * @var string $prefix префикс `id` чекбокса, чтобы подписи не дублировались
 */

$prefix ??= 'pc';

?>
<div x-show="composite" x-cloak>
	<div class="mb-3 space-y-2">
		<template x-for="(row, i) in components" :key="row.key">
			<div class="flex gap-1.5">
				<div class="relative">
					<input
						type="text"
						x-model="row.name"
						@input="row.open = true; row.productId = ''"
						@focus="row.open = true"
						@blur="setTimeout(() => row.open = false, 200)"
						placeholder="Продукт..."
						autocomplete="off"
						class="min-w-0 flex-1 rounded border border-gray-300 px-2 py-1.5 text-xs focus:border-blue-500 focus:outline-none">
					<ul
						x-show="row.open && welbySuggest(catalog, row.name).length > 0"
						x-cloak
						class="absolute z-10 mt-1 max-h-36 w-full overflow-y-auto rounded border border-gray-200 bg-white shadow-lg">
						<template x-for="item in welbySuggest(catalog, row.name)" :key="item.id">
							<li>
								<button type="button" class="w-full px-2 py-1 text-left text-xs hover:bg-blue-50" @click="pickComponent(row, item)">
									<span class="font-medium" x-text="item.name"></span>
									<span class="ml-1.5 text-gray-400" x-text="item.calories + 'ккал'"></span>
									<span x-show="item.composite" class="ml-1 inline-flex rounded bg-purple-100 px-1 py-0.5 text-[9px] text-purple-600">сост.</span>
								</button>
							</li>
						</template>
					</ul>
					<input type="hidden" :name="`components[${i}][productId]`" x-model="row.productId">
				</div>
				<input
					type="text"
					inputmode="decimal"
					autocomplete="off"
					data-decimal
					:name="`components[${i}][gramsPer100g]`"
					x-model.number="row.grams"
					placeholder="г"
					class="w-16 rounded border border-gray-300 px-2 py-1.5 text-xs focus:border-blue-500 focus:outline-none">
				<button type="button" @click="remove(i)" class="rounded px-1 text-gray-400 hover:text-red-500">×</button>
			</div>
		</template>
		<div class="flex gap-2">
			<button type="button" @click="add()" class="text-xs text-blue-600 hover:text-blue-800">+ Компонент</button>
			<button type="button" x-show="components.length > 0" @click="calc()" class="text-xs text-green-600 hover:text-green-800">Рассчитать КБЖУ</button>
		</div>
	</div>

	<div class="mb-3 flex items-center gap-2">
		<input type="checkbox" id="<?= $this->e($prefix) ?>-custom" name="custom_macros" value="1" x-model="custom" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
		<label for="<?= $this->e($prefix) ?>-custom" class="text-xs font-medium text-gray-600">Свои значения КБЖУ</label>
	</div>
</div>
