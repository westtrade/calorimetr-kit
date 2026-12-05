<?php

declare(strict_types=1);

/**
 * Итоги дня: калории, вес, стоимость и доли БЖУ.
 *
 * Суммы считает `DayMath`, нормы белка — вес × `protein_per_kg` (по
 * умолчанию 1,6). Отдельного блока «текущ. / цель» нет: обе нормы ушли в
 * подсказку к белку, а сам показатель становится зелёным, когда дневная
 * норма для желаемого веса набрана. Так ряд БЖУ читается одинаково у всех
 * трёх показателей, а редкая цифра нормы не отнимает ширину у обычной.
 *
 * Процентов доли в калориях здесь нет: рядом с граммами они ничего не
 * добавляли, а место занимали. Вместо них у белка стоит приписка «ещё 26» —
 * сколько граммов осталось до цели: цифра нормы спрятана в подсказке, но
 * расстояние до неё видно сразу.
 *
 * @var list<array<string,mixed>> $meals   приёмы пищи дня
 * @var array<string,string>      $profile профиль (weight, weight_goal, protein_per_kg)
 */

use Calorimetr\KitMath;

$meals ??= [];
$profile ??= [];

$totals = KitMath::day($meals);
$targets = KitMath::proteinTargets($profile);
$count = count($meals);

// Цель — норма для ЖЕЛАЕМОГО веса: она ниже нормы для текущего веса, поэтому
// зелёный цвет означает «белка хватило с запасом для цели». Норму для
// текущего веса и расчёт на килограмм показываем в подсказке.
$proteinDone = $targets['goal'] !== null && $totals['protein'] >= $targets['goal'];

// Сколько белка осталось до цели. Короткая приписка «ещё 26» рядом с
// граммами: саму норму в ряд не ставим (она в подсказке), но видно, много
// ли осталось, не открывая пузырёк. Когда цель набрана, приписки нет —
// вместо неё работает зелёный цвет показателя.
$proteinLeft = $targets['goal'] === null ? null : $targets['goal'] - (int) round($totals['protein']);

$proteinNorm = [];

if ($targets['current'] !== null) {
	$proteinNorm[] = 'норма ' . calorimetr_kit_num($targets['current']) . ' г';
}

if ($targets['goal'] !== null) {
	$proteinNorm[] = 'цель ' . calorimetr_kit_num($targets['goal']) . ' г';
}

// «Белок:» в подсказке не пишем: пузырёк висит прямо у буквы «Б», и
// заголовок только съедал место.
$proteinTip = $proteinNorm === []
	? ''
	: implode(' · ', $proteinNorm) . ' (' . calorimetr_kit_num($targets['perKg'], 1, true) . ' г/кг)';
?>
<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
	<div class="flex items-center justify-between border-b border-gray-100 px-4 py-2.5">
		<span class="text-xs font-semibold uppercase tracking-wide text-gray-400">Итого за день</span>
		<span class="text-xs font-medium text-gray-500"><?= $count ?> <?= $count === 1 ? 'приём' : 'приёма' ?></span>
	</div>
	<div class="grid grid-cols-3 gap-px bg-gray-100">
		<div class="bg-white px-4 py-3 text-center">
			<div class="text-lg font-bold text-gray-900"><?= calorimetr_kit_num($totals['calories']) ?></div>
			<div class="text-[10px] text-gray-400">ккал</div>
		</div>
		<div class="bg-white px-4 py-3 text-center">
			<div class="text-lg font-bold text-gray-900"><?= calorimetr_kit_num($totals['weight']) ?></div>
			<div class="text-[10px] text-gray-400">грамм</div>
		</div>
		<div class="bg-white px-4 py-3 text-center">
			<div class="text-lg font-bold text-gray-900"><?= calorimetr_kit_num($totals['cost']) ?>₽</div>
			<div class="text-[10px] text-gray-400">стоимость</div>
		</div>
	</div>
	<?php /* Ряд БЖУ переносится: на узком экране с крупными числами
	       («1 234 г») три показателя вплотную подходили к краю карточки.
	       На обычных числах и на широком экране всё остаётся в одну строку. */ ?>
	<div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1.5 px-4 py-3 sm:gap-x-5">
		<!-- Подсказка висит на всём показателе, а не только на значке: так в неё
		     проще попасть мышью, а значок подсказывает, что она есть. Поэтому
		     `group` — на обёртке: значок проявляется, когда курсор в любом
		     месте показателя. Меняется прозрачность, а не цвет: значок
		     серый и остаётся серым, чтобы не спорить с цветом самого
		     показателя (зелёным, когда норма набрана). `cursor-pointer` тоже
		     на обёртке, иначе курсор менялся бы только над самим значком. -->
		<div class="group flex cursor-pointer items-center gap-1.5 rounded focus-visible:ring-2 focus-visible:ring-blue-500/40 focus-visible:outline-none"<?= $proteinTip === '' ? '' : ' tabindex="0" data-tip="' . $this->e($proteinTip) . '"' ?>>
			<span class="inline-block h-2.5 w-2.5 rounded-full bg-blue-500"></span>
			<span class="text-sm text-gray-500">Б</span>
			<span class="text-sm font-semibold <?= $proteinDone ? 'text-emerald-600' : 'text-gray-700' ?>"><?= (int) round($totals['protein']) ?>г</span>
			<?php if ($proteinLeft !== null && $proteinLeft > 0): ?>
				<span class="text-[11px] text-gray-400">ещё <?= calorimetr_kit_num($proteinLeft) ?></span>
			<?php endif; ?>
			<?php if ($proteinTip !== ''): ?>
				<?= calorimetr_kit_icon('info', 'h-4 w-4 shrink-0 text-gray-400 opacity-70 transition-opacity group-hover:opacity-100 group-focus-visible:opacity-100') ?>
			<?php endif; ?>
		</div>
		<div class="flex items-center gap-1.5">
			<span class="inline-block h-2.5 w-2.5 rounded-full bg-amber-500"></span>
			<span class="text-sm text-gray-500">Ж</span>
			<span class="text-sm font-semibold text-gray-700"><?= (int) round($totals['fat']) ?>г</span>
		</div>
		<div class="flex items-center gap-1.5">
			<span class="inline-block h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
			<span class="text-sm text-gray-500">У</span>
			<span class="text-sm font-semibold text-gray-700"><?= (int) round($totals['carbs']) ?>г</span>
		</div>
	</div>
</div>
