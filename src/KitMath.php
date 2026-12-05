<?php

declare(strict_types=1);

namespace Calorimetr;

/**
 * Расчёты КБЖУ для образцов: единственное место, где живут формулы.
 *
 * Демо-копия компонентов не может звать `Welby\DayMath`: бандл подключают и в
 * проекте без этого класса. Формулы перенесены как есть — иначе образцы
 * показывали бы другие числа, чем продукт, и страница кита перестала бы быть
 * контрактом.
 *
 * ─── Почему формулы продублированы, а не взяты из проекта ────────────
 * Кит обязан открываться в пустом Bolt-проекте. Любая ссылка на класс
 * продукта — это зависимость, из-за которой `/ui-kit` падает там, где продукта
 * нет. Дублирование здесь дешевле: формулы стабильны, а расхождение видно
 * глазом на странице кита.
 */
final class KitMath
{
	/**
	 * Вклад одного продукта приёма пищи.
	 *
	 * @param array<string,mixed> $product
	 * @return array{calories: float, protein: float, fat: float, carbs: float, cost: float, weight: float}
	 */
	public static function row(array $product): array
	{
		$weight = (float) ($product['weight'] ?? 0);
		$factor = $weight / 100;
		$productWeight = (float) ($product['product_weight'] ?? 0);
		$costFactor = $productWeight > 0 ? $weight / $productWeight : 1.0;

		return [
			'calories' => (float) ($product['calories'] ?? 0) * $factor,
			'protein' => (float) ($product['protein'] ?? 0) * $factor,
			'fat' => (float) ($product['fat'] ?? 0) * $factor,
			'carbs' => (float) ($product['carbs'] ?? 0) * $factor,
			'cost' => (float) ($product['cost'] ?? 0) * $costFactor,
			'weight' => $weight,
		];
	}

	/**
	 * Суммы по списку продуктов.
	 *
	 * @param list<array<string,mixed>> $products
	 * @return array{calories: float, protein: float, fat: float, carbs: float, cost: float, weight: float}
	 */
	public static function totals(array $products): array
	{
		$totals = ['calories' => 0.0, 'protein' => 0.0, 'fat' => 0.0, 'carbs' => 0.0, 'cost' => 0.0, 'weight' => 0.0];

		foreach ($products as $product) {
			foreach (self::row($product) as $key => $value) {
				$totals[$key] += $value;
			}
		}

		return $totals;
	}

	/**
	 * Суммы по всем приёмам пищи дня.
	 *
	 * КБЖУ складываются из ОКРУГЛЁННЫХ итогов приёмов — тех же чисел, что
	 * висят строкой «Итого» в карточке. Иначе «Итого за день» расходится с
	 * суммой строк на единицу: 612 + 419 + 158 = 1189, а округление общей
	 * суммы 1187,5 даёт 1188. Вес и стоимость складываются как есть.
	 *
	 * @param list<array<string,mixed>> $meals
	 * @return array{calories: float, protein: float, fat: float, carbs: float, cost: float, weight: float}
	 */
	public static function day(array $meals): array
	{
		$totals = ['calories' => 0.0, 'protein' => 0.0, 'fat' => 0.0, 'carbs' => 0.0, 'cost' => 0.0, 'weight' => 0.0];

		foreach ($meals as $meal) {
			$one = self::totals($meal['products'] ?? []);

			foreach (['calories', 'protein', 'fat', 'carbs'] as $key) {
				$totals[$key] += round($one[$key]);
			}

			$totals['cost'] += $one['cost'];
			$totals['weight'] += $one['weight'];
		}

		return $totals;
	}

	/**
	 * Итоги шаблона приёма: калории округляются по каждому продукту.
	 *
	 * @param list<array<string,mixed>> $products
	 * @return array{calories: int, weight: float, cost: float}
	 */
	public static function templateTotals(array $products): array
	{
		$calories = 0;
		$weight = 0.0;
		$cost = 0.0;

		foreach ($products as $product) {
			$row = self::row($product);
			$calories += (int) round($row['calories']);
			$weight += $row['weight'];
			$cost += $row['cost'];
		}

		return ['calories' => $calories, 'weight' => $weight, 'cost' => $cost];
	}

	/**
	 * Итоги шаблона дня — сумма `templateTotals()` по приёмам.
	 *
	 * @param list<array<string,mixed>> $meals
	 * @return array{calories: int, weight: float, cost: float}
	 */
	public static function dayTemplateTotals(array $meals): array
	{
		$totals = ['calories' => 0, 'weight' => 0.0, 'cost' => 0.0];

		foreach ($meals as $meal) {
			$one = self::templateTotals($meal['products'] ?? []);
			$totals['calories'] += $one['calories'];
			$totals['weight'] += $one['weight'];
			$totals['cost'] += $one['cost'];
		}

		return $totals;
	}

	/**
	 * Цели по белку: вес × граммы на килограмм (по умолчанию 1,6).
	 *
	 * @param array<string,string> $profile
	 * @return array{perKg: float, current: int|null, goal: int|null, weight: float|null, weightGoal: float|null}
	 */
	public static function proteinTargets(array $profile): array
	{
		$perKg = isset($profile['protein_per_kg']) && $profile['protein_per_kg'] !== ''
			? (float) $profile['protein_per_kg']
			: 1.6;

		$weight = isset($profile['weight']) && $profile['weight'] !== '' ? (float) $profile['weight'] : null;
		$goal = isset($profile['weight_goal']) && $profile['weight_goal'] !== '' ? (float) $profile['weight_goal'] : null;

		return [
			'perKg' => $perKg,
			'current' => $weight === null ? null : (int) round($weight * $perKg),
			'goal' => $goal === null ? null : (int) round($goal * $perKg),
			'weight' => $weight,
			'weightGoal' => $goal,
		];
	}

	/** Русское склонение: 1 приём / 2 приёма / 5 приёмов. */
	public static function plural(int $count, string $one, string $few, string $many): string
	{
		$mod10 = $count % 10;
		$mod100 = $count % 100;

		if ($mod10 === 1 && $mod100 !== 11) {
			return $one;
		}

		if ($mod10 >= 2 && $mod10 <= 4 && ($mod100 < 12 || $mod100 > 14)) {
			return $few;
		}

		return $many;
	}

	/** Число без хвостовых нулей: 150.0 → «150», 12.50 → «12.5». */
	public static function num(float $value, int $decimals = 1): string
	{
		$text = number_format($value, $decimals, '.', '');

		// Срезать нули можно только у дробной части: у «200» их нет.
		return str_contains($text, '.') ? rtrim(rtrim($text, '0'), '.') : $text;
	}
}
