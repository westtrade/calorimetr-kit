<?php

declare(strict_types=1);

/**
 * Образец плейграунда: заголовок, живой пример и его исходник.
 *
 * Правило кита — исходник лежит рядом с примером и получается из тех же
 * данных: иначе разметку восстанавливают по инспектору браузера, а параметры
 * угадывают. Пример приходит замыканием (`body`), а не строкой: строку
 * пришлось бы держать в двух видах — исполняемом и показанном.
 *
 * Блок исходника ограничен по высоте (`max-h-80`) и прокручивается: у карточек
 * с реальным набором данных вызов занимает полсотни строк, и без предела сама
 * страница превращается в простыню, где пример уже не видно рядом с кодом.
 *
 * Копирование кнопки (`data-copy`) включает макет кита: свой скрипт в
 * `calorimetr-kit://layouts/base`, у проекта — его `app.js`. Сам образец до DOM не
 * дотягивается, поэтому обработчик живёт на странице, а не здесь.
 *
 * @var string        $title заголовок образца
 * @var string|null   $note  одна строка «что здесь показано»
 * @var callable|null $body  живой пример
 * @var string        $code  исходник для копирования
 * @var bool          $plain пример без подложки (компонент сам задаёт фон)
 */

$title ??= '';
$note ??= null;
$body ??= null;
$code ??= '';
$plain ??= false;
?>
<section class="mb-8" data-kit-specimen>
	<div class="mb-2 flex flex-wrap items-baseline gap-x-2 gap-y-1">
		<h2 class="text-sm font-semibold text-gray-900"><?= $this->e($title) ?></h2>
		<?php if ($note !== null && $note !== ''): ?>
			<p class="text-xs text-gray-500"><?= $this->e($note) ?></p>
		<?php endif; ?>
	</div>

	<div class="<?= $plain ? '' : 'overflow-x-auto rounded-xl border border-gray-200 bg-white p-4' ?>">
		<?php if ($body !== null) {
			$body();
		} ?>
	</div>

	<?php if ($code !== ''): ?>
		<div class="mt-2">
			<div class="mb-1 flex items-center justify-between gap-2">
				<span class="text-[11px] font-medium tracking-wide text-gray-400 uppercase">Исходник</span>
				<?php // Подпись меняется на «Скопировано»: цвет сам по себе не
				// ответ на вопрос «нажалось ли», особенно на телефоне, где
				// курсора рядом нет. Классы `is-copied`/`is-failed` ставит
				// обработчик — он живёт в макете кита или в `app.js` проекта. ?>
				<button
					type="button"
					data-copy="<?= $this->e($code) ?>"
					class="flex items-center gap-1 rounded-lg px-2 py-1 text-xs text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-900"
					aria-label="Скопировать исходник образца"
				>
					<span data-copy-icon="idle" class="contents"><?= calorimetr_kit_icon('copy', 'h-3.5 w-3.5') ?></span>
					<span data-copy-icon="done" class="hidden text-green-600"><?= calorimetr_kit_icon('check', 'h-3.5 w-3.5') ?></span>
					<span data-copy-icon="failed" class="hidden text-red-600"><?= calorimetr_kit_icon('x', 'h-3.5 w-3.5') ?></span>
					<span data-copy-text>Копировать</span>
				</button>
			</div>
			<pre class="max-h-80 overflow-auto rounded-lg bg-gray-900 p-3 text-[11px] leading-relaxed text-gray-100"><code><?= $this->e($code) ?></code></pre>
		</div>
	<?php endif; ?>
</section>