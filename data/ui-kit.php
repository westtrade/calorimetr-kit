<?php

declare(strict_types=1);

/**
 * Каталог плейграунда UI: группы, компоненты и образцы.
 *
 * Каталог — единственный список кита: индекс, боковое меню и проверка читают
 * только его. Второго перечня (в шаблоне меню, в README) нет.
 *
 * `samples` — образцы страницы компонента. У каждого свой заголовок, строка
 * «что здесь показано», параметры и — если компоненту нужна модель родителя —
 * `xdata`. Из этих же данных строится исходник под примером, поэтому код на
 * странице не расходится с вызовом.
 *
 * Пункты с `'kind' => 'page'` — страницы самого кита (токены, элементы): у них
 * нет образцов каталога, содержимое пишет их компонент.
 *
 * Это демо-каталог бандла: он подхватывается, когда проект не задал настройку
 * `catalog`. Компоненты здесь — копии внутри кита (`calorimetr-kit://components/…`),
 * поэтому каталог открывается в проекте, где этих компонентов нет.
 *
 * @return array{title: string, lead: string, groups: list<array{title: string, items: list<array<string,mixed>>}>}
 */

use Calorimetr\KitDate;

$sampleProduct = [
	'id' => 'demo-product',
	'name' => 'Творог 5%',
	'calories' => 121.0,
	'protein' => 16.0,
	'fat' => 5.0,
	'carbs' => 3.0,
	'weight' => 200.0,
	'cost' => 89.9,
	// Состав с этикетки: строка словами, а не рецепт с граммами.
	'composition' => 'Молоко нормализованное, закваска.',
];

$sampleProduct2 = [
	'id' => 'demo-product-2',
	'name' => 'Овсянка',
	'calories' => 352.0,
	'protein' => 12.3,
	'fat' => 6.1,
	'carbs' => 61.6,
	'weight' => 500.0,
	'cost' => 79.0,
];

$sampleRow = [
	'id' => 'demo-row',
	'product_id' => 'demo-product',
	'name' => 'Творог 5%',
	'calories' => 121.0,
	'protein' => 16.0,
	'fat' => 5.0,
	'carbs' => 3.0,
	'product_weight' => 200.0,
	'weight' => 150.0,
	'cost' => 89.9,
];

$sampleMeal = [
	'id' => 'demo-meal',
	'time' => '09:30',
	'products' => [
		$sampleRow,
		[
			'id' => 'demo-row-2',
			'product_id' => 'demo-product-2',
			'name' => 'Овсянка',
			'calories' => 352.0,
			'protein' => 12.3,
			'fat' => 6.1,
			'carbs' => 61.6,
			'product_weight' => 500.0,
			'weight' => 80.0,
			'cost' => 79.0,
		],
	],
];

$sampleProfile = [
	'weight' => '78',
	'weight_goal' => '72',
	'protein_per_kg' => '1.8',
	'height' => '182',
	'gender' => 'male',
	'birthday' => '1990-04-12',
];

/* Профиль с маленькой нормой: белка в образце (34 г) больше цели, поэтому
   показатель в блоке итогов зелёный. Второй образец нужен, чтобы состояние
   «норма набрана» было видно в ките и проверялось тестами. */
$sampleGoalProfile = [
	'weight' => '78',
	'weight_goal' => '40',
	'protein_per_kg' => '0.5',
	'height' => '182',
	'gender' => 'male',
	'birthday' => '1990-04-12',
];

$sampleSpec = [
	['id' => 'weight', 'label' => 'Вес', 'unit' => 'кг', 'grp' => 'Тело', 'has_history' => true, 'position' => 0],
	['id' => 'waist', 'label' => 'Талия', 'unit' => 'см', 'grp' => 'Тело', 'has_history' => true, 'position' => 1],
	['id' => 'gender', 'label' => 'Пол', 'unit' => '', 'grp' => 'Профиль', 'has_history' => false, 'position' => 2],
];

$sampleEntries = [
	['id' => 'demo-m1', 'date' => KitDate::today(), 'time' => '08:00', 'values' => ['weight' => 77.4, 'waist' => 90.7]],
	['id' => 'demo-m2', 'date' => KitDate::addDays(KitDate::today(), -1), 'time' => '08:10', 'values' => ['weight' => 77.6]],
];

