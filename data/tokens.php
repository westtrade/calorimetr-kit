<?php

declare(strict_types=1);

/**
 * Токены оформления кита: роли и классы, которыми роли делаются.
 *
 * Отдельного файла токенов у проекта нет: оформление — это Tailwind, и роль
 * («поверхность», «текст-подпись», «опасность») выражается набором утилит.
 * Таблица ниже — демо-набор бандла: страница `/ui-kit/tokens` показывает
 * каждый класс вживую. Это файл по умолчанию — проект, у которого роли свои,
 * называет свой файл настройкой `tokens`.
 *
 * Классы таблицы обязаны быть в собранном CSS. В проекте это проверяет его
 * `scripts/ui-kit-check` по `public/assets/app.css`; в ките — `static/kit.css`,
 * который собирается из компонентов, страниц и макета бандла.
 *
 * Поле `kind` говорит странице, как показать класс: `surface` — плашка цвета,
 * `text` — образец текста, `border` — рамка вокруг плашки, `space` — полоса
 * с отступом, `radius` — форма угла, `type` — строка набора.
 *
 * @return list<array{title: string, note: string, items: list<array{name: string, class: string, kind: string, note?: string}>}>
 */

return [
	[
		'title' => 'Текст',
		'note' => 'Четыре ступени насыщенности — больше не нужно: глаз читает иерархию по ней.',
		'items' => [
			['name' => 'Основной', 'class' => 'text-gray-900', 'kind' => 'text', 'note' => 'Заголовки и значения'],
			['name' => 'Обычный', 'class' => 'text-gray-700', 'kind' => 'text', 'note' => 'Текст в карточках'],
			['name' => 'Подпись', 'class' => 'text-gray-500', 'kind' => 'text', 'note' => 'Пояснения, единицы'],
			['name' => 'Тише', 'class' => 'text-gray-400', 'kind' => 'text', 'note' => 'Значки, редко — текст'],
			['name' => 'Действие', 'class' => 'text-blue-600', 'kind' => 'text', 'note' => 'Ссылки и акценты'],
			['name' => 'Выполнено', 'class' => 'text-emerald-600', 'kind' => 'text', 'note' => 'Норма набрана'],
			['name' => 'Опасность', 'class' => 'text-red-500', 'kind' => 'text', 'note' => 'Удаление, ошибки'],
		],
	],
	[
		'title' => 'Поверхности',
		'note' => 'Страница — серый фон, содержимое — белые карточки. Вложенных «карточек в карточке» нет.',
		'items' => [
			['name' => 'Страница', 'class' => 'bg-gray-50', 'kind' => 'surface'],
			['name' => 'Карточка', 'class' => 'bg-white', 'kind' => 'surface'],
			['name' => 'Поле', 'class' => 'bg-gray-100', 'kind' => 'surface', 'note' => 'Фон инпутов и чипов'],
			['name' => 'Рамка', 'class' => 'border-gray-200', 'kind' => 'border', 'note' => 'Граница карточек'],
			['name' => 'Рамка поля', 'class' => 'border-gray-300', 'kind' => 'border', 'note' => 'Граница инпутов'],
			['name' => 'Акцент', 'class' => 'bg-blue-600', 'kind' => 'surface', 'note' => 'Главная кнопка'],
			['name' => 'Акцент мягкий', 'class' => 'bg-blue-50', 'kind' => 'surface', 'note' => 'Подложка акцента'],
		],
	],
	[
		'title' => 'Статусы',
		'note' => 'Пара «мягкий фон + тёмный текст» на одну мысль: получилось, предупреждение, ошибка.',
		'items' => [
			['name' => 'Успех', 'class' => 'bg-green-50', 'kind' => 'surface', 'note' => 'Текст — text-green-700'],
			['name' => 'Провал', 'class' => 'bg-red-50', 'kind' => 'surface', 'note' => 'Текст — text-red-700'],
			['name' => 'Предупреждение', 'class' => 'bg-amber-50', 'kind' => 'surface', 'note' => 'Текст — text-amber-700'],
			['name' => 'Набрано', 'class' => 'bg-emerald-50', 'kind' => 'surface', 'note' => 'Белок у цели'],
		],
	],
	[
		'title' => 'Типографика',
		'note' => 'Один заголовок страницы, заголовки карточек — мелкие и полужирные.',
		'items' => [
			['name' => 'Заголовок страницы', 'class' => 'text-2xl', 'kind' => 'type', 'note' => 'С font-bold'],
			['name' => 'Заголовок блока', 'class' => 'text-lg', 'kind' => 'type', 'note' => 'С font-semibold'],
			['name' => 'Основной размер', 'class' => 'text-sm', 'kind' => 'type', 'note' => 'Почти весь интерфейс'],
			['name' => 'Мелкий', 'class' => 'text-xs', 'kind' => 'type', 'note' => 'Подписи и метки'],
			['name' => 'Цифры и коды', 'class' => 'font-mono', 'kind' => 'type', 'note' => 'Коды ошибок, ключи'],
			['name' => 'Полужирный', 'class' => 'font-semibold', 'kind' => 'type'],
			['name' => 'Жирный', 'class' => 'font-bold', 'kind' => 'type'],
		],
	],
	[
		'title' => 'Скругления и тень',
		'note' => 'Кнопки и инпуты — rounded-lg, карточки — rounded-xl, плашки — rounded.',
		'items' => [
			['name' => 'Плашка', 'class' => 'rounded', 'kind' => 'radius'],
			['name' => 'Кнопка', 'class' => 'rounded-lg', 'kind' => 'radius'],
			['name' => 'Карточка', 'class' => 'rounded-xl', 'kind' => 'radius'],
			['name' => 'Круг', 'class' => 'rounded-full', 'kind' => 'radius'],
			['name' => 'Тень', 'class' => 'shadow-sm', 'kind' => 'radius'],
		],
	],
	[
		'title' => 'Ритм',
		'note' => 'Шаг сетки — 4 px: gap-1 для тесных значков, gap-4 между блоками, py-6 по краю страницы.',
		'items' => [
			['name' => 'Между значками', 'class' => 'gap-1', 'kind' => 'space'],
			['name' => 'Внутри группы', 'class' => 'gap-2', 'kind' => 'space'],
			['name' => 'Внутри карточки', 'class' => 'gap-3', 'kind' => 'space'],
			['name' => 'Между блоками', 'class' => 'gap-4', 'kind' => 'space'],
			['name' => 'Между карточками', 'class' => 'gap-6', 'kind' => 'space'],
			['name' => 'Поле карточки', 'class' => 'p-4', 'kind' => 'space'],
			['name' => 'Край страницы', 'class' => 'py-6', 'kind' => 'space'],
		],
	],
];
