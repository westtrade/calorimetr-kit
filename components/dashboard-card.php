<?php

declare(strict_types=1);

/**
 * Дашборд: вес, средние калории со шкалой BMR, расходы.
 *
 * Формулы:
 *   вес дня — последний замер этого дня (не среднее: число в карточке правится полем);
 *   среднее за 7 дней — только по дням, где что-то съедено (нули не считаются);
 *   расходы: среднее и прогноз — по дням с едой, «потрачено за месяц» — сумма;
 *   BMR по Миффлину–Сан Жеору, нужны рост, дата рождения и пол из профиля;
 *   шкала: красный до 0,7 BMR цели, жёлтый до 0,9, зелёный ±10 %, жёлтый до
 *   1,3 BMR текущего веса, красный выше.
 *
 * Вес правится здесь же: цифра — кнопка, по клику раскрывается поле ввода,
 * как у времени в карточке приёма. Замер пишется на сегодня, а не на
 * открытый день: карточка про «сейчас» (за день и за неделю считаются от
 * сегодняшней даты), и запись задним числом сбивала бы эти две цифры.
 *
 * @var array<string,string> $profile  профиль (weight, weight_goal, height, birthday, gender)
 * @var string               $redirect адрес POST-формы веса
 * @var string               $idSuffix суффикс id формы: карточка стоит на странице дважды
 * @var bool                 $weightOpen раскрыть поле веса (после ошибки сохранения)
 */

use Calorimetr\KitDate;

$profile ??= [];
$redirect ??= '/now';
$idSuffix ??= 'card';

// Поле правки открывается само, если предыдущая попытка сохранить вес не
// прошла: иначе ошибка приходила бы в баннере, а поле оставалось свёрнутым,
// и значение приходилось вводить заново. Флеш читает вызывающая страница и
// передаёт готовое значение: карточка стоит на странице дважды, а
// `flash_take` отдаёт сообщение только первому читателю.
$weightOpen ??= false;

$today = KitDate::today();
$daysInMonth = (int) date('t');
$daysPassed = (int) date('j');

// Вес по дням: замеры с параметром weight, по убыванию времени. В продукте
// их отдаёт база, в ките — демонстрационная пара замеров (`KitData`).
$weights = [];

foreach ((array) \Calorimetr\KitData::get('measurements.entries', [2000]) as $entry) {
	if (!isset($entry['values']['weight'])) {
		continue;
	}

	$weights[$entry['date']][] = (float) $entry['values']['weight'];
}

// Вес дня — последний замер этого дня, а не среднее: карточка показывает
// одно число, и его же можно править полем. При среднем введённое значение
// не совпадало бы с показанным (два взвешивания за день давали бы между
// ними середину), и поле выглядело бы сломанным. Записи приходят по
// убыванию времени, поэтому последний замер дня — первый в списке.
$weightOn = static function (int $daysAgo) use ($weights, $today): ?float {
	$date = KitDate::addDays($today, -$daysAgo);

	return $weights[$date][0] ?? null;
};

// Калории и расходы за последние 31 день — одним запросом на весь диапазон.
$rangeTotals = (array) \Calorimetr\KitData::get('days.totals', [KitDate::addDays($today, -30), $today]);

$calories = [];
$costs = [];

for ($i = 0; $i < 31; $i++) {
	$date = KitDate::addDays($today, -$i);
	$calories[$date] = $rangeTotals[$date]['calories'] ?? 0.0;
	$costs[$date] = $rangeTotals[$date]['cost'] ?? 0.0;
}

$averageOf = static function (array $map, int $limit, bool $skipZero) use ($today): float {
	$sum = 0.0;
	$count = 0;

	for ($i = 0; $i < $limit; $i++) {
		$value = $map[KitDate::addDays($today, -$i)] ?? 0.0;

		if ($skipZero && $value <= 0) {
			continue;
		}

		$sum += $value;
		$count++;
	}

	return $count > 0 ? $sum / $count : 0.0;
};

$weightGoal = isset($profile['weight_goal']) && $profile['weight_goal'] !== '' ? (float) $profile['weight_goal'] : null;

