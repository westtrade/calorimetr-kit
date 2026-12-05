<?php

declare(strict_types=1);

/**
 * Поля продукта в шаблоне: подсказки из справочника и КБЖУ на 100 г.
 *
 * Одна строка ввода с подсказками (без подписи, `text-sm`) и семь числовых
 * полей (`text-xs`, `grid grid-cols-7 gap-2`). Раньше здесь были select
 * «Из справочника» и поле «Название» с подписями — строка выходила выше на
 * 60 px и ломала сетку карточки.
 *
 * Модель Alpine `row` инициализируется значениями строки: подсказка
 * заполняет её через `welbyPick()` (КБЖУ, вес упаковки, цена), а `name`
 * и `product_id` уходят на сервер скрытыми полями — у поля подсказок нет
 * `name`, иначе в форме появился бы дубль названия.
 *
 * @var string                   $field   имя группы полей: `products[0]`, `product`
 * @var string                   $prefix  префикс id, чтобы подписи не повторялись
 * @var array<string,mixed>|null $product значения строки; null — новая строка
 */

use Calorimetr\KitMath;

$field ??= 'product';
$prefix ??= 'product';
$product ??= null;

/** Модель Alpine: ключи совпадают с `welbyPick()`, значения — из строки. */
$row = [
	'productId' => (string) ($product['product_id'] ?? ''),
	'name' => (string) ($product['name'] ?? ''),
	'calories' => (float) ($product['calories'] ?? 0),
	'protein' => (float) ($product['protein'] ?? 0),
	'fat' => (float) ($product['fat'] ?? 0),
	'carbs' => (float) ($product['carbs'] ?? 0),
	'productWeight' => (float) ($product['product_weight'] ?? 0),
	'weight' => (float) ($product['weight'] ?? 0),
	'cost' => (float) ($product['cost'] ?? 0),
	'open' => false,
];

$rowJson = (string) json_encode(
	$row,
	JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP,
);

/** Семь числовых полей строки: ключ модели, ключ формы, подпись. */
$numeric = [
	['calories', 'calories', 'ккал/100г'],
	['protein', 'protein', 'Б (г/100г)'],
	['fat', 'fat', 'Ж (г/100г)'],
	['carbs', 'carbs', 'У (г/100г)'],
	['productWeight', 'product_weight', 'Вес продукта (г)'],
	['weight', 'weight', 'Съедено (г)'],
	['cost', 'cost', 'Цена (руб)'],
];
?>
<div class="space-y-3" x-data='{"row":<?= $rowJson ?>}'>
	<?= $this->fetch('calorimetr-kit://components/product-picker', ['model' => 'row']) ?>
	<?php /* Скрытые поля: у поля подсказок нет `name`, а сервер ждёт
	           `product[name]` и `product[product_id]`. Места они не занимают. */ ?>
	<input type="hidden" name="<?= $this->e($field) ?>[product_id]" x-model="row.productId">
	<input type="hidden" name="<?= $this->e($field) ?>[name]" x-model="row.name">
	<div class="grid grid-cols-7 gap-2">
		<?php foreach ($numeric as [$model, $key, $label]): ?>
			<div>
				<label for="<?= $this->e($prefix . '-' . $key) ?>" class="mb-0.5 block text-xs text-gray-500"><?= $this->e($label) ?></label>
				<input id="<?= $this->e($prefix . '-' . $key) ?>" type="text" inputmode="decimal" autocomplete="off" data-decimal name="<?= $this->e($field . '[' . $key . ']') ?>" x-model.number="row.<?= $this->e($model) ?>" class="w-full rounded-lg border border-gray-300 px-2 py-1.5 text-xs focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
			</div>
		<?php endforeach; ?>
	</div>
</div>