$sampleStock = [
	'id' => 'demo-stock',
	'product_id' => 'demo-product',
	'product_name' => 'Творог 5%',
	'quantity' => 250.0,
	'unit' => 'г',
	'added_at' => KitDate::today(),
];

/* Тот же запас, но потратили больше, чем купили: остаток отрицательный и
   показывается красным — состояние, которое легко не заметить в коде. */
$sampleNegStock = [
	'id' => 'demo-stock-neg',
	'product_id' => 'demo-product',
	'product_name' => 'Творог 5%',
	'quantity' => -50.0,
	'unit' => 'г',
	'added_at' => KitDate::today(),
];

$sampleTransactions = [
	['id' => 'demo-tx1', 'stock_id' => 'demo-stock', 'type' => 'purchase', 'quantity' => 250.0, 'date' => KitDate::today(), 'description' => 'Закупка творога'],
	['id' => 'demo-tx2', 'stock_id' => 'demo-stock', 'type' => 'consumption', 'quantity' => -150.0, 'date' => KitDate::today(), 'description' => 'Творог 5% (150г)'],
];

$sampleClipboard = [
	'scope' => 'meal',
	'sourceDate' => KitDate::today(),
	'meals' => [$sampleMeal],
	'label' => '09:30 · 2 продукта',
];

$sampleRowModel = [
	'id' => 'demo-row',
	'productId' => 'demo-product',
	'name' => 'Творог 5%',
	'calories' => 121,
	'protein' => 16,
	'fat' => 5,
	'carbs' => 3,
	'productWeight' => 200,
	'weight' => 150,
	'cost' => 89.9,
];