// Последний замер вообще, а не только сегодняшний. Карточка показывает вес,
// который человек знает за собой: если он взвешивался три дня назад, поле не
// должно просить «Указать вес» — замер есть, просто не за сегодня. Записи
// приходят по убыванию даты, поэтому первый ключ — самый свежий день.
$weightLast = $weights === [] ? null : $weights[array_key_first($weights)][0];

$weightToday = $weightOn(0);
$weightYesterday = $weightOn(1);
$weightChangeDay = $weightToday !== null && $weightYesterday !== null ? $weightToday - $weightYesterday : null;
$weekAvgCurrent = $weightOn(0);
$weekAvgPrevious = $weightOn(7);
$weightChangeWeek = $weekAvgCurrent !== null && $weekAvgPrevious !== null ? $weekAvgCurrent - $weekAvgPrevious : null;

$avgCal = (int) round($averageOf($calories, 7, true));

// Среднее и прогноз расходов считаются по дням, когда еда была. Дни без
// записей не тянут среднее вниз: у нового аккаунта с двумя днями питания
// среднее «по календарю» вышло бы 29 ₽/день, а прогноз — 897 ₽ вместо
// реальных ~9 700 ₽. «Потрачено за месяц» — фактическая сумма.
$avgCost = $averageOf($costs, 7, true);
$spentMonth = $averageOf($costs, $daysPassed, false) * $daysPassed;
$projectedVal = $averageOf($costs, $daysPassed, true) * $daysInMonth;

$calcBmr = static function (?float $weight) use ($profile): ?int {
	$height = isset($profile['height']) && $profile['height'] !== '' ? (float) $profile['height'] : null;
	$birthday = $profile['birthday'] ?? '';
	$gender = $profile['gender'] ?? '';

	if ($weight === null || $height === null || $birthday === '' || $gender === '') {
		return null;
	}

	$born = \DateTimeImmutable::createFromFormat('Y-m-d', $birthday);

	if ($born === false) {
		return null;
	}

	$age = (int) $born->diff(new \DateTimeImmutable('today'))->y;
	$base = 10 * $weight + 6.25 * $height - 5 * $age;

	return (int) round($gender === 'male' ? $base + 5 : $base - 161);
};

$targetBmr = $calcBmr($weightGoal);
$currentBmr = $calcBmr($weightLast);

// Зоны шкалы и стрелка.
$redLow = (int) round(($targetBmr ?? 2000) * 0.7);
$greenLow = (int) round(($targetBmr ?? 2000) * 0.9);
$greenHigh = (int) round(($targetBmr ?? 2000) * 1.1);
$redHigh = (int) round(($currentBmr ?? 2200) * 1.3);
$gaugeMin = max(300, (int) round($redLow * 0.7));
$gaugeMax = min(5000, (int) round($redHigh * 1.3));
$gaugeRange = max(1, $gaugeMax - $gaugeMin);

$toAngle = static function (float $cal) use ($gaugeMin, $gaugeMax, $gaugeRange): float {
	return ((max($gaugeMin, min($gaugeMax, $cal)) - $gaugeMin) / $gaugeRange) * 180 - 90;
};

$toXY = static function (float $angle, float $radius): array {
	$rad = deg2rad($angle);

	// Без округления: полная точность double нужна, чтобы дуги датчика не
	// сдвигались на десятые доли px при перерисовке на другой ширине.
	return ['x' => sin($rad) * $radius, 'y' => -cos($rad) * $radius];
};

$arc = static function (float $from, float $to, float $radius) use ($toXY): string {
	$start = $toXY($from, $radius);
	$end = $toXY($to, $radius);
	$large = ($to - $from) > 180 ? 1 : 0;

	return sprintf('M %s %s A %s %s 0 %d 1 %s %s', $start['x'], $start['y'], $radius, $radius, $large, $end['x'], $end['y']);
};

