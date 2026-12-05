# calorimetr-kit — плейграунд UI-компонентов

> Общий бандл Bolt, самодостаточный: движок кита, компоненты, демо-каталог,
> демо-токены и стили лежат в нём. Подключил бандл — `/ui-kit` открывается,
> даже если в проекте нет ни одного компонента.

Плейграунд показывает компоненты рядом с их исходником: живой пример и
`<?= $this->fetch(...) ?>`, из которого он напечатан. Проект со своими
компонентами называет свой файл каталога — и кит показывает их.

## Что подключить

Минимум — одна строка. Каталог, токены и макет уже имеют значения по
умолчанию (демо-данные бандла):

```php
// config.php
'bundles' => [
    'root://bundles/calorimetr-kit',   // → /ui-kit
],
```

Локально бандл обычно лежит рядом с проектом, на продакшене — внутри него
(`DEPLOY_EXTRA`), поэтому путь выбирают по `is_dir()`:

```php
is_dir(dirname(__DIR__) . '/bundles/calorimetr-kit')
    ? '../bundles/calorimetr-kit'
    : 'root://bundles/calorimetr-kit',
```

Проект со своим каталогом и оформлением задаёт настройки:

```php
[
    '../bundles/calorimetr-kit',
    [
        'path' => 'ui-kit',                        // → /ui-kit
        'catalog' => 'bundles/welby/data/ui-kit.php',
        'tokens' => 'bundles/welby/data/tokens.php',
        'layout' => 'welby://layouts/base',
        'title' => 'UI-кит',
    ],
],
```

Пути в настройках считаются от корня приложения, не от каталога бандла.
Маршруты бандл добавляет сам в `boot()` — в `config.php` их писать не надо.
`path` не должен совпадать с маршрутом проекта.

Если бандла нет на диске, он приезжает composer-ом из репозитория и
подключается как `'composer://bsti/calorimetr-kit'`:

```json
{
    "repositories": [
        { "type": "vcs", "url": "https://github.com/westtrade/calorimetr-kit" }
    ],
    "require": { "bsti/calorimetr-kit": "^1.0" }
}
```

## Настройки

| ключ | по умолчанию | смысл |
|---|---|---|
| `path` | `ui-kit` | адрес плейграунда без слэшей; пусто — маршруты не добавляются |
| `catalog` | `''` | файл каталога от корня; пусто — демо-каталог бандла |
| `tokens` | `''` | файл токенов; пусто — демо-токены бандла |
| `layout` | `''` | макет страниц; пусто — самостоятельный `calorimetr-kit://layouts/base` |
| `title` | `UI-кит` | заголовок, если каталог не задал свой |

## Что даёт

| | |
|---|---|
| `/ui-kit` | индекс: группы каталога и карточки компонентов |
| `/ui-kit/<slug>` | страница компонента: меню каталога, образцы, исходник |
| страницы кита | запись каталога с `kind => page` рисует компонент, а не образцы; ей передаются `tokens` |
| компоненты | 37 демонстрационных компонентов в `components/` и 4 своих в `components/kit/` |
| хелперы | `calorimetr_kit_literal/js/code/sample_code`, `calorimetr_kit_icon`, `calorimetr_kit_num`, `calorimetr_kit_month_*`, `calorimetr_kit_product_json`, `calorimetr_kit_catalog_json` … |
| классы | `Calorimetr\Kit` (настройки, каталог, адреса), `KitDate`, `KitMath`, `KitData` |
| статика | `/static/calorimetr-kit/{kit.css,kit.js,vendor/alpine.min.js}` |

## Каталог

Обычный PHP-файл, возвращает массив:

```php
return [
    'title' => 'UI-кит welby',
    'lead' => 'Компоненты и страницы.',
    'groups' => [
        ['title' => 'Компоненты', 'items' => [
            [
                'slug' => 'day-summary',
                'title' => 'Сводка дня',
                'note' => 'Полоса цели дня.',
                'component' => 'calorimetr-kit://components/day-summary',
                'samples' => [[
                    'title' => 'День в работе',
                    'params' => ['day' => $day],
                    'xdata' => null,
                ]],
            ],
        ]],
        ['title' => 'Страницы', 'items' => [
            ['slug' => 'tokens', 'title' => 'Токены', 'note' => 'Роли оформления.',
             'component' => 'calorimetr-kit://kit/tokens', 'kind' => 'page'],
        ]],
    ],
];
```

- `component` — любой адрес шаблона: `components::имя` ищется по всем бандлам,
  `calorimetr-kit://components/имя` — в этом бандле, `welby://…` — в чужом.
- `slug` — адрес страницы: `/ui-kit/<slug>`, он же `id` в меню.
- `kind => 'page'` — страница самого кита, образцы у неё не печатаются.
- `code` в образце — готовый исходник вместо собранного из `params`.
- `xdata` — Alpine-состояние: пример оборачивается в `<div x-data="…">`.
- `hidden => true` — запись есть по прямой ссылке, но в индексе и меню её нет.

## Оформление

### Проект со своим макетом

Кит отдаёт разметку на Tailwind, но не навязывает сборку. Добавь бандл в
`@source` своей сборки, иначе классы кита и показанных в нём компонентов
выпадут из CSS:

```css
@source '../../../bundles/calorimetr-kit';
```

Обработчики, которые нужны образцам (`data-copy`, `[data-password-toggle]`,
`[data-decimal]`, модели `mealForm`/`mealCard`/`productForm`/`storeMap`/
`calendarKeys`), в этом случае приносит `app.js` проекта.

### Проект без своего макета

`calorimetr-kit://layouts/base` подключает всё сам:

| файл | что |
|---|---|
| `static/kit.css` | собранный Tailwind (v4 + forms + typography) по классам бандла |
| `static/kit.js` | демо-рантайм: модели образцов и обработчики без Alpine |
| `static/vendor/alpine.min.js` | Alpine 3.17.5 (MIT) |

Ничего собирать не нужно. Пересборка CSS после правок компонентов:

```bash
# из корня проекта, где лежат node_modules и package.json
cp ../bundles/calorimetr-kit/static/kit.css.src kit-css.src
bunx @tailwindcss/cli -i kit-css.src \
    -o ../bundles/calorimetr-kit/static/kit.css --minify
rm kit-css.src
```

Tailwind v4 разрешает и `@import 'tailwindcss'`, и пути `@source` относительно
самого CSS-файла, а `node_modules` лежит в проекте. Поэтому исходник копируют в
корень проекта — пути `@source` в нём рассчитаны именно на это положение.

Адрес статики берётся у ядра (`static.route`), а не пишется литералом:
перенос маршрута или его выключение (`'static.route' => false`) не оставит
битых ссылок — `\Calorimetr\Kit::asset('kit.css')` вернёт пустую строку.

## Раскладка

```
bundle.php              регистрация маршрутов и настроек
src/Kit.php             настройки, каталог и токены, адреса страниц и статики
src/KitDate.php         даты: today/datePath/addDays/weekStart — без проекта
src/KitMath.php         КБЖУ, цели БЖУ, склонения — чистые формулы
src/KitData.php         швы к данным проекта: bind()/get()/defaults()
support/kit.php         хелперы шаблонов: исходники образцов, иконки, числа, календарь, JSON
components/             37 демонстрационных компонентов (копия компонентов welby)
components/kit/         4 компонента самого кита: nav, specimen, tokens, elements
data/ui-kit.php         демо-каталог по умолчанию
data/tokens.php         демо-токены по умолчанию
layouts/base.php        самостоятельный макет со своими CSS, JS и Alpine
pages/kit/              index/page.php, show/page.php
static/                 kit.css, kit.js, vendor/alpine.min.js
tests/                  PHPUnit: StandaloneTest + фикстура tests/standalone
```

## Данные проекта

Компоненты не зовут классы проекта: `Welby\Util`, `Welby\DayMath`,
`Welby\Repo\*`, `Welby\OAuth` в ките не встречаются. Вместо них —
`Calorimetr\KitDate`, `Calorimetr\KitMath` и швы `KitData`:

```php
// config.php или boot()-хук проекта
\Calorimetr\KitData::bind('oauth.providers', fn (): array => \Welby\OAuth::enabledLogin());
\Calorimetr\KitData::bind('products.photos', fn (array $p): array => \Welby\Repo\Products::photos($p));
```

| ключ | что подставляется по умолчанию |
|---|---|
| `oauth.providers` | Google и Яндекс |
| `products.photos` | фото из `photos`-JSON продукта |
| `products.photoUrl` | `/products/<id>/image/<n>` |
| `products.maxPhotos` | 10 |
| `days.filled` | сегодня и позавчера |
| `days.totals` | 1980 ккал и 640 ₽ на каждый день |
| `measurements.entries` | две демо-записи веса |
| `day.url` | `Kit::url() . '?date=<iso>'` |

Без `bind()` демо-значения дают живые образцы; с `bind()` те же компоненты
показывают настоящие данные проекта.

## Проверка

```bash
cd ../bolt && ./vendor/bin/phpunit -c ../bundles/calorimetr-kit/phpunit.xml.dist
```

`tests/standalone` — проект, в `config.php` которого объявлен только кит.
Тест поднимает его через ядро и требует, чтобы открылись индекс, токены и
каждый компонент каталога, а макет принёс CSS, JS и Alpine. Ту же фикстуру
можно поднять руками:

```bash
cd tests/standalone && php -S 127.0.0.1:8090 -t public public/index.php
```

## Грабли

- Два бандла с одним `pages/kit/index/page.php` — маршрут возьмёт первый
  объявленный в `config.php`; при переносе кита из проекта старые файлы надо
  удалить, иначе правки в общем бандле не видны.
- `components::`-ссылки разрешаются по порядку бандлов: проект может
  перекрыть компонент кита своим файлом с тем же путём — так и задумано.
- `Kit::layout()` возвращает строку: `$this->layout()` с `null` Plates
  принимает как «без макета» и печатает голый фрагмент.
- Копия компонентов — снимок, а не ссылка. Правка компонента в проекте не
  доезжает до кита сама: кит показывает то, что лежит в нём.

## Лицензия

MIT — см. `LICENSE`. Берите, форкайте, присылайте правки.
