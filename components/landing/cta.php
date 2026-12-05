<?php

declare(strict_types=1);

/**
 * Финальный призыв: цветная карточка с кнопкой регистрации.
 *
 * @var bool $authed вошёл ли посетитель — тогда кнопка ведёт в приложение
 */

$authed ??= false;
?>
<section class="bg-gradient-to-b from-white to-gray-50/30 py-20">
	<div class="mx-auto max-w-3xl px-4 text-center">
		<div class="rounded-3xl bg-gradient-to-r from-blue-600 to-purple-600 p-12 text-white shadow-2xl shadow-blue-500/20">
			<h2 class="mb-4 text-3xl font-bold">Начните трекать питание сегодня</h2>
			<p class="mb-8 text-blue-100">Бесплатно, без рекламы, без ограничений. Ваши данные — только ваши.</p>
			<a href="<?= $authed ? '/now' : '/register' ?>" class="inline-block rounded-xl bg-white px-8 py-3.5 text-base font-semibold text-blue-600 shadow-lg transition-all hover:bg-blue-50 hover:shadow-xl">
				<?= $authed ? 'Открыть день' : 'Зарегистрироваться бесплатно' ?>
			</a>
		</div>
	</div>
</section>
