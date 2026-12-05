<?php

declare(strict_types=1);

/**
 * Карточка шаблона дня: приёмы пищи с продуктами внутри.
 *
 * Раскрытый приём, правка и подтверждения
 * живут в адресе (`?open=`, `?add=`, `?product=`, `?delete-meal=`,
 * `?delete-product=`), сами действия — POST-формы.
 *
 * @var array<string,mixed>       $template            шаблон: id, name, meals
 * @var list<array<string,mixed>> $catalog             справочник продуктов
 * @var bool                      $editing             открыта правка названия
 * @var bool                      $addingMeal          открыта строка нового приёма
 * @var int|null                  $addingProduct       индекс приёма, куда добавляем продукт
 * @var int|null                  $openMeal            индекс раскрытого приёма
 * @var int|null                  $editMeal            индекс приёма с правкой продукта
 * @var int|null                  $editProduct         индекс продукта в правке
 * @var bool                      $confirmDelete       подтверждение удаления шаблона
 * @var int|null                  $confirmMeal         индекс приёма в подтверждении удаления
 * @var int|null                  $confirmProductMeal  индекс приёма подтверждаемого продукта
 * @var int|null                  $confirmProduct      индекс подтверждаемого продукта
 */

use Calorimetr\KitMath;

$catalog ??= [];
$editing ??= false;
$addingMeal ??= false;
$addingProduct ??= null;
$openMeal ??= null;
$editMeal ??= null;
$editProduct ??= null;
$confirmDelete ??= false;
$confirmMeal ??= null;
$confirmProductMeal ??= null;
$confirmProduct ??= null;

$id = (string) $template['id'];
$encodedId = rawurlencode($id);
$anchor = '#template-' . $id;
$mealCount = count((array) $template['meals']);

// Приёмы показываются по убыванию времени, а индекс в форме остаётся
// индексом в сохранённом шаблоне.
$meals = [];
foreach (array_values((array) $template['meals']) as $index => $meal) {
	$meal = (array) $meal;
	$products = array_values((array) ($meal['products'] ?? []));
	$rows = [];

	foreach ($products as $productIndex => $product) {
		$product = (array) $product;
		$rows[] = [
			'index' => $productIndex,
			'product' => $product,
			'calc' => KitMath::row($product),
		];
	}

	$meals[] = [
		'index' => $index,
		'time' => (string) ($meal['time'] ?? ''),
		'rows' => $rows,
		'totals' => KitMath::totals($products),
	];
}

usort($meals, static fn (array $a, array $b): int => strcmp($b['time'], $a['time']));

// Итоги дня: сумма уже округлённых итогов приёмов — ровно тех чисел, что
// висят строкой «Итого» в каждом приёме. Считать заново от продуктов нельзя:
// «Итого за день» разошлось бы с суммой строк на единицу.
$dayTotals = ['calories' => 0.0, 'protein' => 0.0, 'fat' => 0.0, 'carbs' => 0.0, 'cost' => 0.0, 'weight' => 0.0];

