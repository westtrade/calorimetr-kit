<?php

declare(strict_types=1);

/**
 * Поля продукта в приёме пищи: название и КБЖУ на 100 г, вес упаковки, съедено, цена.
 *
 * Один компонент на обе строки — редактирование существующего продукта и
 * ручное добавление нового: набор полей у них одинаковый.
 *
 * @var string                    $prefix  префикс `id`/`for`, чтобы подписи не дублировались
 * @var array<string,mixed>|null  $product продукт строки; null — новый
 * @var string                    $name    название по умолчанию
 */

use Calorimetr\KitMath;

$prefix ??= 'field';
$product ??= null;
$name ??= '';

// В поле правки — до двух знаков и без хвостовых нулей: `KitMath::num()`
// по умолчанию округляет до одного знака, и введённые 3.15 при следующем
// сохранении молча стали бы 3.2.
$values = [
	'name' => (string) ($product['name'] ?? $name),
	'calories' => KitMath::num((float) ($product['calories'] ?? 0), 2),
	'protein' => KitMath::num((float) ($product['protein'] ?? 0), 2),
	'fat' => KitMath::num((float) ($product['fat'] ?? 0), 2),
	'carbs' => KitMath::num((float) ($product['carbs'] ?? 0), 2),
	'product_weight' => KitMath::num((float) ($product['product_weight'] ?? 0), 2),
	'weight' => KitMath::num((float) ($product['weight'] ?? 0), 2),
	'cost' => KitMath::num((float) ($product['cost'] ?? 0), 2),
];

$fields = [
	['calories', 'ккал/100г'],
	['protein', 'Б (г/100г)'],
	['fat', 'Ж (г/100г)'],
	['carbs', 'У (г/100г)'],
	['product_weight', 'Вес продукта (г)'],
	['weight', 'Съедено (г)'],
	['cost', 'Цена (руб)'],
];
?>
<div class="space-y-3">
	<div>
		<label class="field-label" for="<?= $this->e($prefix) ?>-name">Название</label>
		<input id="<?= $this->e($prefix) ?>-name" name="name" required value="<?= $this->e($values['name']) ?>" class="field-input" placeholder="Например, творог 5%">
	</div>
	<div class="grid grid-cols-7 gap-2">
		<?php foreach ($fields as [$field, $label]): ?>
			<div>
				<label class="field-label" for="<?= $this->e($prefix . '-' . $field) ?>"><?= $this->e($label) ?></label>
				<input
					id="<?= $this->e($prefix . '-' . $field) ?>"
					type="text"
					inputmode="decimal"
					autocomplete="off"
					data-decimal
					name="<?= $this->e($field) ?>"
					value="<?= $this->e($values[$field]) ?>"
					class="field-input">
			</div>
		<?php endforeach; ?>
	</div>
</div>
