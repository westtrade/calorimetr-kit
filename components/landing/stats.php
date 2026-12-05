<?php

declare(strict_types=1);

/**
 * Полоса цифр под первым экраном: четыре пары «значение / подпись».
 *
 * @var list<array{value: string, label: string}> $stats пары для показа
 */

$stats ??= [
	['value' => '0₽', 'label' => 'Полностью бесплатно'],
	['value' => '30+', 'label' => 'Параметров замеров'],
	['value' => '1000+', 'label' => 'Продуктов в базе'],
	['value' => '24/7', 'label' => 'Доступ из браузера'],
];
?>
<section class="border-y border-gray-100 bg-gradient-to-b from-gray-50/80 to-white">
	<div class="mx-auto grid max-w-5xl grid-cols-2 gap-8 px-4 py-12 md:grid-cols-4">
		<?php foreach ($stats as $stat): ?>
			<div class="text-center">
				<div class="text-3xl font-bold text-gray-900"><?= $this->e($stat['value']) ?></div>
				<div class="mt-1 text-sm text-gray-500"><?= $this->e($stat['label']) ?></div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
