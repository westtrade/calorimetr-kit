<?php

declare(strict_types=1);

/**
 * Поля справочника: КБЖУ на 100 г, вес упаковки, цена.
 *
 * Отличается от `calorimetr-kit://components/product-fields` (поля продукта в приёме пищи):
 * там есть «Съедено», здесь его нет — в справочнике хранится упаковка.
 *
 * @var string                    $prefix       префикс `id`, чтобы подписи не дублировались
 * @var array<string,mixed>|null  $product      продукт; null — новый
 * @var string|null               $bind         префикс Alpine-модели (`form.`) для `x-model`; null — без привязки
 * @var string|null               $disabledExpr условие Alpine, при котором поля КБЖУ недоступны
 */

use Calorimetr\KitMath;

$prefix ??= 'field';
$product ??= null;
$bind ??= null;
$disabledExpr ??= null;

// Два знака во всех полях: КБЖУ бывает дробным (белок 3.1), а `num()` с одним
// знаком молча округлил бы введённое 3.15 при следующем сохранении.
$values = [
	'calories' => $product === null ? '' : KitMath::num((float) $product['calories'], 2),
	'protein' => $product === null ? '' : KitMath::num((float) $product['protein'], 2),
	'fat' => $product === null ? '' : KitMath::num((float) $product['fat'], 2),
	'carbs' => $product === null ? '' : KitMath::num((float) $product['carbs'], 2),
	'weight' => $product === null ? '' : KitMath::num((float) $product['weight'], 2),
	'cost' => $product === null ? '' : KitMath::num((float) $product['cost'], 2),
];

$fields = [
	['calories', 'ккал/100г', true],
	['protein', 'Б (г/100г)', true],
	['fat', 'Ж (г/100г)', true],
	['carbs', 'У (г/100г)', true],
	['weight', 'Вес (г)', false],
	['cost', 'Цена (руб)', true],
];
?>
<div class="mb-3 grid grid-cols-2 gap-2">
	<?php foreach ($fields as [$field, $label, $macro]): ?>
		<?php
		$binding = $bind === null ? '' : ' x-model.number="' . $bind . $field . '"';
		$disabled = $macro && $disabledExpr !== null
			? ' :disabled="' . $disabledExpr . '" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none disabled:bg-gray-100 disabled:text-gray-500"'
			: ' class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"';
		?>
		<div>
			<label class="mb-1 block text-xs font-medium text-gray-600" for="<?= $this->e($prefix . '-' . $field) ?>"><?= $this->e($label) ?></label>
			<input
				id="<?= $this->e($prefix . '-' . $field) ?>"
				type="text"
				inputmode="decimal"
				autocomplete="off"
				data-decimal
				name="<?= $this->e($field) ?>"
				value="<?= $this->e($values[$field]) ?>"<?= $binding ?><?= $disabled ?>>
		</div>
	<?php endforeach; ?>
</div>

<?php
// Состав с этикетки: строка, а не рецепт — поэтому отдельное поле, а не
// `components` с граммами. Заполняют и упаковку, и то, что прочитал агент
// с фотографии состава.
$composition = $product === null ? '' : (string) ($product['composition'] ?? '');
?>
<div class="mb-3">
	<label class="mb-1 block text-xs font-medium text-gray-600" for="<?= $this->e($prefix . '-composition') ?>">Состав</label>
	<textarea
		id="<?= $this->e($prefix . '-composition') ?>"
		name="composition"
		rows="3"
		placeholder="Молоко, закваска, соль"
		class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"><?= $this->e($composition) ?></textarea>
	<p class="mt-1 text-xs text-gray-400">То, что напечатано на упаковке. Для составных блюд рецепт ниже.</p>
</div>
