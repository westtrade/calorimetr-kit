<?php

/**
 * Хелперы плейграунда: как показать исходник компонента рядом с примером.
 *
 * Живут функциями, а не методами, потому что шаблоны страниц обращаются к ним
 * напрямую — `calorimetr_kit_sample_code($sample, $component)` читается проще, чем
 * статический вызов класса. Всё под `function_exists`: бандл может быть
 * подключён дважды (проект и общий каталог), и повторное объявление упало бы.
 */
if (!function_exists('calorimetr_kit_literal')) {
	/**
	 * PHP-литерал по значению: параметры компонента в исходнике образца.
	 *
	 * Короткий массив печатается в строку, длинный — по элементу на строку,
	 * чтобы `<pre>` не разъезжался горизонтальным скроллом.
	 *
	 * @param mixed $value  значение параметра
	 * @param int   $indent отступ вложенных строк
	 */
	function calorimetr_kit_literal(mixed $value, int $indent = 0): string
	{
		if (is_array($value)) {
			if ($value === []) {
				return '[]';
			}

			$parts = [];
			$isList = array_is_list($value);

			foreach ($value as $key => $item) {
				$parts[] = $isList
					? calorimetr_kit_literal($item, $indent + 1)
					: var_export((string) $key, true) . ' => ' . calorimetr_kit_literal($item, $indent + 1);
			}

			$inline = $isList
				? '[' . implode(', ', $parts) . ']'
				: '[' . implode(', ', $parts) . ']';

			if ($indent === 0 && strlen($inline) <= 72) {
				return $inline;
			}

			$pad = str_repeat("\t", $indent + 1);

			return "[\n" . $pad . implode(",\n" . $pad, $parts) . ",\n" . str_repeat("\t", $indent) . ']';
		}

		if (is_bool($value)) {
			return $value ? 'true' : 'false';
		}

		if ($value === null) {
			return 'null';
		}

		if (is_int($value) || is_float($value)) {
			return (string) $value;
		}

		return var_export((string) $value, true);
	}
}

if (!function_exists('calorimetr_kit_js')) {
	/**
	 * Значение для `x-data` в атрибуте HTML.
	 *
	 * @param mixed $value объект или массив, который ждёт Alpine
	 */
	function calorimetr_kit_js(mixed $value): string
	{
		$json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

		return htmlspecialchars((string) $json, ENT_QUOTES);
	}
}

if (!function_exists('calorimetr_kit_code')) {
	/**
	 * Строка исходника: вызов компонента с параметрами.
	 *
	 * @param string               $template имя компонента (`components/stock/badge`)
	 * @param array<string, mixed> $params   параметры вызова
	 * @param int                  $indent   отступ вложенных строк
	 */
	function calorimetr_kit_code(string $template, array $params, int $indent = 0): string
	{
		if ($params === []) {
			return "<?= \$this->fetch('" . $template . "') ?>";
		}

		$lines = [];

		foreach ($params as $name => $value) {
			$lines[] = str_repeat("\t", $indent + 1) . "'" . $name . "' => " . calorimetr_kit_literal($value, $indent + 1) . ',';
		}

		if ($indent === 0 && count($lines) === 1 && strlen($lines[0]) <= 88) {
			return "<?= \$this->fetch('" . $template . "', [" . trim($lines[0]) . ']) ?>';
		}

		return "<?= \$this->fetch('" . $template . "', [\n"
			. implode("\n", $lines) . "\n"
			. str_repeat("\t", $indent) . ']) ?>';
	}
}

