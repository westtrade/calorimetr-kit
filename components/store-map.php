<?php

declare(strict_types=1);

/**
 * Карта магазинов: тайлы OpenStreetMap и отметки точек.
 *
 * Своей карты у проекта нет, а ставить библиотеку карт ради одной страницы
 * дорого: тайлы — это обычные картинки 256×256 в проекции Меркатора, и
 * раскладка сводится к арифметике. Поэтому карта нарисована здесь же, на
 * `storeMap` из `kit.js`, без внешних скриптов и без ключей API.
 *
 * Тайлы грузятся с `tile.openstreetmap.org` по требованию, а не при открытии
 * страницы: раздел скрытый, и в дневнике за него ничего не платит. Если
 * тайлы не пришли (нет сети, блокировка), подложка остаётся серой, а отметки
 * всё равно стоят на своих местах — карта деградирует, а не ломается.
 *
 * @var list<array<string,mixed>> $stores магазины с координатами
 * @var string                    $height класс высоты контейнера
 */

$stores ??= [];
$height ??= 'h-72';

$points = [];

foreach ($stores as $store) {
	// Без координат точку не поставить: `null` — это не «ноль», а «не отмечен».
	if (($store['lat'] ?? null) === null || ($store['lon'] ?? null) === null) {
		continue;
	}

	$points[] = [
		'id' => (string) $store['id'],
		'name' => (string) $store['name'],
		'chain' => (string) ($store['chain_name'] ?? ''),
		'address' => (string) ($store['address'] ?? ''),
		'lat' => (float) $store['lat'],
		'lon' => (float) $store['lon'],
	];
}

$json = htmlspecialchars(
	(string) json_encode($points, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP),
	ENT_QUOTES,
);
?>
<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm"
	x-data="storeMap(<?= $json ?>)">
	<div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-gray-100 px-4 py-2">
		<h2 class="text-sm font-semibold text-gray-900">Карта магазинов</h2>
		<p class="text-xs text-gray-400">
			<span x-text="points.length + ' ' + (points.length === 1 ? 'точка' : 'точек')"></span>
			· тайлы © OpenStreetMap
		</p>
	</div>

	<div class="relative w-full overflow-hidden bg-gray-100 <?= $this->e($height) ?>" x-ref="canvas">
		<template x-for="tile in tiles" x-bind:key="tile.key">
			<img x-bind:src="tile.src" alt="" loading="lazy" draggable="false"
				class="pointer-events-none absolute select-none"
				x-bind:style="tile.style">
		</template>

		<template x-for="marker in markers" x-bind:key="marker.id">
			<div class="group absolute z-10 -translate-x-1/2 -translate-y-1/2" x-bind:style="marker.style">
				<span class="block h-3 w-3 rounded-full border-2 border-white bg-blue-600 shadow ring-1 ring-blue-600/30"></span>
				<span
					class="pointer-events-none absolute bottom-full left-1/2 z-20 mb-1 hidden -translate-x-1/2 rounded-lg bg-gray-900 px-2 py-1 text-[11px] whitespace-nowrap text-white shadow-lg group-hover:block"
					x-text="marker.title"></span>
			</div>
		</template>

		<div x-show="points.length === 0"
			class="absolute inset-0 flex flex-col items-center justify-center gap-1 text-center">
			<?= calorimetr_kit_icon('pin', 'h-6 w-6 text-gray-300', '1.5') ?>
			<p class="text-sm text-gray-500">Магазинов с координатами пока нет</p>
			<p class="text-xs text-gray-400">Впишите широту и долготу в карточке магазина.</p>
		</div>
	</div>
</div>
