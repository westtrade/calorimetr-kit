<?php

declare(strict_types=1);

/**
 * Макет кита по умолчанию: самостоятельная страница без чужого оформления.
 *
 * Нужен, когда проект не задал настройку `layout`. У проекта своего макета
 * хватает — кит вставляется в его шапку и меню, — а общему бандлу нужен хоть
 * какой-то: страница обязана быть целым документом, иначе браузер покажет
 * голый фрагмент.
 *
 * Оформление. Классы компонентов собраны заранее в `static/kit.css`
 * (Tailwind v4 + forms + typography, источники — `components/`, `pages/`,
 * `layouts/` бандла). Собирать в проекте нечего: файл лежит готовым и
 * отдаётся маршрутом статики ядра (`/static/calorimetr-kit/kit.css`).
 * Плюс встроенные правила макета — шапка, `<pre>`, отступы страницы.
 *
 * Интерактив. Образцы держатся на Alpine-моделях из клиента проекта, а здесь
 * проекта нет: `static/vendor/alpine.min.js` и `static/kit.js` приносят
 * ровно те функции и модели, которые называют компоненты. Порядок обязателен:
 * `alpine:init` ловит `kit.js`, поэтому он идёт до библиотеки, а `defer`
 * сохраняет порядок выполнения.
 *
 * @var string $title
 */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex">
	<title><?= $this->e($title ?? 'UI-кит') ?></title>
	<link rel="stylesheet" href="<?= $this->e(\Calorimetr\Kit::asset('kit.css')) ?>">
	<style>
		:root { color-scheme: light; }
		body { margin: 0; padding: 0; font: 14px/1.5 ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; color: #111827; background: #f9fafb; }
		.kit-header { padding: 12px 24px; background: #fff; border-bottom: 1px solid #e5e7eb; }
		.kit-header a { color: #374151; font-weight: 600; text-decoration: none; }
		.kit-header span { color: #9ca3af; font-size: 12px; margin-left: 8px; }
		pre { overflow: auto; background: #111827; color: #f3f4f6; padding: 12px; border-radius: 8px; font-size: 11px; line-height: 1.6; }
		main { padding: 24px; }
		code { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
		[data-copy].is-copied { color: #047857; }
		[data-copy].is-failed { color: #b91c1c; }
	</style>
</head>
<body>
	<header class="kit-header">
		<a href="<?= $this->e(\Calorimetr\Kit::url()) ?>">UI-кит</a><span>плейграунд компонентов</span>
	</header>

	<main><?= $this->section('body') ?></main>

	<!-- Модели регистрируются до старта Alpine: `defer` держит порядок. -->
	<script src="<?= $this->e(\Calorimetr\Kit::asset('kit.js')) ?>" defer></script>
	<script src="<?= $this->e(\Calorimetr\Kit::asset('vendor/alpine.min.js')) ?>" defer></script>

	<script>
		// Копирование исходников и классов: кнопки страницы помечены `data-copy`.
		// Свой обработчик, потому что макет бандла не знает про `app.js` проекта.
		//
		// Ответ на нажатие — не только цвет: подпись меняется на «Скопировано»
		// (или «Не вышло»), иконка заменяется галочкой. Цвет читается, только
		// если смотреть на кнопку в момент клика, а на телефоне палец её
		// закрывает и курсора рядом нет.
		document.addEventListener('click', function (event) {
			var button = event.target.closest('[data-copy]');

			if (!button) {
				return;
			}

			event.preventDefault();

			var text = button.getAttribute('data-copy') || '';
			var label = button.querySelector('[data-copy-text]');
			var idle = label ? label.textContent : '';

			var show = function (state, caption) {
				button.classList.toggle('is-copied', state === 'done');
				button.classList.toggle('is-failed', state === 'failed');

				['idle', 'done', 'failed'].forEach(function (name) {
					var icon = button.querySelector('[data-copy-icon="' + name + '"]');

					if (icon) {
						icon.classList.toggle('hidden', name !== state);
					}
				});

				if (label) {
					label.textContent = caption;
				}
			};

			var reset = function () {
				show('idle', idle);
			};

			// Второй клик по «Скопировано» не должен оставлять вечный статус:
			// таймер перезапускается, а не складывается.
			clearTimeout(button._copyTimer);

			var done = function (ok) {
				show(ok ? 'done' : 'failed', ok ? 'Скопировано' : 'Не вышло');

				button._copyTimer = setTimeout(reset, 1600);
			};

			if (!navigator.clipboard || !window.isSecureContext) {
				done(false);

				return;
			}

			navigator.clipboard.writeText(text).then(
				function () { done(true); },
				function () { done(false); },
			);
		});
	</script>
</body>
</html>