<?php

declare(strict_types=1);

/**
 * Строка продукта: подсказка из справочника, КБЖУ на 100 г, вес упаковки,
 * съедено, цена, живой расчёт и удаление строки.
 *
 * Один компонент на три места с одним и тем же набором полей: форма приёма
 * (`grid grid-cols-4` + `grid grid-cols-3`, поля `text-sm`) и строки
 * правки/добавления внутри карточки приёма (`grid grid-cols-7`, поля
 * `text-xs`).
 *
 * @var string      $model        выражение Alpine с полями продукта
 * @var string|null $nameTemplate шаблон `name` для цикла (`products[${i}][%s]`); null — статические имена
 * @var string|null $idPrefix     префикс `id`/`for`; null — `id` собирается из `<model>.id`
 * @var bool        $removable    показывать «Удалить продукт»
 * @var string|null $removableExpr условие Alpine для кнопки удаления (null — всегда)
 * @var string      $size         размер полей: `text-sm` или `text-xs`
 * @var bool        $preview      показывать плашку «Итого:»
 * @var string      $layout       `form` — 4+3 поля (форма приёма), `card` — 7 в ряд (карточка)
 */

$model ??= 'row';
$nameTemplate ??= null;
$idPrefix ??= null;
$removable ??= false;
$removableExpr ??= null;
$size ??= 'text-sm';
$preview ??= true;
$layout ??= 'form';

$field = static fn (string $key): string => $nameTemplate === null
	? 'name="' . $key . '"'
	: ':name="`' . sprintf($nameTemplate, $key) . '`"';

/**
 * Имя поля в POST.
 *
 * В модели Alpine поле называется `productWeight` (так его ждёт `welbyPreview`
 * и `calorimetr_kit_product_json()`), а сервер читает `product_weight` — как в БД и в
 * остальных формах. Без перевода вес упаковки приезжал нулём, и цена считалась
 * за всю упаковку вместо съеденного.
 */
$postKey = static fn (string $key): string => $key === 'productWeight' ? 'product_weight' : $key;

$input = static function (string $key, string $label) use ($model, $field, $postKey, $idPrefix, $size): string {
	$domId = $idPrefix === null ? ' :id="\'' . $key . '-\' + ' . $model . '.id"' : ' id="' . $idPrefix . '-' . $key . '"';
	$domFor = $idPrefix === null ? ' :for="\'' . $key . '-\' + ' . $model . '.id"' : ' for="' . $idPrefix . '-' . $key . '"';

	return '<div>'
		. '<label' . $domFor . ' class="mb-0.5 block text-xs text-gray-500">' . htmlspecialchars($label, ENT_QUOTES) . '</label>'
		. '<input' . $domId . ' type="text" inputmode="decimal" autocomplete="off" data-decimal ' . $field($postKey($key)) . ' x-model.number="' . htmlspecialchars($model, ENT_QUOTES) . '.' . $key . '" class="w-full rounded-lg border border-gray-300 px-2 py-1.5 ' . htmlspecialchars($size, ENT_QUOTES) . ' focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">'
		. '</div>';
};
?>
<div<?= $layout === 'card' ? '' : ' class="mb-3"' ?>>
	<?= $this->fetch('calorimetr-kit://components/product-picker', ['model' => $model]) ?>
	<?php /* Название вводится в поле подсказок, а у него нет `name`: без скрытого
	           поля сервер не узнает, какой продукт выбрали, и форма уедет в
	           «Добавьте хотя бы один продукт». Скрытый input не занимает места,
	           поэтому пиксельная раскладка не меняется. */ ?>
	<input type="hidden" <?= $field('name') ?> x-model="<?= $this->e($model) ?>.name">
</div>
<?php if ($layout === 'card'): ?>
	<div class="grid grid-cols-7 gap-2">
		<?= $input('calories', 'ккал/100г') ?>
		<?= $input('protein', 'Б (г/100г)') ?>
		<?= $input('fat', 'Ж (г/100г)') ?>
		<?= $input('carbs', 'У (г/100г)') ?>
		<?= $input('productWeight', 'Вес продукта (г)') ?>
		<?= $input('weight', 'Съедено (г)') ?>
		<?= $input('cost', 'Цена (руб)') ?>
	</div>
<?php else: ?>
	<div class="grid grid-cols-4 gap-2">
		<?= $input('calories', 'ккал/100г') ?>
		<?= $input('protein', 'Б (г/100г)') ?>
		<?= $input('fat', 'Ж (г/100г)') ?>
		<?= $input('carbs', 'У (г/100г)') ?>
	</div>
	<div class="mt-3 grid grid-cols-3 gap-2">
		<?= $input('productWeight', 'Вес продукта (г)') ?>
		<?= $input('weight', 'Съедено (г)') ?>
		<?= $input('cost', 'Цена (руб)') ?>
	</div>
<?php endif; ?>
<?php if ($preview): ?>
	<div x-show="<?= $this->e($model) ?>.weight > 0" x-cloak class="mt-3 flex items-center gap-3 rounded-lg bg-green-50 px-3 py-2 text-xs text-green-700">
		<span class="font-medium">Итого:</span>
		<span x-text="welbyNum(welbyPreview(<?= $this->e($model) ?>).calories) + 'ккал'"></span>
		<span x-text="'Б' + welbyPreview(<?= $this->e($model) ?>).protein + 'г'"></span>
		<span x-text="'Ж' + welbyPreview(<?= $this->e($model) ?>).fat + 'г'"></span>
		<span x-text="'У' + welbyPreview(<?= $this->e($model) ?>).carbs + 'г'"></span>
		<span x-text="welbyNum(welbyPreview(<?= $this->e($model) ?>).cost, 2) + '₽'"></span>
	</div>
<?php endif; ?>
<?php if ($removable): ?>
	<button
		type="button"
		@click="remove(<?= $this->e($model) ?>.id)"
		<?php if (($removableExpr ?? null) !== null): ?>x-show="<?= $this->e($removableExpr) ?>"<?php endif; ?>
		class="mt-3 text-xs text-gray-400 transition-colors hover:text-red-500">Удалить продукт</button>
<?php endif; ?>