return [
	'title' => 'UI-кит',
	'lead' => 'Компоненты кита: у каждого образца живой пример и исходник рядом.',
	'groups' => [
		[
			'title' => 'Основа',
			'items' => [
				[
					'slug' => 'tokens',
					'title' => 'Токены',
					'note' => 'Цветовые роли, типографика и ритм: что каким классом делается.',
					'component' => 'calorimetr-kit://kit/tokens',
					'kind' => 'page',
					'samples' => [],
				],
				[
					'slug' => 'elements',
					'title' => 'Элементы',
					'note' => 'Кнопки, поля, бейджи, сообщения и подсказка — то, из чего собраны компоненты.',
					'component' => 'calorimetr-kit://kit/elements',
					'kind' => 'page',
					'samples' => [],
				],
			],
		],
		[
			'title' => 'День',
			'items' => [
				[
					'slug' => 'day-summary',
					'title' => 'Итоги дня',
					'note' => 'Ккал, вес, стоимость и БЖУ; белок зеленеет, когда набрана норма, а рядом видно, сколько осталось.',
					'component' => 'calorimetr-kit://components/day-summary',
					'samples' => [
						[
							'title' => 'Основное',
							'note' => 'Норма белка не набрана: показатель серый, справа «ещё 96», нормы в подсказке.',
							'params' => ['meals' => [$sampleMeal], 'profile' => $sampleProfile],
						],
						[
							'title' => 'Белок набран',
							'note' => 'Норма для желаемого веса перекрыта: показатель зелёный, приписки «ещё» нет.',
							'params' => ['meals' => [$sampleMeal], 'profile' => $sampleGoalProfile],
						],
					],
				],
				[
					'slug' => 'meal-card',
					'title' => 'Карточка приёма пищи',
					'note' => 'Время, продукты с КБЖУ, итоги и действия; добавление и правка продукта.',
					'component' => 'calorimetr-kit://components/meal-card',
					'samples' => [
						[
							'title' => 'Основное',
							'note' => 'Свёрнутая карточка: две строки продуктов и итог.',
							'params' => ['meal' => $sampleMeal, 'date' => KitDate::today(), 'catalog' => [$sampleProduct, $sampleProduct2], 'editId' => null, 'adding' => false],
						],
						[
							'title' => 'Правка продукта',
							'note' => 'Строка открыта на правку: поля и плашка «Итого».',
							'params' => ['meal' => $sampleMeal, 'date' => KitDate::today(), 'catalog' => [$sampleProduct], 'editId' => 'demo-row', 'adding' => false],
						],
						[
							'title' => 'Добавление продукта',
							'note' => 'Пустая строка продукта внизу приёма.',
							'params' => ['meal' => $sampleMeal, 'date' => KitDate::today(), 'catalog' => [$sampleProduct], 'editId' => null, 'adding' => true],
						],
					],
				],
				[
					'slug' => 'meal-form',
					'title' => 'Форма приёма пищи',
					'note' => 'Время и строки продуктов, добавление и удаление строк.',
					'component' => 'calorimetr-kit://components/meal-form',
					'samples' => [
						[
							'title' => 'Основное',
							'note' => 'Новый приём: время и две строки продукта.',
							'params' => ['date' => KitDate::today(), 'catalog' => [$sampleProduct], 'time' => '08:30', 'cancel' => 'true'],
						],
					],
				],
				[
					'slug' => 'product-row',
					'title' => 'Строка продукта',
					'note' => 'Семь полей КБЖУ/вес/цена и плашка «Итого».',
					'component' => 'calorimetr-kit://components/product-row',
					'samples' => [
						[
							'title' => 'Основное',
							'note' => 'Строка формы приёма: название, КБЖУ, граммы и цена.',
							'params' => ['model' => 'row', 'size' => 'text-sm', 'layout' => 'form', 'preview' => true, 'removable' => true],
							'xdata' => '{ row: ' . calorimetr_kit_js($sampleRowModel) . ', remove() {} }',
							'code' => <<<'CODE'
<div x-data="{ row: welbyEmptyProduct(), remove() {} }">
	<?= $this->fetch('calorimetr-kit://components/product-row', [
		'model' => 'row',
		'size' => 'text-sm',
		'layout' => 'form',
		'preview' => true,
		'removable' => true,
	]) ?>
</div>
CODE,
						],
						[
							'title' => 'Без превью',
							'note' => 'Превью можно выключить: строка без плашки «Итого».',
							'params' => ['model' => 'row', 'size' => 'text-sm', 'layout' => 'form', 'preview' => false, 'removable' => true],
							'xdata' => '{ row: ' . calorimetr_kit_js($sampleRowModel) . ', remove() {} }',
							'code' => <<<'CODE'
<div x-data="{ row: welbyEmptyProduct(), remove() {} }">
	<?= $this->fetch('calorimetr-kit://components/product-row', [
		'model' => 'row',
		'size' => 'text-sm',
		'layout' => 'form',
		'preview' => false,
		'removable' => true,
	]) ?>
</div>
CODE,
						],
					],
				],
				[
					'slug' => 'product-picker',
					'title' => 'Выбор продукта с подсказками',
					'note' => 'Поле названия и список совпадений из справочника.',
					'component' => 'calorimetr-kit://components/product-picker',
					'samples' => [
						[
							'title' => 'Основное',
							'note' => 'Начните вводить название — появится список.',
							'params' => ['model' => 'pick', 'id' => 'demo-picker'],
							'xdata' => '{ catalog: ' . calorimetr_kit_catalog_json([$sampleProduct, $sampleProduct2]) . ', pick: welbyEmptyProduct() }',
							'code' => <<<'CODE'
<div x-data="{ catalog: <?= calorimetr_kit_catalog_json($catalog) ?>, pick: welbyEmptyProduct() }">
	<?= $this->fetch('calorimetr-kit://components/product-picker', ['model' => 'pick', 'id' => 'product-name']) ?>
</div>
CODE,
						],
					],
				],
				[
					'slug' => 'date-nav',
					'title' => 'Календарь месяца',
					'note' => 'Сетка на 42 ячейки, стрелки месяцев, «Сегодня» на чужом месяце.',
					'component' => 'calorimetr-kit://components/date-nav',
					'samples' => [
						[
							'title' => 'Текущий месяц',
							'note' => 'Дни с приёмами отмечены, выбранный день выделен.',
							'params' => ['date' => KitDate::today()],
						],
						[
							'title' => 'Другой месяц',
							'note' => 'Календарь ушёл с текущего месяца — в строке появилась ссылка «Сегодня».',
							'params' => ['date' => KitDate::today(), 'month' => calorimetr_kit_month_shift(substr(KitDate::today(), 0, 7) . '-01', -1)],
						],
					],
				],
				[
					'slug' => 'date-bar',
					'title' => 'Дата на телефоне',
					'note' => 'Строка «‹ дата ›» для узких экранов с нативным выбором даты.',
					'component' => 'calorimetr-kit://components/date-bar',
					'samples' => [
						['title' => 'Основное', 'note' => 'Показывается только на узком экране.', 'params' => ['date' => KitDate::today()]],
					],
				],
				[
					'slug' => 'period-selector',
					'title' => 'Выбор периода',
					'note' => 'Кнопки «Неделя», «Месяц», «Квартал», «Полгода» для копирования.',
					'component' => 'calorimetr-kit://components/period-selector',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => []],
					],
				],
				[
					'slug' => 'clipboard-indicator',
					'title' => 'Буфер обмена',
					'note' => 'Плашка «что скопировано» с кнопками «Вставить сюда» и «Очистить».',
					'component' => 'calorimetr-kit://components/clipboard-indicator',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => ['clipboard' => $sampleClipboard, 'date' => KitDate::today()]],
					],
				],
			],
		],
		[
			'title' => 'Замеры',
			'items' => [
				[
					'slug' => 'dashboard-card',
					'title' => 'Дашборд',
					'note' => 'Вес и его изменения, средние калории со шкалой BMR, расходы за месяц.',
					'component' => 'calorimetr-kit://components/dashboard-card',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => ['profile' => $sampleProfile]],
					],
				],
				[
					'slug' => 'measurement-cards',
					'title' => 'Карточки замеров',
					'note' => 'Группы параметров с последним значением.',
					'component' => 'calorimetr-kit://components/measurement-cards',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => ['spec' => $sampleSpec, 'latest' => ['weight' => 77.4, 'waist' => 90.7]]],
					],
				],
				[
					'slug' => 'measurement-form',
					'title' => 'Новый замер',
					'note' => 'Дата, время и значения параметров по группам.',
					'component' => 'calorimetr-kit://components/measurement-form',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => ['spec' => $sampleSpec, 'paramId' => null, 'group' => null, 'redirect' => '/ui-kit/measurement-form', 'date' => KitDate::today(), 'time' => '08:00']],
					],
				],
				[
					'slug' => 'measurement-history',
					'title' => 'История замеров',
					'note' => 'Таблица записей: дата, время, колонка на параметр, удаление.',
					'component' => 'calorimetr-kit://components/measurement-history',
					'samples' => [
						['title' => 'Основное', 'note' => 'Две записи: сегодня и вчера.', 'params' => ['entries' => $sampleEntries, 'spec' => $sampleSpec, 'paramId' => null, 'group' => null, 'redirect' => '/ui-kit/measurement-history']],
						['title' => 'Пусто', 'note' => 'Записей нет — таблица показывает пустое состояние.', 'params' => ['entries' => [], 'spec' => $sampleSpec, 'paramId' => null, 'group' => null, 'redirect' => '/ui-kit/measurement-history']],
					],
				],
				[
					'slug' => 'profile-form',
					'title' => 'Профиль',
					'note' => 'Пол, дата рождения и опорные числа: вес, рост, цель, белок на кг.',
					'component' => 'calorimetr-kit://components/profile-form',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => ['profile' => $sampleProfile, 'spec' => $sampleSpec, 'redirect' => '/ui-kit/profile-form']],
					],
				],
				[
					'slug' => 'spec-editor',
					'title' => 'Настройка параметров',
					'note' => 'Аккордеон: чипы параметров, добавление своего, сброс набора.',
					'component' => 'calorimetr-kit://components/spec-editor',
					'samples' => [
						['title' => 'Основное', 'note' => 'Раскройте блок, чтобы увидеть чипы и форму.', 'params' => ['spec' => $sampleSpec, 'redirect' => '/ui-kit/spec-editor']],
					],
				],
			],
		],
		[
			'title' => 'Справочник и запасы',
			'items' => [
				[
					'slug' => 'product-fields',
					'title' => 'Поля продукта в приёме',
					'note' => 'Название, КБЖУ на 100 г, вес упаковки, съедено и цена.',
					'component' => 'calorimetr-kit://components/product-fields',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => ['prefix' => 'demo', 'product' => $sampleRow]],
					],
				],
				[
					'slug' => 'product-catalog-fields',
					'title' => 'Поля продукта в справочнике',
					'note' => 'КБЖУ на 100 г, вес упаковки, цена и состав с этикетки — без «Съедено».',
					'component' => 'calorimetr-kit://components/product-catalog-fields',
					'samples' => [
						[
							'title' => 'С составом',
							'note' => 'У творога заполнен состав с упаковки.',
							'params' => ['prefix' => 'demo', 'product' => $sampleProduct],
						],
					],
				],
				[
					'slug' => 'product-components-editor',
					'title' => 'Составной продукт',
					'note' => 'Строки состава с граммами и кнопка «Рассчитать КБЖУ».',
					'component' => 'calorimetr-kit://components/product-components-editor',
					'samples' => [
						[
							'title' => 'Основное',
							'note' => 'Один компонент в составе; «Рассчитать» пересчитывает КБЖУ.',
							'params' => ['prefix' => 'demo'],
							// Модель `productForm()` ждёт справочник и состояние формы;
							// кавычки в состоянии экранирует `calorimetr_kit_js()`, иначе
							// атрибут `x-data` закрылся бы на первом же `"`.
							'xdata' => 'productForm(' . calorimetr_kit_catalog_json([$sampleProduct]) . ', ' . calorimetr_kit_js([
								'composite' => true,
								'custom' => false,
								'components' => [['key' => 'c1', 'productId' => 'demo-product', 'name' => 'Творог 5%', 'grams' => 100]],
								'calories' => 121,
								'protein' => 16,
								'fat' => 5,
								'carbs' => 3,
								'weight' => 200,
								'cost' => 89.9,
							]) . ')',
							'code' => <<<'CODE'
<div x-data="productForm(<?= calorimetr_kit_catalog_json($catalog) ?>, { composite: true, components: [], calories: 0, protein: 0, fat: 0, carbs: 0, weight: 0, cost: 0 })">
	<?= $this->fetch('calorimetr-kit://components/product-components-editor', ['prefix' => 'product']) ?>
</div>
CODE,
						],
					],
				],
				[
					'slug' => 'product-recipe-fields',
					'title' => 'Фото и рецепт',
					'note' => 'Фото продукта (до 10), время готовки и шаги — у составного продукта.',
					'component' => 'calorimetr-kit://components/product-recipe-fields',
					'samples' => [
						[
							'title' => 'С рецептом',
							'note' => 'Составной продукт: видны время готовки и описание шагов.',
							'params' => ['prefix' => 'demo', 'product' => ['instructions' => 'Отварить картофель, обжарить котлеты.', 'cook_minutes' => 35]],
							// Модель `productForm()` держит превью и флаг удаления;
							// состояние передаётся строкой, как у редактора состава.
							'xdata' => 'productForm([], ' . calorimetr_kit_js([
								'composite' => true,
								'custom' => false,
								'components' => [],
								'calories' => 0,
								'protein' => 0,
								'fat' => 0,
								'carbs' => 0,
								'weight' => 0,
								'cost' => 0,
							]) . ')',
							'code' => <<<'CODE'
<div x-data="productForm(<?= calorimetr_kit_catalog_json($catalog) ?>, { composite: true, components: [], calories: 0, protein: 0, fat: 0, carbs: 0, weight: 0, cost: 0 })">
	<?= $this->fetch('calorimetr-kit://components/product-recipe-fields', ['prefix' => 'product', 'product' => $product]) ?>
</div>
CODE,
						],
						[
							'title' => 'Без рецепта',
							'note' => 'Обычный продукт: только фото, полей рецепта нет.',
							'params' => ['prefix' => 'demo2', 'product' => null],
							'xdata' => 'productForm([], ' . calorimetr_kit_js([
								'composite' => false,
								'custom' => false,
								'components' => [],
								'calories' => 0,
								'protein' => 0,
								'fat' => 0,
								'carbs' => 0,
								'weight' => 0,
								'cost' => 0,
							]) . ')',
						],
					],
				],
				[
					'slug' => 'stock-entry-row',
					'title' => 'Строка запаса',
					'note' => 'Продукт, остаток, единица, дата и действия; минус красный.',
					'component' => 'calorimetr-kit://components/stock-entry-row',
					'samples' => [
						['title' => 'Основное', 'note' => 'Остаток и кнопки правки и удаления.', 'params' => ['entry' => $sampleStock, 'editing' => false]],
						['title' => 'Отрицательный остаток', 'note' => 'Потратили больше, чем было: остаток красный.', 'params' => ['entry' => $sampleNegStock, 'editing' => false]],
					],
				],
				[
					'slug' => 'stock-purchase-form',
					'title' => 'Новая закупка',
					'note' => 'Выбор продукта из справочника или ручное название, количество и дата.',
					'component' => 'calorimetr-kit://components/stock-purchase-form',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => ['catalog' => [$sampleProduct, $sampleProduct2]]],
					],
				],
				[
					'slug' => 'stock-transactions',
					'title' => 'История операций',
					'note' => 'Движения по запасам с бейджами «Закупка», «Расход», «Корректировка».',
					'component' => 'calorimetr-kit://components/stock-transactions',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => ['transactions' => $sampleTransactions]],
					],
				],
			],
		],
		[
			'title' => 'Шаблоны',
			'items' => [
				[
					'slug' => 'template-meal-card',
					'title' => 'Шаблон приёма пищи',
					'note' => 'Карточка шаблона: имя, время, продукты и действия.',
					'component' => 'calorimetr-kit://components/template-meal-card',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => ['template' => ['id' => 'demo-tpl', 'name' => 'Мой завтрак', 'time' => '08:30', 'products' => $sampleMeal['products']], 'catalog' => [$sampleProduct], 'editing' => false, 'adding' => false, 'editProduct' => null, 'confirmDelete' => false, 'confirmProduct' => null]],
						['title' => 'Правка шаблона', 'note' => 'Имя и время становятся полями.', 'params' => ['template' => ['id' => 'demo-tpl', 'name' => 'Мой завтрак', 'time' => '08:30', 'products' => $sampleMeal['products']], 'catalog' => [$sampleProduct], 'editing' => true, 'adding' => false, 'editProduct' => null, 'confirmDelete' => false, 'confirmProduct' => null]],
					],
				],
				[
					'slug' => 'template-day-card',
					'title' => 'Шаблон дня',
					'note' => 'Приёмы пищи с продуктами и действиями.',
					'component' => 'calorimetr-kit://components/template-day-card',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => ['template' => ['id' => 'demo-day', 'name' => 'Обычный день', 'meals' => [$sampleMeal]], 'catalog' => [$sampleProduct], 'editing' => false, 'addingMeal' => false, 'addingProduct' => null, 'openMeal' => null, 'editMeal' => null]],
					],
				],
				[
					'slug' => 'template-product-fields',
					'title' => 'Поля продукта шаблона',
					'note' => 'Строка продукта внутри шаблона: выбор и граммы.',
					'component' => 'calorimetr-kit://components/template-product-fields',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => ['field' => 'product', 'prefix' => 'demo', 'product' => $sampleRow, 'catalog' => [$sampleProduct]]],
					],
				],
				[
					'slug' => 'template-form-row',
					'title' => 'Строка продукта шаблона',
					'note' => 'Строка формы шаблона: подсказки продукта, семь полей и превью.',
					'component' => 'calorimetr-kit://components/template-form-row',
					'samples' => [
						[
							'title' => 'Основное',
							'note' => '',
							'params' => ['model' => 'row', 'preview' => true, 'removableExpr' => 'true', 'removeClick' => 'noop()'],
							'xdata' => '{ row: ' . calorimetr_kit_js($sampleRowModel) . ', catalog: ' . calorimetr_kit_catalog_json([$sampleProduct]) . ', noop() {} }',
							'code' => <<<'CODE'
<div x-data="{ row: welbyEmptyProduct(), catalog: <?= calorimetr_kit_catalog_json($catalog) ?>, remove() {} }">
	<?= $this->fetch('calorimetr-kit://components/template-form-row', [
		'model' => 'row',
		'preview' => true,
		'removableExpr' => 'true',
		'removeClick' => 'remove()',
	]) ?>
</div>
CODE,
						],
					],
				],
			],
		],
		[
			'title' => 'Вход',
			'items' => [
				[
					'slug' => 'password-field',
					'title' => 'Поле пароля',
					'note' => 'Кнопка «показать» листает type поля.',
					'component' => 'calorimetr-kit://components/password-field',
					'samples' => [
						['title' => 'Основное', 'note' => 'Нажмите на глазик справа.', 'params' => ['name' => 'demo_password', 'autocomplete' => 'new-password']],
					],
				],
				[
					'slug' => 'oauth-buttons',
					'title' => 'Вход через сервис',
					'note' => 'Кнопки Google и Яндекс; показываются, только если ключи заданы.',
					'component' => 'calorimetr-kit://components/oauth-buttons',
					'samples' => [
						['title' => 'Основное', 'note' => 'Список провайдеров берётся из окружения.', 'params' => ['redirect' => '/ui-kit/oauth-buttons']],
					],
				],
			],
		],
		[
			'title' => 'Лендинг',
			'items' => [
				[
					'slug' => 'landing-header',
					'title' => 'Шапка лендинга',
					'note' => 'Логотип и ссылки входа; для вошедшего — «Открыть день».',
					'component' => 'calorimetr-kit://components/landing/header',
					'samples' => [
						['title' => 'Для гостя', 'note' => '', 'params' => ['authed' => false]],
					],
				],
				[
					'slug' => 'landing-hero',
					'title' => 'Первый экран лендинга',
					'note' => 'Бейдж, заголовок с градиентом и две кнопки.',
					'component' => 'calorimetr-kit://components/landing/hero',
					'samples' => [
						['title' => 'Для гостя', 'note' => '', 'params' => ['authed' => false]],
					],
				],
				[
					'slug' => 'landing-stats',
					'title' => 'Цифры лендинга',
					'note' => 'Полоса из четырёх пар «значение / подпись».',
					'component' => 'calorimetr-kit://components/landing/stats',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => []],
					],
				],
				[
					'slug' => 'landing-features',
					'title' => 'Возможности',
					'note' => 'Семь карточек с иконками и цветами из карты палитры.',
					'component' => 'calorimetr-kit://components/landing/features',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => []],
					],
				],
				[
					'slug' => 'landing-steps',
					'title' => 'Как это работает',
					'note' => 'Три пронумерованных шага в кругах.',
					'component' => 'calorimetr-kit://components/landing/steps',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => []],
					],
				],
				[
					'slug' => 'landing-preview',
					'title' => 'Макет интерфейса',
					'note' => 'Окно браузера с тремя колонками: приёмы, замеры, график.',
					'component' => 'calorimetr-kit://components/landing/preview',
					'samples' => [
						['title' => 'Основное', 'note' => '', 'params' => []],
					],
				],
				[
					'slug' => 'landing-cta',
					'title' => 'Призыв лендинга',
					'note' => 'Градиентная карточка с кнопкой регистрации.',
					'component' => 'calorimetr-kit://components/landing/cta',
					'samples' => [
						['title' => 'Для гостя', 'note' => '', 'params' => ['authed' => false]],
					],
				],
				[
					'slug' => 'landing-footer',
					'title' => 'Подвал лендинга',
					'note' => 'Бренд, ссылки и список функций.',
					'component' => 'calorimetr-kit://components/landing/footer',
					'samples' => [
						['title' => 'Для гостя', 'note' => '', 'params' => ['authed' => false]],
					],
				],
			],
		],
		// Скрытый раздел: `hidden` убирает пункт из индекса и меню кита, а
		// страница остаётся по прямой ссылке `/ui-kit/store-map`. Так карта
		// не занимает место в каталоге оформления: в продукте это страница
		// раздела «Магазины», и в ките она нужна только чтобы посмотреть её
		// отдельно от дневника.
		[
			'title' => 'Карта',
			'items' => [
				[
					'slug' => 'store-map',
					'title' => 'Карта магазинов',
					'note' => 'Тайлы OpenStreetMap и отметки магазинов — без библиотеки карт и без ключа API.',
					'component' => 'calorimetr-kit://components/store-map',
					'hidden' => true,
					'samples' => [
						[
							'title' => 'Две точки',
							'note' => 'Москва и Санкт-Петербург: карта сама выбирает зум, чтобы обе влезли.',
							'params' => [
								'height' => 'h-80',
								'stores' => [
									[
										'id' => 'demo-store-1',
										'name' => 'Пятёрочка на Ленина',
										'chain_name' => 'Пятёрочка',
										'address' => 'ул. Ленина, 5',
										'lat' => 55.7558,
										'lon' => 37.6173,
									],
									[
										'id' => 'demo-store-2',
										'name' => 'Магнит у вокзала',
										'chain_name' => 'Магнит',
										'address' => 'Невский пр., 85',
										'lat' => 59.9311,
										'lon' => 30.3609,
									],
								],
							],
						],
						[
							'title' => 'Без координат',
							'note' => 'Точек нет — подложка с подсказкой, карта не ломается.',
							'params' => ['stores' => [], 'height' => 'h-48'],
						],
					],
				],
			],
		],
	],
];