$activeZone = $avgCal < $greenLow ? 'low' : ($avgCal <= $greenHigh ? 'green' : 'high');
$needleAngle = $toAngle((float) $avgCal);
$needle = $toXY($needleAngle, 55);
$labelRedLow = $toXY($toAngle((float) $redLow), 78);
$labelGreenLow = $toXY($toAngle((float) $greenLow), 78);
$labelGreenHigh = $toXY($toAngle((float) $greenHigh), 78);
$labelRedHigh = $toXY($toAngle((float) $redHigh), 78);
$labelMid = $toXY(($toAngle((float) $greenLow) + $toAngle((float) $greenHigh)) / 2, 82);

$fmt = static fn (?float $value): string => $value === null ? '—' : number_format($value, 1, '.', '');
// Цель веса печатается без хвостовых нулей: 72 → «72», 72.5 → «72.5».
$fmtRaw = static fn (?float $value): string => $value === null
	? '—'
	: rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
$chg = static function (?float $value): string {
	if ($value === null) {
		return '—';
	}

	return ($value > 0 ? '+' : '') . number_format($value, 1, '.', '');
};
$changeClass = static function (?float $value): string {
	if ($value === null) {
		return 'text-gray-500';
	}

	return $value < 0 ? 'text-green-600' : ($value > 0 ? 'text-red-500' : 'text-gray-500');
};

// Предзаполнение поля веса: последний замер (пусть и не за сегодня), иначе
// вес из профиля — у нового аккаунта замеров ещё нет, а вес уже указан в
// настройках, и начинать с пустого поля незачем.
$weightInput = $weightLast !== null
	? $fmt($weightLast)
	: (isset($profile['weight']) && $profile['weight'] !== '' ? $fmtRaw((float) $profile['weight']) : '');
