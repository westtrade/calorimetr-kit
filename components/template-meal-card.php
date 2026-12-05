<?php

declare(strict_types=1);

/**
 * Карточка шаблона приёма пищи: имя, время, продукты и итоги.
 *
 * Имя и время правятся одной формой, а удаление продукта и самого шаблона
 * подтверждается вторым маленьким `<form>` вместо JS-состояния.
 *
 * @var array<string,mixed>            $template       шаблон: id, name, time, products
 * @var list<array<string,mixed>>      $catalog        справочник продуктов для выбора
 * @var bool                           $editing        открыта правка имени и времени
 * @var bool                           $adding         открыта строка нового продукта
 * @var int|null                       $editProduct    индекс продукта в правке
 * @var bool                           $confirmDelete  подтверждение удаления шаблона
 * @var int|null                       $confirmProduct индекс продукта в подтверждении
 */

use Calorimetr\KitMath;

$catalog ??= [];
$editing ??= false;
$adding ??= false;
$editProduct ??= null;
$confirmDelete ??= false;
$confirmProduct ??= null;

$id = (string) $template['id'];
$encodedId = rawurlencode($id);
$anchor = '#template-' . $id;
$products = array_values((array) $template['products']);
$rows = [];
$totals = ['calories' => 0.0, 'protein' => 0.0, 'fat' => 0.0, 'carbs' => 0.0, 'cost' => 0.0, 'weight' => 0.0];

