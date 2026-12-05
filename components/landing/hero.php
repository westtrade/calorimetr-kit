<?php

declare(strict_types=1);

/**
 * Первый экран лендинга: бейдж, заголовок, подзаголовок и две кнопки.
 *
 * @var bool $authed вошёл ли посетитель — кнопки ведут либо в приложение, либо на регистрацию
 */

$authed ??= false;
?>
<section class="relative overflow-hidden">
	<div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-purple-50"></div>
	<div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-blue-100/50 blur-3xl"></div>
	<div class="absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-purple-100/50 blur-3xl"></div>
	<div class="relative mx-auto max-w-5xl px-4 pt-20 pb-28 text-center">
		<div class="mb-6 inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-4 py-1.5 text-sm font-medium text-blue-700">
			<span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
			Бесплатно для всех
		</div>
		<h1 class="mb-6 text-5xl font-extrabold tracking-tight text-gray-900 sm:text-6xl">
			Контролируйте
			<span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">питание</span>
			<br>просто и удобно
		</h1>
		<p class="mx-auto mb-10 max-w-2xl text-lg text-gray-500">
			Welby помогает следить за калориями, белками, жирами и углеводами.
			Отслеживайте вес и замеры тела, управляйте запасами продуктов дома.
		</p>
		<div class="flex flex-col items-center justify-center gap-4 sm:flex-row">
			<a href="<?= $authed ? '/now' : '/register' ?>" class="rounded-xl bg-blue-600 px-8 py-3.5 text-base font-semibold text-white shadow-lg shadow-blue-500/25 transition-all hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-500/30">
				<?= $authed ? 'Открыть день' : 'Начать бесплатно' ?>
			</a>
			<a href="#features" hx-boost="false" class="rounded-xl border border-gray-200 bg-white px-8 py-3.5 text-base font-semibold text-gray-700 transition-all hover:border-gray-300 hover:bg-gray-50">
				Узнать больше
			</a>
		</div>
	</div>
</section>
