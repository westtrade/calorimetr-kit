<?php

declare(strict_types=1);

/**
 * Фото продукта и рецепт составного блюда.
 *
 * Живёт внутри формы с `x-data="productForm(...)"` и берёт её поля без
 * префикса: `newPhotos` (превью только что выбранных файлов).
 *
 * Фото — это список, а не одна картинка: у продукта их бывает до десяти
 * (`products.maxPhotos`) — состав на этикетке, вид упаковки, ещё
 * ракурсы. Оставшиеся отмечает `keep_photos[]`, новые приходят файлами
 * `new_photos[]`. Снятая галочка значит «удалить фото», поэтому удаление
 * работает и без JS.
 *
 * Поля рецепта показываются только у составного продукта (`x-show="composite"`):
 * обычному продукту «время готовки» и «как готовить» не к чему относиться.
 * Сохраняются они в тех же колонках — они есть у любой строки, просто пустые.
 *
 * @var string               $prefix  префикс id для полей формы
 * @var array<string,mixed>|null $product продукт при правке, `null` при создании
 */

$prefix ??= 'pr';
$product ??= null;

$instructions = $product === null ? '' : (string) ($product['instructions'] ?? '');
$cookMinutes = $product === null ? 0 : (int) ($product['cook_minutes'] ?? 0);

// Адреса кадров — данные проекта (`KitData`): в продукте первый отдаёт старый
// маршрут, остальные — `/products/<id>/image/<номер>`. У образца в ките id нет,
// и адресов тоже нет — превью там не нужны.
$photos = [];

if ($product !== null) {
	$productId = (string) ($product['id'] ?? '');

	foreach (array_values((array) \Calorimetr\KitData::get('products.photos', [$product])) as $at => $photo) {
		$photos[] = $photo + ['url' => $productId === '' ? '' : (string) \Calorimetr\KitData::get('products.photoUrl', [$product, (int) $at])];
	}
}

$limit = (int) \Calorimetr\KitData::get('products.maxPhotos');
?>
<div class="mb-3">
	<span class="mb-1 block text-xs font-medium text-gray-600">Фото<span class="text-gray-400"> — до <?= $limit ?></span></span>

	<?php // Галочка стоит внутри подписи: клик по снимку снимает и ставит её
	      // без единой строки JS, а снятая галочка уходит на сервер как
	      // «это фото удалить». Превью выбранных, но ещё не отправленных
	      // файлов — рядом: иначе человек не видит, что приложил, до сохранения. ?>
	<div class="mb-2 flex flex-wrap gap-2">
		<?php foreach ($photos as $photo): ?>
			<label class="relative block h-20 w-20 cursor-pointer overflow-hidden rounded-lg border border-gray-200 bg-gray-50"
				title="<?= ($photo['kind'] ?? '') === 'label' ? 'Состав' : 'Фото товара' ?>">
				<input type="checkbox" name="keep_photos[]" value="<?= $this->e((string) $photo['key']) ?>" checked class="peer sr-only">
				<img src="<?= $this->e((string) $photo['url']) ?>" alt=""
					class="h-full w-full object-cover opacity-40 transition-opacity peer-checked:opacity-100">
				<span class="pointer-events-none absolute inset-x-0 bottom-0 bg-red-600/85 py-0.5 text-center text-[10px] font-medium text-white peer-checked:hidden">Убрать</span>
			</label>
		<?php endforeach; ?>

		<template x-for="item in newPhotos" x-bind:key="item.url">
			<img x-bind:src="item.url" alt=""
				class="h-20 w-20 rounded-lg border border-blue-200 object-cover">
		</template>
	</div>

	<label for="<?= $this->e($prefix) ?>-photos"
		class="flex w-full cursor-pointer items-center gap-1.5 rounded-lg border border-dashed border-gray-300 px-2.5 py-2 text-xs text-gray-500 transition-colors hover:border-blue-400 hover:text-gray-700">
		<?= calorimetr_kit_icon('upload', 'h-3.5 w-3.5 shrink-0') ?>
		<span class="truncate" x-text="newPhotos.length > 0 ? 'Добавить ещё' : 'Добавить фото'">Добавить фото</span>
	</label>
	<input type="file" id="<?= $this->e($prefix) ?>-photos" name="new_photos[]" accept="image/*" multiple class="sr-only"
		x-ref="photos" x-on:change="pickPhotos($event)">

	<p class="mt-1 text-[11px] text-gray-400">JPG, PNG или WebP до 12 МБ. Можно выбрать несколько сразу. Большой снимок сожмётся сам.</p>
</div>

<div x-show="composite" x-cloak>
	<div class="mb-3">
		<label for="<?= $this->e($prefix) ?>-cook" class="mb-1 block text-xs font-medium text-gray-600">Время готовки</label>
		<div class="flex items-center gap-2">
			<input id="<?= $this->e($prefix) ?>-cook" type="text" inputmode="numeric" autocomplete="off" name="cook_minutes"
				value="<?= $cookMinutes > 0 ? $this->e((string) $cookMinutes) : '' ?>" placeholder="30"
				class="w-20 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
			<span class="text-xs text-gray-500">мин</span>
		</div>
	</div>
	<div class="mb-3">
		<label for="<?= $this->e($prefix) ?>-instructions" class="mb-1 block text-xs font-medium text-gray-600">Как готовить</label>
		<textarea id="<?= $this->e($prefix) ?>-instructions" name="instructions" rows="4"
			placeholder="Один шаг — одна строка"
			class="w-full resize-y rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"><?= $this->e($instructions) ?></textarea>
	</div>
</div>