foreach ($products as $index => $product) {
	$product = (array) $product;
	$calc = KitMath::row($product);
	$rows[] = ['index' => $index, 'product' => $product, 'calc' => $calc];

	foreach ($totals as $key => $value) {
		$totals[$key] = $value + (float) $calc[$key];
	}
}
?>
<div id="template-<?= $this->e($id) ?>" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
	<div class="flex items-center justify-between border-b border-gray-100 bg-gray-50/50 px-4 py-3">
		<div class="flex items-center gap-2">
			<?php if ($editing): ?>
				<form name="update_meal_template" id="form-update_meal_template-<?= $this->e((string) $id) ?>" method="post" action="/templates" class="flex flex-wrap items-center gap-2">
					<?= csrf_field() ?>
					<input type="hidden" name="action" value="update_meal_template">
					<input type="hidden" name="id" value="<?= $this->e($id) ?>">
					<input type="text" name="name" required value="<?= $this->e((string) $template['name']) ?>" class="rounded-lg border border-gray-300 px-2 py-1 text-sm font-semibold focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
					<input type="time" name="time" required value="<?= $this->e((string) $template['time']) ?>" class="rounded-lg border border-gray-300 px-2 py-1 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
					<button type="submit" class="rounded-lg bg-blue-600 px-2 py-1 text-xs font-medium text-white hover:bg-blue-700">OK</button>
					<a href="/templates<?= $this->e($anchor) ?>" class="rounded-lg px-2 py-1 text-xs font-medium text-gray-500 hover:bg-gray-100">Отмена</a>
				</form>
			<?php else: ?>
				<a href="/templates?edit=<?= $this->e($encodedId) ?><?= $this->e($anchor) ?>" class="flex items-center gap-1.5 rounded-lg px-2 py-1 text-center text-sm font-semibold transition-colors hover:bg-gray-100 hover:text-blue-600">
					<?= $this->e((string) $template['name']) ?>
					<?= calorimetr_kit_icon('pencil-thin', 'h-3 w-3 text-gray-400') ?>
				</a>
				<span class="text-gray-300">·</span>
				<a href="/templates?edit=<?= $this->e($encodedId) ?><?= $this->e($anchor) ?>" class="flex items-center gap-1 rounded-lg px-1.5 py-1 text-center text-sm transition-colors hover:bg-gray-100 hover:text-blue-600">
					<?= $this->e((string) $template['time']) ?>
					<?= calorimetr_kit_icon('pencil-thin', 'h-3 w-3 text-gray-400') ?>
				</a>
			<?php endif; ?>
		</div>
		<div class="flex gap-2">
			<a href="/templates?add=<?= $this->e($encodedId) ?><?= $this->e($anchor) ?>" class="rounded-lg bg-blue-50 px-3 py-1.5 text-center text-xs font-medium text-blue-700 transition-colors hover:bg-blue-100">+ Продукт</a>
			<?php if ($confirmDelete): ?>
				<div class="flex items-center gap-1">
					<form name="delete_meal_template" id="form-delete_meal_template-<?= $this->e((string) $id) ?>" method="post" action="/templates">
						<?= csrf_field() ?>
						<input type="hidden" name="action" value="delete_meal_template">
						<input type="hidden" name="id" value="<?= $this->e($id) ?>">
						<button type="submit" class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">Удалить</button>
					</form>
					<a href="/templates<?= $this->e($anchor) ?>" class="flex items-center rounded-lg px-3 py-1.5 text-center text-xs font-medium text-gray-500 hover:bg-gray-100">Нет</a>
				</div>
			<?php else: ?>
				<a href="/templates?delete=<?= $this->e($encodedId) ?><?= $this->e($anchor) ?>" class="flex items-center rounded-lg px-3 py-1.5 text-center text-xs font-medium text-gray-400 transition-colors hover:bg-red-50 hover:text-red-600">Удалить</a>
			<?php endif; ?>
		</div>
	</div>

	<div class="overflow-x-auto">
		<table class="w-full text-sm">
			<thead>
				<tr class="border-b border-gray-100 text-left text-xs text-gray-400">
					<th class="px-4 py-2 font-medium">Продукт</th>
					<th class="px-3 py-2 text-right font-medium">ккал</th>
					<th class="px-3 py-2 text-right font-medium">Б (г)</th>
					<th class="px-3 py-2 text-right font-medium">Ж (г)</th>
					<th class="px-3 py-2 text-right font-medium">У (г)</th>
					<th class="px-3 py-2 text-right font-medium">Съедено</th>
					<th class="px-3 py-2 text-right font-medium">Цена</th>
					<th class="px-3 py-2"></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($rows as $row): ?>
					<?php $product = $row['product']; $calc = $row['calc']; $index = $row['index']; ?>
					<?php if ($editProduct === $index): ?>
						<tr class="border-b border-blue-100 bg-blue-50/50">
							<td class="px-4 py-3" colspan="8">
								<form name="update_meal_template_product" id="form-update_meal_template_product-<?= $this->e((string) $id . '-' . $index) ?>" method="post" action="/templates" class="space-y-3">
									<?= csrf_field() ?>
									<input type="hidden" name="action" value="update_meal_template_product">
									<input type="hidden" name="id" value="<?= $this->e($id) ?>">
									<input type="hidden" name="index" value="<?= $index ?>">
									<?= $this->fetch('calorimetr-kit://components/template-product-fields', [
										'field' => 'product',
										'prefix' => 'tpl-' . $id . '-edit-' . $index,
										'product' => $product,
										'catalog' => $catalog,
									]) ?>
									<div class="flex gap-2">
										<button type="submit" class="rounded-lg bg-blue-600 px-4 py-1.5 text-xs font-medium text-white hover:bg-blue-700">Сохранить</button>
										<a href="/templates<?= $this->e($anchor) ?>" class="rounded-lg border border-gray-300 px-4 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">Отмена</a>
									</div>
								</form>
							</td>
						</tr>
					<?php else: ?>
						<tr class="border-b border-gray-50 transition-colors hover:bg-gray-50/50">
							<td class="px-4 py-2.5 font-medium"><?= $this->e((string) $product['name']) ?></td>
							<td class="px-3 py-2.5 text-right text-gray-600"><?= (int) round((float) $calc['calories']) ?></td>
							<td class="px-3 py-2.5 text-right text-gray-600"><?= (int) round((float) $calc['protein']) ?></td>
							<td class="px-3 py-2.5 text-right text-gray-600"><?= (int) round((float) $calc['fat']) ?></td>
							<td class="px-3 py-2.5 text-right text-gray-600"><?= (int) round((float) $calc['carbs']) ?></td>
							<td class="px-3 py-2.5 text-right font-medium text-gray-900"><?= calorimetr_kit_num($product['weight'], 2, true) ?>г</td>
							<td class="px-3 py-2.5 text-right text-gray-600"><?= calorimetr_kit_num((float) $calc['cost'], 2) ?>₽</td>
							<td class="px-3 py-2.5">
								<?php if ($confirmProduct === $index): ?>
									<div class="flex items-center justify-end gap-1">
										<form name="delete_meal_template_product" id="form-delete_meal_template_product-<?= $this->e((string) $id . '-' . $index) ?>" method="post" action="/templates">
											<?= csrf_field() ?>
											<input type="hidden" name="action" value="delete_meal_template_product">
											<input type="hidden" name="id" value="<?= $this->e($id) ?>">
											<input type="hidden" name="index" value="<?= $index ?>">
											<button type="submit" class="rounded bg-red-600 px-2 py-0.5 text-xs text-white hover:bg-red-700">Да</button>
										</form>
										<a href="/templates<?= $this->e($anchor) ?>" class="rounded px-2 py-0.5 text-xs text-gray-500 hover:bg-gray-100">Нет</a>
									</div>
								<?php else: ?>
									<div class="flex justify-end gap-1">
										<a href="/templates?product=<?= $this->e($encodedId) ?>&index=<?= $index ?><?= $this->e($anchor) ?>" class="rounded p-1 text-gray-400 transition-colors hover:bg-blue-50 hover:text-blue-600" aria-label="Редактировать"><?= calorimetr_kit_icon('pencil-thin', 'h-3.5 w-3.5') ?></a>
										<a href="/templates?delete-product=<?= $this->e($encodedId) ?>&index=<?= $index ?><?= $this->e($anchor) ?>" class="rounded p-1 text-gray-400 transition-colors hover:bg-red-50 hover:text-red-500" aria-label="Удалить"><?= calorimetr_kit_icon('x', 'h-3.5 w-3.5') ?></a>
									</div>
								<?php endif; ?>
							</td>
						</tr>
					<?php endif; ?>
				<?php endforeach; ?>

				<?php if ($adding): ?>
					<tr class="border-b border-blue-100 bg-blue-50/50">
						<td class="px-4 py-3" colspan="8">
							<form name="add_meal_template_product" id="form-add_meal_template_product-<?= $this->e((string) $id) ?>" method="post" action="/templates" class="space-y-3">
								<?= csrf_field() ?>
								<input type="hidden" name="action" value="add_meal_template_product">
								<input type="hidden" name="id" value="<?= $this->e($id) ?>">
								<?= $this->fetch('calorimetr-kit://components/template-product-fields', [
									'field' => 'product',
									'prefix' => 'tpl-' . $id . '-add',
									'product' => null,
									'catalog' => $catalog,
								]) ?>
								<div class="flex gap-2">
									<button type="submit" class="rounded-lg bg-blue-600 px-4 py-1.5 text-xs font-medium text-white hover:bg-blue-700">Сохранить</button>
									<a href="/templates<?= $this->e($anchor) ?>" class="rounded-lg border border-gray-300 px-4 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">Отмена</a>
								</div>
							</form>
						</td>
					</tr>
				<?php endif; ?>
			</tbody>
			<tfoot>
				<tr class="border-t border-gray-200 bg-gray-50/50 font-medium">
					<td class="px-4 py-2.5 text-sm text-gray-700">Итого</td>
					<td class="px-3 py-2.5 text-right text-sm text-gray-900"><?= calorimetr_kit_num($totals['calories']) ?><span class="text-xs text-gray-400">ккал</span></td>
					<td class="px-3 py-2.5 text-right text-sm text-gray-900"><?= (int) round($totals['protein']) ?><span class="text-xs text-gray-400">г</span></td>
					<td class="px-3 py-2.5 text-right text-sm text-gray-900"><?= (int) round($totals['fat']) ?><span class="text-xs text-gray-400">г</span></td>
					<td class="px-3 py-2.5 text-right text-sm text-gray-900"><?= (int) round($totals['carbs']) ?><span class="text-xs text-gray-400">г</span></td>
					<td class="px-3 py-2.5 text-right text-sm text-gray-900"><?= (int) round($totals['weight']) ?><span class="text-xs text-gray-400">г</span></td>
					<td class="px-3 py-2.5 text-right text-sm text-gray-900"><?= calorimetr_kit_num($totals['cost'], 2) ?><span class="text-xs text-gray-400">₽</span></td>
					<td class="px-3 py-2.5"></td>
				</tr>
			</tfoot>
		</table>
	</div>
</div>