foreach ($meals as $meal) {
	foreach ($meal['totals'] as $key => $value) {
		$dayTotals[$key] += (float) $value;
	}
}
?>
<div id="template-<?= $this->e($id) ?>" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
	<div class="flex items-center justify-between gap-2 border-b border-gray-100 bg-gray-50/50 px-4 py-3">
		<?php // Слева — имя, КБЖУ дня и число приёмов. На телефоне они
		// переносятся строками: в одну строку рядом с кнопками не влезают. ?>
		<div class="flex min-w-0 flex-wrap items-center gap-x-2 gap-y-1">
			<?php if ($editing): ?>
				<form name="update_day_template" id="form-update_day_template-<?= $this->e((string) $id) ?>" method="post" action="/templates" class="flex items-center gap-2">
					<?= csrf_field() ?>
					<input type="hidden" name="action" value="update_day_template">
					<input type="hidden" name="id" value="<?= $this->e($id) ?>">
					<input type="text" name="name" required value="<?= $this->e((string) $template['name']) ?>" class="rounded-lg border border-gray-300 px-2 py-1 text-sm font-semibold focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
					<button type="submit" class="rounded-lg bg-blue-600 px-2 py-1 text-xs font-medium text-white hover:bg-blue-700">OK</button>
					<a href="/templates<?= $this->e($anchor) ?>" class="rounded-lg px-2 py-1 text-xs font-medium text-gray-500 hover:bg-gray-100">Отмена</a>
				</form>
			<?php else: ?>
				<a href="/templates?edit=<?= $this->e($encodedId) ?><?= $this->e($anchor) ?>" class="flex items-center gap-1.5 rounded-lg px-2 py-1 text-center text-sm font-semibold transition-colors hover:bg-gray-100 hover:text-blue-600">
					<?= $this->e((string) $template['name']) ?>
					<?= calorimetr_kit_icon('pencil-thin', 'h-3 w-3 text-gray-400') ?>
				</a>
			<?php endif; ?>
			<?php // КБЖУ дня и стоимость — до числа приёмов: по ним видно, что за день. ?>
			<?php if ($mealCount > 0): ?>
				<span class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs tabular-nums text-gray-500" title="КБЖУ дня и стоимость продуктов">
					<span class="font-medium text-gray-700"><?= calorimetr_kit_num($dayTotals['calories']) ?><span class="text-[10px] text-gray-400">ккал</span></span>
					<span>Б <?= (int) round($dayTotals['protein']) ?></span>
					<span>Ж <?= (int) round($dayTotals['fat']) ?></span>
					<span>У <?= (int) round($dayTotals['carbs']) ?></span>
					<span class="text-gray-400">·</span>
					<span class="font-medium text-gray-700"><?= calorimetr_kit_num($dayTotals['cost'], 2) ?><span class="text-[10px] text-gray-400">₽</span></span>
				</span>
			<?php endif; ?>
			<span class="text-xs text-gray-400">· <?= $mealCount ?> приём(ов)</span>
		</div>
		<div class="flex gap-2">
			<a href="<?= $addingMeal ? '/templates' . $this->e($anchor) : '/templates?add-meal=' . $this->e($encodedId) . $this->e($anchor) ?>" class="rounded-lg bg-blue-50 px-3 py-1.5 text-center text-xs font-medium text-blue-700 transition-colors hover:bg-blue-100">
				<?= $addingMeal ? 'Скрыть' : '+ Приём пищи' ?>
			</a>
			<?php if ($confirmDelete): ?>
				<div class="flex items-center gap-1">
					<form name="delete_day_template" id="form-delete_day_template-<?= $this->e((string) $id) ?>" method="post" action="/templates">
						<?= csrf_field() ?>
						<input type="hidden" name="action" value="delete_day_template">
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

	<?php if ($addingMeal): ?>
		<div class="border-b border-gray-100 bg-blue-50/30 px-4 py-3">
			<form name="add_day_template_meal" id="form-add_day_template_meal-<?= $this->e((string) $id) ?>" method="post" action="/templates" class="flex items-center gap-3">
				<?= csrf_field() ?>
				<input type="hidden" name="action" value="add_day_template_meal">
				<input type="hidden" name="id" value="<?= $this->e($id) ?>">
				<label for="dt-<?= $this->e($id) ?>-new-time" class="text-xs font-medium text-gray-600">Время:</label>
				<input id="dt-<?= $this->e($id) ?>-new-time" type="time" name="time" required class="rounded-lg border border-gray-300 px-2 py-1.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
				<button type="submit" class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700">Добавить</button>
			</form>
		</div>
	<?php endif; ?>

	<div class="divide-y divide-gray-100">
		<?php foreach ($meals as $meal): ?>
			<?php
			$mealIndex = $meal['index'];
			// Правка и добавление продукта сами раскрывают приём: иначе форма
			// открывалась бы вне видимой части карточки.
			$isOpen = $openMeal === $mealIndex
				|| $addingProduct === $mealIndex
				|| $editMeal === $mealIndex
				|| $confirmProductMeal === $mealIndex;
			?>
			<div>
				<div class="flex items-center justify-between bg-gray-50/30 px-4 py-2">
					<div class="flex items-center gap-2">
						<a href="<?= $isOpen ? '/templates' . $this->e($anchor) : '/templates?open=' . $this->e($encodedId) . '&meal=' . $mealIndex . $this->e($anchor) ?>" class="flex items-center gap-1.5 rounded-lg px-2 py-1 text-sm font-semibold transition-colors hover:bg-gray-100">
							<?= $this->e($meal['time']) ?>
							<?= calorimetr_kit_icon('chevron-down', $isOpen ? 'h-3 w-3 rotate-180 text-gray-400 transition-transform' : 'h-3 w-3 text-gray-400 transition-transform') ?>
						</a>
						<span class="text-xs text-gray-400"><?= calorimetr_kit_num($meal['totals']['calories']) ?>ккал · <?= calorimetr_kit_num($meal['totals']['weight']) ?>г</span>
					</div>
					<?php if ($confirmMeal === $mealIndex): ?>
						<div class="flex items-center gap-1">
							<form name="delete_day_template_meal" id="form-delete_day_template_meal-<?= $this->e((string) $id . '-' . $mealIndex) ?>" method="post" action="/templates">
								<?= csrf_field() ?>
								<input type="hidden" name="action" value="delete_day_template_meal">
								<input type="hidden" name="id" value="<?= $this->e($id) ?>">
								<input type="hidden" name="meal" value="<?= $mealIndex ?>">
								<button type="submit" class="rounded bg-red-600 px-2 py-0.5 text-xs text-white hover:bg-red-700">Да</button>
							</form>
							<a href="/templates<?= $this->e($anchor) ?>" class="rounded px-2 py-0.5 text-xs text-gray-500 hover:bg-gray-100">Нет</a>
						</div>
					<?php else: ?>
						<div class="flex gap-1">
							<a href="/templates?add=<?= $this->e($encodedId) ?>&meal=<?= $mealIndex ?><?= $this->e($anchor) ?>" class="rounded-lg bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 hover:bg-blue-100">+ Продукт</a>
							<a href="/templates?delete-meal=<?= $this->e($encodedId) ?>&meal=<?= $mealIndex ?><?= $this->e($anchor) ?>" class="flex h-6 items-center justify-center rounded p-1 text-gray-400 hover:bg-red-50 hover:text-red-500" aria-label="Удалить приём">
								<?= calorimetr_kit_icon('x', 'h-3.5 w-3.5') ?>
							</a>
						</div>
					<?php endif; ?>
				</div>

				<?php if ($isOpen): ?>
					<div class="px-4 py-2">
						<table class="w-full text-sm">
							<thead>
								<tr class="text-left text-xs text-gray-400">
									<th class="px-2 py-1 font-medium">Продукт</th>
									<th class="px-2 py-1 text-right font-medium">ккал</th>
									<th class="px-2 py-1 text-right font-medium">Б</th>
									<th class="px-2 py-1 text-right font-medium">Ж</th>
									<th class="px-2 py-1 text-right font-medium">У</th>
									<th class="px-2 py-1 text-right font-medium">Съедено</th>
									<th class="px-2 py-1 text-right font-medium">Цена</th>
									<th class="px-2 py-1"></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($meal['rows'] as $row): ?>
									<?php $product = $row['product']; $calc = $row['calc']; $productIndex = $row['index']; ?>
									<?php if ($editMeal === $mealIndex && $editProduct === $productIndex): ?>
										<tr class="border-t border-blue-100 bg-blue-50/50">
											<td class="px-2 py-2" colspan="8">
												<form name="update_day_template_product" id="form-update_day_template_product-<?= $this->e((string) $id . '-' . $mealIndex . '-' . $productIndex) ?>" method="post" action="/templates" class="space-y-2">
													<?= csrf_field() ?>
													<input type="hidden" name="action" value="update_day_template_product">
													<input type="hidden" name="id" value="<?= $this->e($id) ?>">
													<input type="hidden" name="meal" value="<?= $mealIndex ?>">
													<input type="hidden" name="index" value="<?= $productIndex ?>">
													<?= $this->fetch('calorimetr-kit://components/template-product-fields', [
														'field' => 'product',
														'prefix' => 'dt-' . $id . '-' . $mealIndex . '-edit-' . $productIndex,
														'product' => $product,
														'catalog' => $catalog,
													]) ?>
													<div class="flex gap-2">
														<button type="submit" class="rounded-lg bg-blue-600 px-3 py-1 text-xs font-medium text-white hover:bg-blue-700">Сохранить</button>
														<a href="/templates<?= $this->e($anchor) ?>" class="rounded-lg border border-gray-300 px-3 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50">Отмена</a>
													</div>
												</form>
											</td>
										</tr>
									<?php else: ?>
										<tr class="border-t border-gray-50 hover:bg-gray-50/50">
											<td class="px-2 py-1.5 font-medium"><?= $this->e((string) $product['name']) ?></td>
											<td class="px-2 py-1.5 text-right text-gray-600"><?= (int) round((float) $calc['calories']) ?></td>
											<td class="px-2 py-1.5 text-right text-gray-600"><?= (int) round((float) $calc['protein']) ?></td>
											<td class="px-2 py-1.5 text-right text-gray-600"><?= (int) round((float) $calc['fat']) ?></td>
											<td class="px-2 py-1.5 text-right text-gray-600"><?= (int) round((float) $calc['carbs']) ?></td>
											<td class="px-2 py-1.5 text-right font-medium text-gray-900"><?= calorimetr_kit_num($product['weight'], 2, true) ?>г</td>
											<td class="px-2 py-1.5 text-right text-gray-600"><?= calorimetr_kit_num((float) $calc['cost'], 2) ?>₽</td>
											<td class="px-2 py-1.5">
												<?php if ($confirmProductMeal === $mealIndex && $confirmProduct === $productIndex): ?>
													<div class="flex items-center justify-end gap-1">
														<form name="delete_day_template_product" id="form-delete_day_template_product-<?= $this->e((string) $id . '-' . $mealIndex . '-' . $productIndex) ?>" method="post" action="/templates">
															<?= csrf_field() ?>
															<input type="hidden" name="action" value="delete_day_template_product">
															<input type="hidden" name="id" value="<?= $this->e($id) ?>">
															<input type="hidden" name="meal" value="<?= $mealIndex ?>">
															<input type="hidden" name="index" value="<?= $productIndex ?>">
															<button type="submit" class="rounded bg-red-600 px-2 py-0.5 text-xs text-white hover:bg-red-700">Да</button>
														</form>
														<a href="/templates?open=<?= $this->e($encodedId) ?>&meal=<?= $mealIndex ?><?= $this->e($anchor) ?>" class="rounded px-2 py-0.5 text-xs text-gray-500 hover:bg-gray-100">Нет</a>
													</div>
												<?php else: ?>
													<div class="flex justify-end gap-1">
														<a href="/templates?product=<?= $this->e($encodedId) ?>&meal=<?= $mealIndex ?>&index=<?= $productIndex ?><?= $this->e($anchor) ?>" class="rounded p-1 text-gray-400 hover:bg-blue-50 hover:text-blue-600" aria-label="Редактировать"><?= calorimetr_kit_icon('pencil-thin', 'h-3 w-3') ?></a>
														<a href="/templates?delete-product=<?= $this->e($encodedId) ?>&meal=<?= $mealIndex ?>&index=<?= $productIndex ?><?= $this->e($anchor) ?>" class="rounded p-1 text-gray-400 hover:bg-red-50 hover:text-red-500" aria-label="Удалить"><?= calorimetr_kit_icon('x', 'h-3 w-3') ?></a>
													</div>
												<?php endif; ?>
											</td>
										</tr>
									<?php endif; ?>
								<?php endforeach; ?>

								<?php if ($addingProduct === $mealIndex): ?>
									<tr class="border-t border-blue-100 bg-blue-50/50">
										<td class="px-2 py-2" colspan="8">
											<form name="add_day_template_product" id="form-add_day_template_product-<?= $this->e((string) $id . '-' . $mealIndex) ?>" method="post" action="/templates" class="space-y-2">
												<?= csrf_field() ?>
												<input type="hidden" name="action" value="add_day_template_product">
												<input type="hidden" name="id" value="<?= $this->e($id) ?>">
												<input type="hidden" name="meal" value="<?= $mealIndex ?>">
												<?= $this->fetch('calorimetr-kit://components/template-product-fields', [
													'field' => 'product',
													'prefix' => 'dt-' . $id . '-' . $mealIndex . '-add',
													'product' => null,
													'catalog' => $catalog,
												]) ?>
												<div class="flex gap-2">
													<button type="submit" class="rounded-lg bg-blue-600 px-3 py-1 text-xs font-medium text-white hover:bg-blue-700">Сохранить</button>
													<a href="/templates?open=<?= $this->e($encodedId) ?>&meal=<?= $mealIndex ?><?= $this->e($anchor) ?>" class="rounded-lg border border-gray-300 px-3 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50">Отмена</a>
												</div>
											</form>
										</td>
									</tr>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>

		<?php if ($meals === []): ?>
			<div class="px-4 py-8 text-center text-sm text-gray-400">
				Нет приёмов пищи. Добавьте первый приём кнопкой выше.
			</div>
		<?php endif; ?>
	</div>
</div>
