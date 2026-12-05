<?php

declare(strict_types=1);

namespace Calorimetr\Tests;

use Bolt\Core\Application;
use Bolt\Core\Http\Kernel;
use Bolt\Core\Http\Request;
use Bolt\Core\Runtime;
use Calorimetr\Kit;
use PHPUnit\Framework\TestCase;

/**
 * Приёмка самодостаточности: кит открывается в проекте, где нет ничего, кроме
 * него самого.
 *
 * Проверяется не «страница не упала», а то, без чего кит бесполезен:
 *
 *   - демо-каталог и демо-токены подхватываются, когда проект их не задал;
 *   - каждый компонент каталога действительно рендерится (шаблон существует и
 *     не зовёт классы проекта `Welby\*`);
 *   - макет по умолчанию приносит стили и интерактив: без них образцы
 *     выглядят сломанными, хотя HTML на месте;
 *   - неизвестный адрес — 404, а не пустая страница.
 *
 * Фикстура — `tests/standalone`: конфиг, в котором объявлен только бандл
 * кита, и фронт-контроллер. Тот же проект поднимают руками, чтобы посмотреть
 * страницу в браузере (см. `tests/standalone/README.md`).
 */
final class StandaloneTest extends TestCase
{
	private const ROOT = __DIR__ . '/standalone';

	protected function tearDown(): void
	{
		Runtime::reset();

		parent::tearDown();
	}

	/**
	 * Приложение фикстуры. Конфиг — файл проекта, а не массив: сценарий тот же,
	 * что у пользователя, который подключил бандл в `config.php`.
	 */
	private function app(): Application
	{
		return Application::boot(self::ROOT);
	}

	/** HTML страницы кита через ядро — тем же путём, что и веб-запрос. */
	private function page(string $path): string
	{
		return (new Kernel($this->app()))->handle(Request::get($path));
	}

	public function testIndexRendersDemoCatalog(): void
	{
		$html = $this->page('/ui-kit');

		self::assertStringContainsString('UI-кит', $html);
		self::assertStringContainsString('Компонентов и страниц:', $html, 'демо-каталог подхвачен, а не пустой индекс');
		self::assertStringContainsString('data-kit-group', $html, 'группы каталога отрисованы');
	}

	public function testDemoTokensAreUsedByTokensPage(): void
	{
		$html = $this->page('/ui-kit/tokens');

		// Файл токенов бандла описывает роли оформления; без него страница
		// «Токены» показала бы пустой список.
		self::assertMatchesRegularExpression('/--color|bg-gray|text-gray/', $html);
	}

	public function testEveryCatalogComponentRenders(): void
	{
		$catalog = Kit::catalog();
		$slugs = [];

		foreach ($catalog['groups'] as $group) {
			foreach ($group['items'] as $item) {
				// Скрытые записи (например, карта магазинов) в индексе не
				// показываются, но страница у них есть — проверяем и её.
				$slugs[] = $item['slug'];
			}
		}

		self::assertNotEmpty($slugs, 'каталог бандла не пуст');

		foreach ($slugs as $slug) {
			$html = $this->page('/ui-kit/' . $slug);

			self::assertStringNotContainsString(
				'Внутренняя ошибка сервера',
				$html,
				sprintf('страница компонента «%s» упала', $slug),
			);
			self::assertStringContainsString(
				'<main>',
				$html,
				sprintf('страница компонента «%s» отрисована', $slug),
			);
		}
	}

	public function testDefaultLayoutShipsStylesAndAlpine(): void
	{
		$html = $this->page('/ui-kit');

		// Стили собраны заранее и лежат в `static/` бандла: без ссылки
		// образцы выглядят голым текстом.
		self::assertStringContainsString('/static/calorimetr-kit/kit.css', $html);
		self::assertStringContainsString('/static/calorimetr-kit/kit.js', $html, 'модели образцов');
		self::assertStringContainsString('/static/calorimetr-kit/vendor/alpine.min.js', $html, 'сама библиотека');
	}