if (!function_exists('calorimetr_kit_sample_code')) {
	/**
	 * Исходник образца для `<pre>`: ровно то, что копирует читатель.
	 *
	 * Готовый `code` в каталоге важнее выведенного из параметров: у образца с
	 * Alpine-состоянием или несколькими компонентами одной строки параметров
	 * не хватает.
	 *
	 * @param array<string, mixed> $sample   образец из каталога
	 * @param string               $template имя компонента
	 */
	function calorimetr_kit_sample_code(array $sample, string $template): string
	{
		if (isset($sample['code']) && $sample['code'] !== '') {
			return (string) $sample['code'];
		}

		$code = calorimetr_kit_code($template, is_array($sample['params'] ?? null) ? $sample['params'] : []);

		return isset($sample['xdata']) && $sample['xdata'] !== ''
			? '<div x-data="' . $sample['xdata'] . '">' . "\n\t" . $code . "\n" . '</div>'
			: $code;
	}
}
if (!function_exists('calorimetr_kit_icon')) {
	/**
	 * Иконка интерфейса: имя → SVG.
	 *
	 * Набор шире, чем нужно самому плейграунду: компоненты демо-копии рисуют
	 * те же значки, что и в продукте, иначе образец выглядел бы другой
	 * вёрсткой. Неизвестное имя — крестик, как в проекте: пустой `<svg>` в
	 * разметке читался бы как сломанная картинка.
	 *
	 * @param string $name  имя иконки
	 * @param string $class классы размера и цвета
	 * @param string $stroke толщина штриха
	 * @param string $attrs дополнительные атрибуты `<svg>`
	 */
	function calorimetr_kit_icon(string $name, string $class = 'h-4 w-4', string $stroke = '2', string $attrs = ''): string
	{
		$paths = [
			'home' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
			'cube' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
			'book' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
			'archive' => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4',
			'menu' => 'M4 6h16M4 12h16M4 18h16',
			'chart' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
			'template' => 'M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z',
			'plus' => 'M12 4v16m8-8H4',
			'pencil' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
			'pencil-thin' => 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z',
			'x' => 'M6 18L18 6M6 6l12 12',
			'check' => 'M5 13l4 4L19 7',
			'copy' => 'M8 8V6a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2h-2M4 10a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2z',
			'clipboard' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
			'download' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4',
			'upload' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12',
			'receipt' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
			'scan' => 'M3 7V5a2 2 0 012-2h2M17 3h2a2 2 0 012 2v2M21 17v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2M3 12h18',
			'camera' => 'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9zM15 13a3 3 0 11-6 0 3 3 0 016 0z',
			'trash' => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
			'file' => 'M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
			'plus-thin' => 'M12 6v6m0 0v6m0-6h6m-6 0H6',
			'calendar' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
			'chevron-left' => 'M15 19l-7-7 7-7',
			'chevron-right' => 'M9 5l7 7-7 7',
			'chevron-down' => 'M19 9l-7 7-7-7',
			'scale' => 'M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3',
			'search' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z',
			'user' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
			'log-out' => 'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1',
			'inbox' => 'M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4',
			'arrow-up' => 'M5 10l7-7m0 0l7 7m-7-7v18',
			'arrow-down' => 'M19 14l-7 7m0 0l-7-7m7 7V3',
			'alert' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
			'info' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
			'message' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z',
			'pin' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
		];

		$path = $paths[$name] ?? $paths['x'];

		return '<svg class="' . htmlspecialchars($class, ENT_QUOTES) . '" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"' . ($attrs !== '' ? ' ' . $attrs : '') . '>'
			. '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="' . htmlspecialchars($stroke, ENT_QUOTES) . '" d="' . htmlspecialchars($path, ENT_QUOTES) . '"/></svg>';
	}
}

if (!function_exists('calorimetr_kit_num')) {
	/**
	 * Число для человека: разряды через неразрывный пробел.
	 *
	 * Неразрывный, а не обычный: «1 980 ккал» с обычным пробелом переносится
	 * по границе разрядов, и число разъезжается на две строки.
	 *
	 * @param float|int|string $value
	 * @param int              $decimals знаков после запятой
	 * @param bool             $trim     срезать хвостовые нули
	 */
	function calorimetr_kit_num(float|int|string $value, int $decimals = 0, bool $trim = false): string
	{
		$text = number_format((float) $value, $decimals, '.', "\u{00A0}");

		return $trim && str_contains($text, '.') ? rtrim(rtrim($text, '0'), '.') : $text;
	}
}

if (!function_exists('calorimetr_kit_day_url')) {
	/**
	 * Адрес дня: у проекта это `/now` и `/meals/дд.мм.гггг`.
	 *
	 * В ките таких страниц нет, поэтому по умолчанию ссылка ведёт на страницу
	 * кита с датой в запросе — клик по календарю не даёт 404. Проект
	 * подставляет свои адреса через `KitData::bind('day.url', …)`.
	 */
	function calorimetr_kit_day_url(string $iso): string
	{
		return (string) \Calorimetr\KitData::get('day.url', [$iso]);
	}
}

if (!function_exists('calorimetr_kit_date_label')) {
	/** «5 ноября 2026» — подпись для скринридера (в клетке видно только число). */
	function calorimetr_kit_date_label(string $iso): string
	{
		return \Calorimetr\KitDate::humanDate($iso) . ' ' . substr($iso, 0, 4);
	}
}

if (!function_exists('calorimetr_kit_month_title')) {
	/** «ноябрь 2026 г.» — заголовок календаря. */
	function calorimetr_kit_month_title(string $month): string
	{
		$months = [
			1 => 'январь', 'февраль', 'март', 'апрель', 'май', 'июнь',
			'июль', 'август', 'сентябрь', 'октябрь', 'ноябрь', 'декабрь',
		];

		$date = new \DateTimeImmutable($month . ' 00:00:00');
		$title = $months[(int) $date->format('n')] . ' ' . $date->format('Y') . ' г.';

		// Поднимаем только первую букву: CSS-класс `capitalize` делал это со
		// всеми словами и превращал «г.» в «Г.».
		return mb_strtoupper(mb_substr($title, 0, 1)) . mb_substr($title, 1);
	}
}

if (!function_exists('calorimetr_kit_month_shift')) {
	/** Сдвиг месяца: `-1` — предыдущий, `+1` — следующий. */
	function calorimetr_kit_month_shift(string $month, int $shift): string
	{
		return (new \DateTimeImmutable($month . ' 00:00:00'))
			->modify(sprintf('%+d month', $shift))
			->format('Y-m-01');
	}
}

