<?php

declare(strict_types=1);

/**
 * Форма новой закупки: продукт, количество, дата, описание.
 *
 * Закупка добавляет движение `purchase` и увеличивает остаток.
 * Продукт выбирается тем же полем с подсказками, что и в приёме пищи
 * (`calorimetr-kit://components/product-picker`), выбранный id уходит скрытым полем.
 *
 * @var list<array<string,mixed>> $catalog справочник продуктов
 */

use Calorimetr\KitDate;

$catalog ??= [];
?>
<div class="mb-8 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
	<h2 class="mb-4 text-lg font-semibold text-gray-900">Новая закупка</h2>
	<form name="add_purchase" id="form-add_purchase" method="post" action="/stock" x-data="{ catalog: <?= calorimetr_kit_catalog_json($catalog) ?>, pick: welbyEmptyProduct(), quantity: 0 }">
		<?= csrf_field() ?>
		<input type="hidden" name="action" value="add_purchase">
		<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
			<div>
				<label class="mb-1 block text-sm font-medium text-gray-700">Продукт</label>
				<?= $this->fetch('calorimetr-kit://components/product-picker', ['model' => 'pick', 'id' => 'purchase-product']) ?>
				<input type="hidden" name="product_id" x-model="pick.productId">
			</div>
			<div>
				<label for="quantity" class="mb-1 block text-sm font-medium text-gray-700">Количество (г)</label>
				<input
					id="quantity"
					type="number"
					name="quantity"
					min="1"
					step="1"
					required
					x-model.number="quantity"
					class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"
					placeholder="0">
			</div>
			<div>
				<label for="purchase-date" class="mb-1 block text-sm font-medium text-gray-700">Дата</label>
				<input
					id="purchase-date"
					type="date"
					name="date"
					value="<?= $this->e(KitDate::today()) ?>"
					class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
			</div>
			<div>
				<label for="description" class="mb-1 block text-sm font-medium text-gray-700">Описание</label>
				<input
					id="description"
					type="text"
					name="description"
					class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"
					placeholder="Необязательно">
			</div>
		</div>
		<div class="mt-4 flex justify-end gap-2">
			<button type="button" onclick="window.location.href = '/stock'" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
				Отмена
			</button>
			<button
				type="submit"
				:disabled="!pick.productId || quantity <= 0"
				class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
				Добавить
			</button>
		</div>
	</form>
</div>
