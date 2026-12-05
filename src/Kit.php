<?php

declare(strict_types=1);

namespace Calorimetr;

use RuntimeException;

/**
 * Плейграунд UI: настройки, данные и адреса страниц кита.
 *
 * Движок кита ничего не знает о проекте: какие компоненты показывать, решает
 * каталог — обычный PHP-файл, который возвращает массив групп. Проект называет
 * путь к нему настройкой `catalog`, а токены оформления — настройкой `tokens`.
 * Поэтому один и тот же бандл обслуживает `/ui-kit` в любом Bolt-проекте.
 *
 * Состояние статическое: `boot()` бандла вызывается один раз при загрузке
 * приложения, а шаблоны страниц до него не дотягиваются — у Plates нет ссылки
 * на `Application`. Так же устроены хелперы проекта.
 */
final class Kit
{
    /** Имя бандла в адресах статики: `/static/calorimetr-kit/…`. */
    public const NAME = 'calorimetr-kit';

    /** @var array<string, mixed> */
    private static array $config = [];

    private static string $root = '';

    /** @var array<string, mixed>|null */
    private static ?array $catalog = null;

    /** @var array<string, mixed>|null */
    private static ?array $tokens = null;

    /** Префикс маршрута статики: `null` — ещё не спрашивали у ядра. */
    private static ?string $staticRoute = null;

    /**
     * Запоминает настройки бандла и корень приложения.
     *
     * @param array<string, mixed> $config значения из `configSchema()`
     */
    public static function configure(array $config, string $root): void
    {
        self::$config = $config;
        self::$root = rtrim($root, '/');
        self::$catalog = null;
        self::$tokens = null;
        self::$staticRoute = null;
    }

    public static function config(string $key, mixed $default = null): mixed
    {
        return self::$config[$key] ?? $default;
    }

    /**
     * Адрес кита без хвостового слэша: `/ui-kit`.
     */
    public static function basePath(): string
    {
        $path = trim((string) self::config('path', 'ui-kit'), '/');

        return $path === '' ? '/' : '/' . $path;
    }

    /**
     * Адрес страницы кита: `url('/tokens')` → `/ui-kit/tokens`.
     */
    public static function url(string $suffix = ''): string
    {
        $base = self::basePath();

        if ($suffix === '') {
            return $base;
        }

        return rtrim($base, '/') . '/' . ltrim($suffix, '/');
    }

    /**
     * Адрес файла из `static/` бандла: `asset('kit.css')` →
     * `/static/calorimetr-kit/kit.css`.
     *
     * Префикс берётся у ядра, а не пишется литералом: маршрут статики
     * настраивается (`static.route`), и проект вправе перенести его на
     * `/assets` или выключить совсем. Выключенный маршрут — пустая строка:
     * ссылка на файл, которого никто не отдаст, хуже отсутствия ссылки.
     */
    public static function asset(string $path = ''): string
    {
        $route = self::$staticRoute;

        if ($route === null) {
            $route = 'static';

            // То же правило, что у `StaticFiles::route()`, но без самого
            // класса: его конструктору нужны приложение и реестр бандлов, а
            // нам достаточно одной настройки.
            if (class_exists(\Bolt\Core\Runtime::class) && \Bolt\Core\Runtime::has()) {
                $configured = \Bolt\Core\Runtime::app()->config()->get('static.route');

                if ($configured === false || $configured === '') {
                    $route = null;
                } elseif (is_string($configured) && trim($configured) !== '') {
                    $route = trim($configured, '/');
                }
            }

            self::$staticRoute = $route;
        }

        if ($route === null || $route === '') {
            return '';
        }

        $url = '/' . $route . '/' . self::NAME;

        return $path === '' ? $url . '/' : $url . '/' . ltrim($path, '/');
    }

    /**
     * Макет страниц кита: свой в бандле, если проект не задал другой.
     */
    public static function layout(): string
    {
        $layout = trim((string) self::config('layout', ''));

        return $layout === '' ? 'calorimetr-kit://layouts/base' : $layout;
    }

    public static function title(): string
    {
        return (string) self::config('title', 'UI-кит');
    }

    /**
     * Каталог компонентов: проект может подставить свой.
     *
     * Настройка `catalog` не задана — показываем демо-каталог бандла. Так
     * `/ui-kit` открывается в пустом Bolt-проекте: кит приносит свои образцы,
     * а проект либо оставляет их, либо заменяет своим файлом.
     *
     * @return array<string, mixed>
     */
    public static function catalog(): array
    {
        return self::$catalog ??= self::read('catalog', 'каталог компонентов', 'data/ui-kit.php')
            ?? ['title' => self::title(), 'lead' => '', 'groups' => []];
    }

    /**
     * Токены оформления: демо-набор бандла, если проект не описал свои.
     *
     * @return list<array<string, mixed>>
     */
    public static function tokens(): array
    {
        return self::$tokens ??= self::read('tokens', 'токены оформления', 'data/tokens.php') ?? [];
    }

    /**
     * Читает файл данных из настройки бандла.
     *
     * Путь понимается как от корня приложения (`bundles/app/data/ui-kit.php`),
     * так и абсолютный — им пользуются проверки и тесты. Если настройка пуста,
     * берётся файл самого бандла: `$fallback` от его корня.
     *
     * @return array<string, mixed>|null
     */
    private static function read(string $key, string $what, ?string $fallback = null): ?array
    {
        $path = trim((string) self::config($key, ''));

        if ($path === '') {
            if ($fallback === null) {
                return null;
            }

            $path = dirname(__DIR__) . '/' . ltrim($fallback, '/');
        }

        $file = str_starts_with($path, '/') ? $path : self::$root . '/' . ltrim($path, '/');

        if (!is_file($file)) {
            throw new RuntimeException(sprintf(
                'calorimetr-kit: не найден %s «%s» (настройка «%s» бандла kit)',
                $what,
                $path,
                $key,
            ));
        }

        $data = require $file;

        if (!is_array($data)) {
            throw new RuntimeException(sprintf(
                'calorimetr-kit: %s «%s» должен возвращать массив, а вернул %s',
                $what,
                $path,
                get_debug_type($data),
            ));
        }

        return $data;
    }
}