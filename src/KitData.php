<?php

declare(strict_types=1);

namespace Calorimetr;

/**
 * Данные, которых у кита нет: проект подключает свои, кит показывает демо.
 *
 * Демо-копия компонентов стоит в бандле, а не в проекте, поэтому её шаблоны не
 * могут читать базу проекта: бандл открывают и там, где продукта нет вовсе.
 * Каждая такая дыра названа ключом, а значение по умолчанию — демонстрационное,
 * чтобы образец на странице кита было чем заполнить.
 *
 * Проект, которому нужны настоящие данные, привязывает своё:
 *
 *     \Calorimetr\KitData::bind('products.photos', static fn (array $p): array => ...);
 *
 * Ключи перечислены в `defaults()`. Привязка живёт в памяти процесса, как и
 * настройки кита: шаблоны Plates не достают ни `Application`, ни сервисы.
 */
final class KitData
{
	/** @var array<string, callable> */
	private static array $providers = [];

	/**
	 * Заменяет данные по умолчанию своими.
	 *
	 * @param callable $provider получит те же аргументы, что описаны в `defaults()`
	 */
	public static function bind(string $key, callable $provider): void
	{
		self::$providers[$key] = $provider;
	}

	public static function bound(string $key): bool
	{
		return isset(self::$providers[$key]);
	}

	/**
	 * Значение ключа: привязанное или демонстрационное.
	 *
	 * @param list<mixed> $args
	 */
	public static function get(string $key, array $args = []): mixed
	{
		if (isset(self::$providers[$key])) {
			return (self::$providers[$key])(...$args);
		}

		$defaults = self::defaults();

		if (!isset($defaults[$key])) {
			throw new \RuntimeException(sprintf('calorimetr-kit: неизвестные данные «%s»', $key));
		}

		return ($defaults[$key])(...$args);
	}

	/**
	 * Демонстрационные данные: то, что видно на образцах без проекта.
	 *
	 * @return array<string, callable>
	 */
	public static function defaults(): array
	{
		return [
			// Способы входа: у настоящего проекта список зависит от ключей в
			// окружении, здесь — два сервиса, чтобы кнопки было видно.
			'oauth.providers' => static fn (): array => [
				'google' => ['label' => 'Google'],
				'yandex' => ['label' => 'Яндекс'],
			],
			// Фото продукта: у демо-продукта кадров нет, и превью не рисуются.
			'products.photos' => static function (array $product): array {
				$raw = $product['photos'] ?? '';
				$decoded = is_array($raw) ? $raw : (is_string($raw) && $raw !== '' ? json_decode($raw, true) : null);
				$photos = [];

				foreach (is_array($decoded) ? $decoded : [] as $one) {
					$key = trim((string) ($one['key'] ?? ''));

					if ($key === '') {
						continue;
					}

					$photos[] = [
						'key' => $key,
						'mime' => (string) ($one['mime'] ?? 'image/jpeg'),
						'kind' => (string) ($one['kind'] ?? 'photo'),
					];
				}

				return $photos;
			},
			'products.photoUrl' => static function (array $product, int $at): string {
				$id = (string) ($product['id'] ?? '');

				if ($id === '') {
					return '';
				}

				return $at === 0
					? '/products/' . rawurlencode($id) . '/image'
					: '/products/' . rawurlencode($id) . '/image/' . $at;
			},
			'products.maxPhotos' => static fn (): int => 10,
			// Дни с приёмами пищи: в демо — сегодня и два дня назад, чтобы в
			// календаре были точки.
			'days.filled' => static function (string $from, string $to): array {
				$today = KitDate::today();
				$filled = [];

				foreach ([0, 2] as $back) {
					$date = KitDate::addDays($today, -$back);

					if ($date >= $from && $date <= $to) {
						$filled[] = $date;
					}
				}

				return $filled;
			},
			// Замеры: два демо-замера, как в каталоге, чтобы дашборд считал вес.
			'measurements.entries' => static function (int $limit): array {
				$today = KitDate::today();

				return [
					['id' => 'demo-m1', 'date' => $today, 'time' => '08:00', 'values' => ['weight' => 77.4, 'waist' => 90.7]],
					['id' => 'demo-m2', 'date' => KitDate::addDays($today, -1), 'time' => '08:10', 'values' => ['weight' => 77.6]],
				];
			},
			// Итоги по дням: дашборд берёт калории и расходы за 31 день.
			'days.totals' => static function (string $from, string $to): array {
				$totals = [];
				$date = $from;

				while ($date <= $to) {
					$totals[$date] = ['calories' => 1980.0, 'cost' => 640.0];
					$date = KitDate::addDays($date, 1);
				}

				return $totals;
			},
			// Адрес дня: в проекте это `/now` и `/meals/дд.мм.гггг`, в ките
			// таких страниц нет — ссылка ведёт на эту же страницу кита с
			// датой, поэтому нажатие на календарь ничего не ломает.
			'day.url' => static fn (string $iso): string => Kit::url() . '?date=' . rawurlencode($iso),
		];
	}
}
