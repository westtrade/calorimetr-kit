<?php

declare(strict_types=1);

/**
 * Строка продукта в форме создания шаблона: `ProductSelect` + семь полей.
 *
 * Подсказка справочника, `grid-cols-7` с КБЖУ, весом упаковки, съеденным и
 * ценой. В форме приёма под полями есть зелёный итог, в форме дня его нет:
 * у дня итог считается по всем приёмам сразу.
 *
 * @var string      $model         выражение Alpine со строкой, обычно `row`
 * @var string|null $nameTemplate  шаблон `name` с `%s` вместо поля; null — без `name`
 * @var bool        $preview       показывать зелёный «Итого»
 * @var string|null $removableExpr условие показа «Удалить продукт»
 * @var string|null $removeClick   выражение Alpine для удаления строки
 */

$model ??= 'row';
$nameTemplate ??= null;
$preview ??= false;
$removableExpr ??= null;
$removeClick ??= null;

/** `name` поля строки: `products[' + i + '][calories]` в `x-for`. */
$name = static function (string $key) use ($nameTemplate): string {
	// Выражение Alpine, а не готовая строка: `'products[' + i + '][calories]'`.
	return $nameTemplate === null ? '' : ' :name="\'' . str_replace('%s', $key, $nameTemplate) . '\'"';
};

/**
 * Поле КБЖУ: подпись сверху, поле со значением из строки.
 *
 * `type="text" inputmode="decimal"` вместо `type="number"`: числовое поле
 * выбрасывает запятую, и «белок 3,1» в него не ввести. Точку и запятую
 * нормализует слушатель `[data-decimal]` из `static/kit.js` — в фазе
 * перехвата, чтобы `x-model` прочитал уже исправленное значение.
 */
$field = static function (string $key, string $label) use ($model, $name): string {
	// Сервер ждёт `product_weight`, а в строке поле называется `productWeight`.
	$postKey = $key === 'productWeight' ? 'product_weight' : $key;

	return '<div>'
		. '<label class="mb-0.5 block text-xs text-gray-500">' . htmlspecialchars($label, ENT_QUOTES) . '</label>'
		. '<input type="text" inputmode="decimal" autocomplete="off" data-decimal' . $name($postKey) . ' x-model.number="' . $model . '.' . $key . '"'
		. ' class="w-full rounded-lg border border-gray-300 px-2 py-1.5 text-xs focus:border-blue-500 focus:outline-none">'
		. '</div>';
};
?>
<div class="mb-2">
	<?= $this->fetch('calorimetr-kit://components/product-picker', ['model' => $model]) ?>
	<?php if ($nameTemplate !== null): ?>
		<input type="hidden"<?= $name('product_id') ?> :value="<?= $this->e($model) ?>.productId">
		<input type="hidden"<?= $name('name') ?> :value="<?= $this->e($model) ?>.name">
	<?php endif; ?>
</div>
<div class="grid grid-cols-7 gap-2">
	<?= $field('calories', 'ккал/100г') ?>
	<?= $field('protein', 'Б (г/100г)') ?>
	<?= $field('fat', 'Ж (г/100г)') ?>
	<?= $field('carbs', 'У (г/100г)') ?>
	<?= $field('productWeight', 'Вес продукта (г)') ?>
	<?= $field('weight', 'Съедено (г)') ?>
	<?= $field('cost', 'Цена (руб)') ?>
</div>
<?php if ($preview): ?>
	<div x-show="<?= $this->e($model) ?>.weight > 0" x-cloak class="mt-2 flex items-center gap-3 rounded-lg bg-green-50 px-3 py-1.5 text-xs text-green-700">
		<span class="font-medium">Итого:</span>
		<span x-text="welbyNum(welbyPreview(<?= $this->e($model) ?>).calories) + 'ккал'"></span>
		<span x-text="'Б' + welbyPreview(<?= $this->e($model) ?>).protein + 'г'"></span>
		<span x-text="'Ж' + welbyPreview(<?= $this->e($model) ?>).fat + 'г'"></span>
		<span x-text="'У' + welbyPreview(<?= $this->e($model) ?>).carbs + 'г'"></span>
		<span x-text="welbyNum(welbyPreview(<?= $this->e($model) ?>).cost, 2) + '₽'"></span>
	</div>
<?php endif; ?>
<?php if ($removableExpr !== null): ?>
	<button type="button" x-show="<?= $this->e($removableExpr) ?>" x-cloak @click="<?= $this->e((string) $removeClick) ?>" class="mt-2 text-xs text-gray-400 hover:text-red-500">Удалить продукт</button>
<?php endif; ?>
