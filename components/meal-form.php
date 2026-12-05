<?php

declare(strict_types=1);

/**
 * Форма нового приёма пищи.
 *
 * Строки продуктов держит Alpine: пользователь заполняет несколько продуктов
 * и отправляет их одной POST-формой (`products[N][...]`), поэтому сервер
 * создаёт приём вместе с продуктами одним действием. Подсказки названий
 * берутся из справочника, переданного в `x-data`.
 *
 * @var string                    $date    ISO-дата дня
 * @var list<array<string,mixed>> $catalog справочник продуктов
 * @var string                    $time    время по умолчанию
 * @var string                    $cancel  выражение Alpine для кнопки «Отмена»
 */

$time ??= date('H:i');
$cancel ??= 'open = false';
?>
<form name="add_meal" id="form-add_meal"
	method="post"
	action="<?= $this->e(calorimetr_kit_day_url($date)) ?>"
	x-data="mealForm(<?= calorimetr_kit_catalog_json($catalog) ?>, '<?= $this->e($time) ?>')"
	class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
	<?= csrf_field() ?>
	<input type="hidden" name="action" value="add_meal">

	<div class="mb-5">
		<label for="meal-time" class="mb-1.5 block text-sm font-medium text-gray-700">Время приёма пищи</label>
		<input
			id="meal-time"
			type="time"
			name="time"
			x-model="time"
			class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
	</div>

	<div class="space-y-4">
		<template x-for="(row, i) in rows" :key="row.id">
			<div class="rounded-lg border border-gray-100 bg-gray-50/50 p-4">
				<?= $this->fetch('calorimetr-kit://components/product-row', [
					'model' => 'row',
					'nameTemplate' => 'products[${i}][%s]',
					'idPrefix' => null,
					'removable' => true,
					'removableExpr' => 'rows.length > 1',
					'size' => 'text-sm',
					'preview' => true,
				]) ?>
			</div>
		</template>
	</div>

	<button type="button" @click="add()" class="mt-4 text-sm font-medium text-blue-600 transition-colors hover:text-blue-800">+ Добавить продукт</button>

	<div class="mt-5 flex gap-3">
		<button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-blue-700 hover:shadow active:scale-[0.98]">Сохранить</button>
		<button type="button" @click="<?= $this->e($cancel) ?>" class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">Отмена</button>
	</div>
</form>
