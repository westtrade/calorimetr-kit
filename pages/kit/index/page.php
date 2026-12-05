<?php

declare(strict_types=1);

/**
 * Плейграунд UI: каталог компонентов проекта.
 *
 * Каталог приходит из `\Calorimetr\Kit::catalog()` — файл, который проект назвал
 * настройкой `catalog`. Группы и карточки строятся из него же, поэтому новый
 * компонент появляется в ките одной записью каталога, без правок этой страницы.
 *
 * @var array<string,mixed> $route
 */

$kit = \Calorimetr\Kit::catalog();
$groups = is_array($kit['groups'] ?? null) ? $kit['groups'] : [];

// Скрытые пункты (`hidden`) в списках не показываем: это страницы-инструменты
// вроде карты, куда ходят по прямой ссылке, а не раздел каталога. Группа,
// в которой не осталось видимых пунктов, тоже исчезает — иначе на индексе
// висели бы пустые заголовки.
foreach ($groups as $index => $group) {
	$groups[$index]['items'] = array_values(array_filter(
		$group['items'] ?? [],
		static fn (array $item): bool => empty($item['hidden']),
	));
}

$groups = array_values(array_filter($groups, static fn (array $group): bool => $group['items'] !== []));

$count = 0;

foreach ($groups as $group) {
	$count += count($group['items'] ?? []);
}

$title = (string) ($kit['title'] ?? \Calorimetr\Kit::title());
$this->layout(\Calorimetr\Kit::layout(), ['title' => $title]);
$this->start('body');
?>
<div class="mx-auto max-w-6xl px-4 py-6">
	<div class="mb-5">
		<h1 class="text-2xl font-bold text-gray-900"><?= $this->e($title) ?></h1>
		<p class="mt-0.5 text-sm text-gray-500"><?= $this->e((string) ($kit['lead'] ?? '')) ?></p>
		<p class="mt-1 text-xs text-gray-400">Компонентов и страниц: <?= $count ?></p>
	</div>

	<?php if ($groups === []): ?>
		<p class="text-sm text-gray-400">Каталог пуст: проект не настроил настройку `catalog` бандла `calorimetr-kit`.</p>
	<?php endif; ?>

	<div class="space-y-6">
		<?php foreach ($groups as $group): ?>
			<section data-kit-group>
				<div class="mb-2 flex items-baseline justify-between gap-3">
					<h2 class="text-sm font-semibold text-gray-900"><?= $this->e((string) ($group['title'] ?? '')) ?></h2>
					<span class="text-[11px] text-gray-400"><?= count($group['items'] ?? []) ?></span>
				</div>

				<div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
					<?php foreach ($group['items'] ?? [] as $item): ?>
						<?php $samples = $item['samples'] ?? []; ?>
						<a href="<?= $this->e(\Calorimetr\Kit::url('/' . $item['slug'])) ?>" class="flex flex-col rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition-colors hover:border-blue-300 hover:bg-blue-50/30">
							<span class="flex items-center gap-1.5">
								<span class="text-sm font-semibold text-gray-900"><?= $this->e((string) $item['title']) ?></span>
								<?php if (count($samples) > 1): ?>
									<span class="rounded-full bg-gray-100 px-1.5 py-0.5 text-[10px] font-medium text-gray-500"><?= count($samples) ?></span>
								<?php endif; ?>
							</span>
							<span class="mt-1 text-xs text-gray-500"><?= $this->e((string) ($item['note'] ?? '')) ?></span>
							<span class="mt-2 font-mono text-[10px] text-gray-400"><?= $this->e((string) $item['slug']) ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endforeach; ?>
	</div>
</div>
<?php
$this->end();