?>
<div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
	<div class="mb-4">
		<div class="mb-1.5 flex items-baseline justify-between">
			<span class="text-xs font-semibold uppercase tracking-wide text-gray-400">Вес</span>
			<?php if ($weightGoal !== null): ?>
				<span class="text-xs text-gray-400">Цель: <span class="font-medium text-gray-600"><?= $fmtRaw($weightGoal) ?> кг</span></span>
			<?php endif; ?>
		</div>
		<div class="flex flex-wrap items-end justify-between gap-x-2 gap-y-1" x-data="{ edit: <?= $weightOpen ? 'true' : 'false' ?> }">
			<!-- Цифра веса — кнопка: она и есть вход в правку, отдельного
			     «изменить» не нужно. Отрицательный отступ слева и `px-2`
			     возвращают цифры на вертикаль заголовка «Вес», иначе кнопка
			     сдвигала бы их на 8 px вправо. -->
			<!-- Фокус и выделение ставит `x-effect` на форме, а не обработчик
			     клика: `x-show` показывает элемент своим каскадом, и в момент
			     `$nextTick` поле ещё `display:none` — `focus()` на невидимом
			     поле молча ничего не делает. Эффект срабатывает уже после
			     показа, в следующем кадре. -->
			<button type="button" x-show="!edit" x-on:click="edit = true"
				class="-ml-2 flex items-baseline gap-1.5 rounded-lg px-2 py-0.5 transition-colors hover:bg-gray-50"
				aria-label="<?= $weightLast === null ? 'Указать вес' : 'Изменить вес' ?>">
				<?php if ($weightLast === null): ?>
					<span class="text-sm font-medium text-blue-600">Указать вес</span>
				<?php else: ?>
					<span class="text-2xl font-bold text-gray-900"><?= $fmt($weightLast) ?></span>
					<span class="text-sm text-gray-400">кг</span>
				<?php endif; ?>
				<?= calorimetr_kit_icon('pencil-thin', 'h-3.5 w-3.5 shrink-0 text-gray-400') ?>
			</button>
			<?php /* Высота поля — как у кнопки веса (`h-9` = 36 px): иначе при
			       входе в правку строка подрастала и карточка прыгала.
			       `type="text"` с `data-decimal`, а не `type="number"`:
			       number выбрасывает запятую, и «72,5» ввести нельзя. */ ?>
			<form name="save_weight" id="form-save_weight-<?= $this->e($idSuffix) ?>" method="post" action="<?= $this->e($redirect) ?>"
				x-show="edit" x-cloak x-effect="if (edit) requestAnimationFrame(() => { $refs.weight.focus(); $refs.weight.select(); })" class="flex flex-wrap items-center gap-2">
				<?= csrf_field() ?>
				<input type="hidden" name="action" value="save_weight">
				<input type="text" inputmode="decimal" autocomplete="off" data-decimal name="weight" x-ref="weight"
					value="<?= $this->e($weightInput) ?>"
					aria-label="Вес, кг"
					class="h-9 w-24 rounded-lg border border-gray-300 px-3 text-lg font-semibold focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
				<span class="text-sm text-gray-400">кг</span>
				<button type="submit" class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700">OK</button>
				<button type="button" x-on:click="edit = false" class="rounded-lg px-3 py-1.5 text-xs font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-700">Отмена</button>
			</form>
		</div>
		<div class="mt-2 flex gap-4 text-xs">
			<div>
				<span class="text-gray-400">за день</span>
				<span class="font-medium <?= $changeClass($weightChangeDay) ?>"><?= $chg($weightChangeDay) ?></span>
			</div>
			<div>
				<span class="text-gray-400">за неделю</span>
				<span class="font-medium <?= $changeClass($weightChangeWeek) ?>"><?= $chg($weightChangeWeek) ?></span>
			</div>
		</div>
	</div>

	<div class="mb-4 border-t border-gray-100 pt-3">
		<div class="mb-1.5 text-xs font-semibold uppercase tracking-wide text-gray-400">Калории (среднее 7 дн.)</div>
		<?php /* На телефоне цифра и шкала стоят друг под другом: рядом
		       шкале доставалось 160 px, а числу — 118, и подпись
		       «ккал/день» с строкой BMR переносились. В столбце число
		       занимает всю ширину, а шкала встаёт по центру. */ ?>
		<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-4">
			<div class="min-w-0 sm:flex-1">
				<div class="flex items-end gap-1.5">
					<span class="text-2xl font-bold text-gray-900"><?= calorimetr_kit_num($avgCal) ?></span>
					<span class="mb-0.5 text-sm text-gray-400">ккал/день</span>
				</div>
				<?php if ($targetBmr !== null): ?>
					<div class="mt-1 text-[10px] text-gray-400">BMR цели: <?= calorimetr_kit_num($targetBmr) ?> · текущий: <?= $currentBmr === null ? '—' : calorimetr_kit_num($currentBmr) ?></div>
				<?php endif; ?>
			</div>
			<div class="mx-auto w-40 shrink-0 sm:mx-0">
				<svg viewBox="-95 -90 190 115" class="w-full">
					<path d="<?= $arc(-90, $toAngle((float) $redLow), 65) ?>" fill="none" stroke="#ef4444" stroke-width="<?= $activeZone === 'low' ? 8 : 4 ?>" stroke-linecap="round" opacity="<?= $activeZone === 'low' ? 1 : 0.35 ?>" />
					<path d="<?= $arc($toAngle((float) $redLow), $toAngle((float) $greenLow), 65) ?>" fill="none" stroke="#eab308" stroke-width="<?= $activeZone === 'low' ? 6 : 3 ?>" stroke-linecap="round" opacity="<?= $activeZone === 'low' ? 0.8 : 0.3 ?>" />
					<path d="<?= $arc($toAngle((float) $greenLow), $toAngle((float) $greenHigh), 65) ?>" fill="none" stroke="#22c55e" stroke-width="<?= $activeZone === 'green' ? 8 : 4 ?>" stroke-linecap="round" opacity="<?= $activeZone === 'green' ? 1 : 0.35 ?>" />
					<path d="<?= $arc($toAngle((float) $greenHigh), $toAngle((float) $redHigh), 65) ?>" fill="none" stroke="#eab308" stroke-width="<?= $activeZone === 'high' ? 6 : 3 ?>" stroke-linecap="round" opacity="<?= $activeZone === 'high' ? 0.8 : 0.3 ?>" />
					<path d="<?= $arc($toAngle((float) $redHigh), 90, 65) ?>" fill="none" stroke="#ef4444" stroke-width="<?= $activeZone === 'high' ? 8 : 4 ?>" stroke-linecap="round" opacity="<?= $activeZone === 'high' ? 1 : 0.35 ?>" />

					<text x="<?= $labelRedLow['x'] ?>" y="<?= $labelRedLow['y'] ?>" font-size="10" fill="#dc2626" text-anchor="middle" font-weight="600"><?= $redLow ?></text>
					<text x="<?= $labelGreenLow['x'] ?>" y="<?= $labelGreenLow['y'] ?>" font-size="10" fill="#16a34a" text-anchor="middle" font-weight="600"><?= $greenLow ?></text>
					<?php if ($targetBmr !== null): ?>
						<text x="<?= $labelMid['x'] ?>" y="<?= $labelMid['y'] ?>" font-size="10" fill="#15803d" text-anchor="middle" font-weight="700"><?= $targetBmr ?></text>
					<?php endif; ?>
					<text x="<?= $labelGreenHigh['x'] ?>" y="<?= $labelGreenHigh['y'] ?>" font-size="10" fill="#16a34a" text-anchor="middle" font-weight="600"><?= $greenHigh ?></text>
					<text x="<?= $labelRedHigh['x'] ?>" y="<?= $labelRedHigh['y'] ?>" font-size="10" fill="#dc2626" text-anchor="middle" font-weight="600"><?= $redHigh ?></text>

					<line x1="0" y1="0" x2="<?= $needle['x'] ?>" y2="<?= $needle['y'] ?>" stroke="#1f2937" stroke-width="2.5" stroke-linecap="round" />
					<circle cx="0" cy="0" r="3.5" fill="#1f2937" />
				</svg>
				<div class="mt-1 flex flex-wrap justify-center gap-x-2 gap-y-0.5 text-[10px]">
					<div class="flex items-center gap-1"><span class="inline-block h-2 w-2 rounded-sm bg-red-500"></span><span class="text-gray-500">мало</span></div>
					<div class="flex items-center gap-1"><span class="inline-block h-2 w-2 rounded-sm bg-yellow-500"></span><span class="text-gray-500">снижение</span></div>
					<div class="flex items-center gap-1"><span class="inline-block h-2 w-2 rounded-sm bg-green-500"></span><span class="text-gray-500">цель</span></div>
					<div class="flex items-center gap-1"><span class="inline-block h-2 w-2 rounded-sm bg-yellow-500"></span><span class="text-gray-500">рост</span></div>
					<div class="flex items-center gap-1"><span class="inline-block h-2 w-2 rounded-sm bg-red-500"></span><span class="text-gray-500">много</span></div>
				</div>
			</div>
		</div>
	</div>

	<div class="border-t border-gray-100 pt-3">
		<div class="mb-1.5 text-xs font-semibold uppercase tracking-wide text-gray-400">Расходы</div>
		<?php /* На телефоне три колонки по 90 px не вмещали подпись
		       «Потрачено за месяц»: она переносилась на вторую строку, и
		       сетка становилась рваной. В одну колонку каждая пара
		       «подпись — значение» встаёт в строку целиком. */ ?>
		<div class="grid grid-cols-1 gap-1.5 sm:grid-cols-3 sm:gap-3">
			<div class="flex items-baseline justify-between gap-2 sm:block">
				<div class="text-[10px] text-gray-400">Среднее за день</div>
				<div class="text-sm font-semibold text-gray-900"><?= calorimetr_kit_num($avgCost) ?> ₽</div>
			</div>
			<div class="flex items-baseline justify-between gap-2 sm:block">
				<div class="text-[10px] text-gray-400">Потрачено за месяц</div>
				<div class="text-sm font-semibold text-gray-900"><?= calorimetr_kit_num($spentMonth) ?> ₽</div>
			</div>
			<div class="flex items-baseline justify-between gap-2 sm:block">
				<div class="text-[10px] text-gray-400">Прогноз на месяц</div>
				<div class="text-sm font-semibold text-gray-900"><?= calorimetr_kit_num($projectedVal) ?> ₽</div>
			</div>
		</div>
	</div>
</div>