	public function testStaticAssetsExist(): void
	{
		foreach (['kit.css', 'kit.js', 'vendor/alpine.min.js'] as $file) {
			self::assertFileExists(
				dirname(__DIR__) . '/static/' . $file,
				sprintf('макет ссылается на «%s» — файл обязан существовать', $file),
			);
		}

		self::assertGreaterThan(1024, (int) filesize(dirname(__DIR__) . '/static/kit.css'), 'собранный CSS не пустой');
	}

	public function testUnknownComponentIsNotFound(): void
	{
		// Макет ошибки 404 — не «голый» ответ: страница обязана быть страницей.
		$html = $this->page('/ui-kit/nope');

		self::assertStringContainsString('Страница не найдена', $html);
	}

	/**
	 * Собранный CSS покрывает классы, которые печатают страницы.
	 *
	 * Это не формальность: класс, которого нет в `kit.css`, в браузере просто
	 * не работает — образец выглядит сломанным, хотя HTML на месте. Так уже
	 * случалось: пересборка с неверными путями `@source` дала валидный файл
	 * без половины утилит.
	 */
	public function testBuiltCssCoversRenderedClasses(): void
	{
		$css = (string) file_get_contents(dirname(__DIR__) . '/static/kit.css');

		// Классы макета объявлены его встроенным `<style>` и в CSS-файл не
		// попадают: их и не должно быть в сборке.
		$inline = ['kit-header'];

		$catalog = Kit::catalog();
		$slugs = [''];

		foreach ($catalog['groups'] as $group) {
			foreach ($group['items'] as $item) {
				$slugs[] = $item['slug'];
			}
		}

		$missing = [];

		foreach ($slugs as $slug) {
			$html = $this->page('/ui-kit' . ($slug === '' ? '' : '/' . $slug));

			// Только живая разметка: в `<pre>` лежит исходник, в `<style>` —
			// правила макета, и ни то, ни другое сборкой не обслуживается.
			$live = (string) preg_replace(
				['~<pre\\b.*?</pre>~s', '~<style\\b.*?</style>~s', '~<script\\b.*?</script>~s'],
				'',
				$html,
			);

			// Только настоящий атрибут: `:class` и `x-bind:class` — выражения
			// Alpine, их значения классами CSS не являются.
			preg_match_all('/(?<![:\\w-])class="([^"]*)"/', $live, $matches);

			foreach ($matches[1] as $attribute) {
				foreach (preg_split('/\\s+/', html_entity_decode($attribute, ENT_QUOTES)) ?: [] as $class) {
					if ($class === '' || !preg_match('/^[-a-zA-Z0-9:\\/.\\[\\]#%_]+$/', $class)) {
						continue;
					}

					if (in_array($class, $inline, true)) {
						continue;
					}

					// В CSS двоеточие, слэш, точка и скобки в имени класса
					// экранированы: `lg:w-56` → `.lg\\:w-56`.
					$selector = '';

					foreach (str_split($class) as $char) {
						$selector .= str_contains(':/.[]#%', $char) ? '\\' . $char : $char;
					}

					if (!str_contains($css, '.' . $selector)) {
						$missing[$class] = $slug === '' ? 'индекс' : $slug;
					}
				}
			}
		}

		self::assertSame(
			[],
			$missing,
			'эти классы печатаются страницами, но отсутствуют в static/kit.css: ' . json_encode($missing, JSON_UNESCAPED_UNICODE),
		);
	}

	public function testCatalogFallsBackToBundleFile(): void
	{
		$kit = \Calorimetr\Kit::config('catalog', '');

		self::assertSame('', $kit, 'фикстура не задаёт каталог — работает механизм подстановки');
		self::assertNotEmpty(\Calorimetr\Kit::catalog()['groups']);
	}
}
