<?php

declare(strict_types=1);

namespace Calorimetr;

/**
 * Даты и числа, на которых держатся образцы компонентов.
 *
 * Демо-копия компонентов не может звать код проекта: бандл подключают в проект,
 * где этого кода нет. Поэтому нужное переехало сюда — те же формулы, что были
 * в проекте, без единой ссылки на его классы.
 *
 * Почему статический класс, а не функции: шаблоны Plates вызывают его как
 * `\Calorimetr\KitDate::today()`, и по имени видно, чей это код. Функции с
 * префиксом `calorimetr_kit_` — для того, что читается короче вызова
 * (`calorimetr_kit_num()` в разметке), а не для расчётов.
 */
final class KitDate
{
	/** Сегодняшняя дата в формате базы (`Y-m-d`). */
	public static function today(): string
	{
		return date('Y-m-d');
	}

	/**
	 * `2026-11-17` → `17.11.2026`: даты в адресах показываются по-русски.
	 */
	public static function datePath(string $iso): string
	{
		$parts = explode('-', $iso);

		return count($parts) === 3 ? $parts[2] . '.' . $parts[1] . '.' . $parts[0] : $iso;
	}

	/**
	 * `17.11.2026` → `2026-11-17`.
	 *
	 * @throws \InvalidArgumentException если строка не дата
	 */
	public static function parseDate(string $value): string
	{
		if (preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', $value, $m) === 1) {
			return $m[3] . '-' . $m[2] . '-' . $m[1];
		}

		if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1) {
			return $value;
		}

		throw new \InvalidArgumentException('Ожидается дата вида дд.мм.гггг');
	}

	/** `2026-11-17` → `17 ноября`. */
	public static function humanDate(string $iso): string
	{
		$months = [
			1 => 'января', 'февраля', 'марта', 'апреля', 'мая', 'июня',
			'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря',
		];

		$timestamp = strtotime($iso . ' 00:00:00');

		if ($timestamp === false) {
			return $iso;
		}

		return (int) date('j', $timestamp) . ' ' . $months[(int) date('n', $timestamp)];
	}

	/** Сдвиг даты на N дней. */
	public static function addDays(string $iso, int $days): string
	{
		$date = new \DateTimeImmutable($iso . ' 00:00:00');

		return $date->modify(sprintf('%+d day', $days))->format('Y-m-d');
	}

	public static function daysBetween(string $from, string $to): int
	{
		$start = new \DateTimeImmutable($from . ' 00:00:00');
		$end = new \DateTimeImmutable($to . ' 00:00:00');

		return (int) $start->diff($end)->format('%r%a');
	}

	/** Понедельник недели, в которой лежит дата: неделя начинается с него. */
	public static function weekStart(string $iso): string
	{
		$date = new \DateTimeImmutable($iso . ' 00:00:00');
		$shift = (int) $date->format('N') - 1;

		return $date->modify(sprintf('-%d day', $shift))->format('Y-m-d');
	}

	/** Число из формы: запятая допустима, пустая строка — значение по умолчанию. */
	public static function number(mixed $value, float $default = 0.0): float
	{
		if (is_int($value) || is_float($value)) {
			return (float) $value;
		}

		$text = str_replace(',', '.', trim((string) $value));

		return $text === '' || !is_numeric($text) ? $default : (float) $text;
	}

	public static function integer(mixed $value, int $default = 0): int
	{
		return (int) round(self::number($value, (float) $default));
	}
}
