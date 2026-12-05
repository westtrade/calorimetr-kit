<?php

declare(strict_types=1);

/**
 * Плейграунд UI: страница компонента.
 *
 * Слева — каталог целиком (группы и компоненты), справа — образцы выбранного
 * компонента. У каждого образца живой пример и его исходник: пример печатает
 * настоящий вызов `$this->fetch(...)` с данными из каталога, исходник строится
 * из тех же данных через `calorimetr_kit_sample_code()`. Поэтому страница показывает не
 * «как могло бы быть», а то, что уходит в продукт.
 *
 * Запись каталога с `kind => page` — страница самого кита («Токены»,
 * «Элементы»): содержимое рисует компонент, а не образцы. Таким страницам
 * передаются токены оформления из настройки `tokens`.
 *
 * Неизвестный slug — обычная 404, чтобы опечатка не выглядела как пустая
 * страница.
 *
 * @var array<string,mixed>  $route
 * @var array<string,string> $routeParams
 */

use Bolt\Core\Exception\PageNotFoundException;

$kit = \Calorimetr\Kit::catalog();
$slug = (string) ($routeParams['name'] ?? '');

$entry = null;

foreach (is_array($kit['groups'] ?? null) ? $kit['groups'] : [] as $group) {
	foreach ($group['items'] ?? [] as $item) {
		if (($item['slug'] ?? '') === $slug) {
			$entry = $item;
			break 2;
		}
	}
}

if ($entry === null) {
	throw new PageNotFoundException(\Calorimetr\Kit::url('/' . $slug));
}

$isPage = ($entry['kind'] ?? 'component') === 'page';

// Данные страниц самого кита: токены лежат отдельным файлом, потому что это
// договорённость об оформлении, а не демо-данные компонента.
$pageData = $isPage ? ['tokens' => \Calorimetr\Kit::tokens()] : [];

$samples = $entry['samples'] ?? [];

$title = (string) $entry['title'] . ' — ' . \Calorimetr\Kit::title();
$this->layout(\Calorimetr\Kit::layout(), ['title' => $title]);
$this->start('body');
?>
<div class="mx-auto max-w-6xl px-4 py-6">
	<?php /* На широком экране меню липнет под шапкой (48 px), на телефоне — обычная сетка сверху. */ ?>
	<div class="lg:flex lg:items-start lg:gap-8">
		<aside class="mb-4 lg:sticky lg:top-16 lg:mb-0 lg:w-56 lg:shrink-0">
			<a href="<?= $this->e(\Calorimetr\Kit::url()) ?>" class="mb-2 inline-flex items-center gap-1 text-xs text-gray-500 transition-colors hover:text-gray-900">
				<?= calorimetr_kit_icon('chevron-left', 'h-3.5 w-3.5') ?><span>Все компоненты</span>
			</a>
			<?= $this->insert('calorimetr-kit://kit/nav', ['groups' => $kit['groups'] ?? [], 'active' => $slug]) ?>
		</aside>

		<div class="min-w-0 flex-1">
			<div class="mb-4">
				<h1 class="text-2xl font-bold text-gray-900"><?= $this->e((string) $entry['title']) ?></h1>
				<p class="mt-0.5 text-sm text-gray-500"><?= $this->e((string) ($entry['note'] ?? '')) ?></p>
				<?php if (!$isPage): ?>
					<p class="mt-1 font-mono text-[11px] text-gray-400"><?= $this->e((string) $entry['component']) ?></p>
				<?php endif; ?>
			</div>

			<?php if ($isPage): ?>
				<?= $this->insert((string) $entry['component'], $pageData) ?>
			<?php elseif ($samples === []): ?>
				<p class="text-sm text-gray-400">У компонента нет образцов.</p>
			<?php else: ?>
				<?php foreach ($samples as $sample): ?>
					<?php
					$params = (array) ($sample['params'] ?? []);
					$xdata = (string) ($sample['xdata'] ?? '');
					$component = (string) $entry['component'];

					$this->insert('calorimetr-kit://kit/specimen', [
						'title' => $sample['title'],
						'note' => $sample['note'] ?? null,
						'code' => calorimetr_kit_sample_code($sample, $component),
						'body' => function () use ($component, $params, $xdata): void {
							if ($xdata !== '') {
								// `xdata` уже безопасен для атрибута: каталог собирает
								// его через `calorimetr_kit_js()`, который экранирует кавычки
								// сущностями.
								echo '<div x-data="' . $xdata . '">';
							}

							echo $this->fetch($component, $params);

							if ($xdata !== '') {
								echo '</div>';
							}
						},
					]);
					?>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php
$this->end();