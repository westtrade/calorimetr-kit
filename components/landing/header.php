<?php

declare(strict_types=1);

/**
 * Шапка лендинга: логотип и две ссылки — «Войти» и «Начать бесплатно».
 *
 * @var bool $authed вошёл ли посетитель — тогда вместо «Войти» показываем «День»
 */

$authed ??= false;
?>
<header class="sticky top-0 z-50 border-b border-gray-100 bg-white/80 backdrop-blur-md">
	<div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
		<a href="/" class="flex items-center gap-2.5">
			<img src="/assets/logo.svg" alt="Welby" class="h-8 w-8">
			<span class="wordmark text-xl">Welby</span>
		</a>
		<div class="flex items-center gap-3">
			<?php if ($authed): ?>
				<a href="/now" class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white shadow-sm transition-all hover:bg-blue-700 hover:shadow">
					Открыть день
				</a>
			<?php else: ?>
				<a href="/login" class="rounded-lg px-4 py-2 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900">
					Войти
				</a>
				<a href="/register" class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white shadow-sm transition-all hover:bg-blue-700 hover:shadow">
					Начать бесплатно
				</a>
			<?php endif; ?>
		</div>
	</div>
</header>