if (!function_exists('calorimetr_kit_weekdays')) {
	/** @return list<string> подписи колонок календаря */
	function calorimetr_kit_weekdays(): array
	{
		return ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
	}
}

if (!function_exists('calorimetr_kit_month_keep_day')) {
	/**
	 * То же число в другом месяце: `5 ноября` → `5 октября`, `31 января` → `28 февраля`.
	 */
	function calorimetr_kit_month_keep_day(string $date, string $month): string
	{
		$first = new \DateTimeImmutable($month . ' 00:00:00');
		$day = min((int) substr($date, 8, 2), (int) $first->format('t'));

		return $first->format('Y-m') . '-' . sprintf('%02d', $day);
	}
}

if (!function_exists('calorimetr_kit_month_grid')) {
	/**
	 * Сетка месяца: 42 клетки, неделя с понедельника.
	 *
	 * @param string $month первое число месяца (`Y-m-01`)
	 * @return list<array{date: string, day: int, current: bool, today: bool, url: string}>
	 */
	function calorimetr_kit_month_grid(string $month): array
	{
		$first = new \DateTimeImmutable($month . ' 00:00:00');
		$start = new \DateTimeImmutable(\Calorimetr\KitDate::weekStart($first->format('Y-m-d')) . ' 00:00:00');
		$today = \Calorimetr\KitDate::today();
		$cells = [];

		for ($i = 0; $i < 42; $i++) {
			$date = $start->modify(sprintf('+%d day', $i))->format('Y-m-d');
			$cells[] = [
				'date' => $date,
				'day' => (int) substr($date, 8, 2),
				'current' => substr($date, 0, 7) === $first->format('Y-m'),
				'today' => $date === $today,
				'url' => calorimetr_kit_day_url($date),
			];
		}

		return $cells;
	}
}

if (!function_exists('calorimetr_kit_month_filled')) {
	/**
	 * Дни с приёмами пищи для всей сетки месяца: `['2026-11-05' => true, …]`.
	 *
	 * @return array<string, true>
	 */
	function calorimetr_kit_month_filled(string $month): array
	{
		$first = new \DateTimeImmutable($month . ' 00:00:00');
		$start = new \DateTimeImmutable(\Calorimetr\KitDate::weekStart($first->format('Y-m-d')) . ' 00:00:00');
		$end = $start->modify('+41 day');
		$filled = [];

		$dates = (array) \Calorimetr\KitData::get('days.filled', [$start->format('Y-m-d'), $end->format('Y-m-d')]);

		foreach ($dates as $date) {
			$filled[(string) $date] = true;
		}

		return $filled;
	}
}

if (!function_exists('calorimetr_kit_period_range')) {
	/**
	 * Границы периода «за N дней» включительно с сегодняшним днём.
	 *
	 * @return array{start: string, end: string}
	 */
	function calorimetr_kit_period_range(int $days): array
	{
		$today = \Calorimetr\KitDate::today();

		return ['start' => \Calorimetr\KitDate::addDays($today, -($days - 1)), 'end' => $today];
	}
}

if (!function_exists('calorimetr_kit_product_json')) {
	/**
	 * Продукт строкой для `x-data`: те же ключи, что ждёт `productForm`.
	 *
	 * Кавычки становятся сущностями: строка уходит в HTML-атрибут, и сырой
	 * `"` оборвал бы его на первом же ключе.
	 */
	function calorimetr_kit_product_json(array $product): string
	{
		$item = [
			'id' => (string) $product['id'],
			'productId' => (string) ($product['product_id'] ?? ''),
			'name' => (string) $product['name'],
			'calories' => (float) $product['calories'],
			'protein' => (float) $product['protein'],
			'fat' => (float) $product['fat'],
			'carbs' => (float) $product['carbs'],
			'productWeight' => (float) ($product['product_weight'] ?? 0),
			'weight' => (float) $product['weight'],
			'cost' => (float) $product['cost'],
		];

		return (string) json_encode($item, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	}
}

if (!function_exists('calorimetr_kit_catalog_json')) {
	/**
	 * Справочник продуктов строкой для `x-data` автодополнения.
	 *
	 * @param list<array<string,mixed>> $catalog
	 */
	function calorimetr_kit_catalog_json(array $catalog): string
	{
		$items = [];

		foreach ($catalog as $product) {
			$items[] = [
				'id' => (string) $product['id'],
				'name' => (string) $product['name'],
				'calories' => (float) $product['calories'],
				'protein' => (float) $product['protein'],
				'fat' => (float) $product['fat'],
				'carbs' => (float) $product['carbs'],
				'weight' => (float) $product['weight'],
				'cost' => (float) $product['cost'],
				'composite' => !empty($product['components']),
			];
		}

		return htmlspecialchars(
			(string) json_encode($items, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP),
			ENT_QUOTES
		);
	}
}
