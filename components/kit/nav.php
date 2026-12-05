<?php

declare(strict_types=1);

/**
 * Боковое меню плейграунда: группы и пункты каталога.
 *
 * Список приходит из каталога, второго списка нет — новая запись в каталоге
 * сразу появляется здесь и на индексе. Активный пункт подсвечен: по нему видно,
 * где находишься, без чтения адреса.
 *
 * На телефоне это `<details>`: несколько десятков ссылок в две колонки занимают
 * почти тысячу пикселей — весь первый экран, и до примера приходилось
 * прокручивать меню. Свёрнутое меню показывает одну строку, а на широком
 * экране те же ссылки стоят в липкой колонке слева. Разметка одна: список
 * собирается в буфер и печатается в обоих местах.
 *
 * @var list<array{title: string, items: list<array<string,mixed>>}> $groups
 * @var string|null $active slug текущей страницы
 */

$groups ??= [];
$active ??= null;

// Скрытые пункты (`hidden`) в меню не печатаем — так же, как на индексе:
// карта магазинов живёт по прямой ссылке и не занимает место в списке.
$groups = array_values(array_filter(array_map(
	static fn (array $group): array => $group + ['items' => array_values(array_filter(
		$group['items'] ?? [],
		static fn (array $item): bool => empty($item['hidden']),
	))],
	$groups,
), static fn (array $group): bool => $group['items'] !== []));

$total = 0;

foreach ($groups as $group) {
	$total += count($group['items'] ?? []);
}

ob_start();
?>
<?php foreach ($groups as $group): ?>
	<?php if (($group['items'] ?? []) === []) {
		continue;
	} ?>
	<div class="mb-4 last:mb-0">
		<div class="mb-1.5 text-[10px] font-semibold tracking-wider text-gray-400 uppercase"><?= $this->e($group['title']) ?></div>
		<ul class="grid grid-cols-2 gap-x-2 gap-y-0.5 lg:block">
			<?php foreach ($group['items'] as $item): ?>
				<?php $isActive = $item['slug'] === $active; ?>
				<li>
					<a
						href="<?= $this->e(\Calorimetr\Kit::url('/' . $item['slug'])) ?>"
						class="block rounded-lg px-2 py-1 transition-colors <?= $isActive ? 'bg-blue-50 font-medium text-blue-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' ?>"
						<?= $isActive ? 'aria-current="page"' : '' ?>
					><?= $this->e($item['title']) ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endforeach; ?>
<?php $list = (string) ob_get_clean(); ?>
<nav class="text-sm" aria-label="Компоненты UI-кита">
	<details class="rounded-xl border border-gray-200 bg-white px-3 py-2 lg:hidden">
		<summary class="text-xs font-medium text-gray-600">Все компоненты и страницы (<?= $total ?>)</summary>
		<div class="mt-3"><?= $list ?></div>
	</details>

	<div class="hidden lg:block"><?= $list ?></div>
</nav>