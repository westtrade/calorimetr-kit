<?php

declare(strict_types=1);

/**
 * Страница «Токены» кита: роли оформления и классы, которыми они делаются.
 *
 * Отдельного файла токенов у проекта может не быть — оформление целиком на
 * Tailwind, поэтому страница показывает не переменные, а пары «роль → класс».
 * Живой пример и есть носитель класса: он сам попадает в сборку Tailwind
 * (у каждого проекта свой `@source`, и по бандлу кита тоже), поэтому класс,
 * показанный здесь, гарантированно существует в собранном CSS.
 *
 * Скопировать класс можно кнопкой: она помечена `data-copy`, а копирование и
 * подсветку «скопировано» берёт на себя скрипт страницы.
 *
 * @var list<array{title: string, note: string, items: list<array{name: string, class: string, kind: string, note?: string}>}> $tokens
 */

$tokens ??= [];
?>
<div class="space-y-4">
	<?php foreach ($tokens as $group): ?>
		<section class="rounded-xl border border-gray-200 bg-white p-4" data-kit-token-group>
			<h2 class="text-sm font-semibold text-gray-900"><?= $this->e($group['title']) ?></h2>
			<p class="mt-0.5 text-xs text-gray-500"><?= $this->e($group['note']) ?></p>

			<div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
				<?php foreach ($group['items'] as $item): ?>
					<div class="flex items-center gap-2.5 rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-2" data-kit-token>
						<?php /* Превью зависит от рода класса: цвет — плашкой, текст — буквами, отступ — полосой, скругление — квадратом. */ ?>
						<?php if ($item['kind'] === 'surface'): ?>
							<span class="h-8 w-8 shrink-0 rounded-lg border border-gray-300 <?= $this->e($item['class']) ?>" aria-hidden="true"></span>
						<?php elseif ($item['kind'] === 'border'): ?>
							<span class="h-8 w-8 shrink-0 rounded-lg border-2 bg-white <?= $this->e($item['class']) ?>" aria-hidden="true"></span>
						<?php elseif ($item['kind'] === 'radius'): ?>
							<span class="h-8 w-8 shrink-0 bg-gray-300 <?= $this->e($item['class']) ?>" aria-hidden="true"></span>
						<?php elseif ($item['kind'] === 'space'): ?>
							<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gray-200 <?= $this->e($item['class']) ?>">
								<span class="h-2 w-2 rounded-sm bg-gray-500"></span>
							</span>
						<?php else: ?>
							<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-[13px] font-semibold <?= $this->e($item['class']) ?>">Aa</span>
						<?php endif; ?>

						<div class="min-w-0 flex-1">
							<p class="truncate text-xs font-medium text-gray-700"><?= $this->e($item['name']) ?></p>
							<p class="truncate font-mono text-[11px] text-gray-500"><?= $this->e($item['class']) ?></p>
							<?php if (!empty($item['note'])): ?>
								<p class="truncate text-[11px] text-gray-400"><?= $this->e($item['note']) ?></p>
							<?php endif; ?>
						</div>

						<?php // Иконка меняется на галочку: у кнопки нет подписи, и без
						// этого нажатие выглядело как «ничего не произошло». ?>
						<button type="button" data-copy="<?= $this->e($item['class']) ?>" aria-label="Скопировать класс <?= $this->e($item['class']) ?>" title="Скопировать класс <?= $this->e($item['class']) ?>" class="shrink-0 rounded p-1 text-gray-400 transition-colors hover:bg-white hover:text-gray-600 focus-visible:ring-2 focus-visible:ring-blue-500/40 focus-visible:outline-none">
							<span data-copy-icon="idle" class="contents"><?= calorimetr_kit_icon('copy', 'h-3.5 w-3.5') ?></span>
							<span data-copy-icon="done" class="hidden text-green-600"><?= calorimetr_kit_icon('check', 'h-3.5 w-3.5') ?></span>
							<span data-copy-icon="failed" class="hidden text-red-600"><?= calorimetr_kit_icon('x', 'h-3.5 w-3.5') ?></span>
						</button>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endforeach; ?>
</div>