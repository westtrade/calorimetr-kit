<?php

declare(strict_types=1);

/**
 * Буфер обмена: плашка в правом нижнем углу.
 *
 * Показывается только когда что-то скопировано. «Вставить сюда» — обычная
 * форма: для периода она спрашивает подтверждение через `data-confirm`.
 *
 * @var array<string,mixed>|null $clipboard данные буфера обмена, их читает страница продукта
 * @var string $date ISO-дата открытого дня
 */

use Calorimetr\KitDate;

if ($clipboard === null) {
	return;
}

$isPeriod = ($clipboard['scope'] ?? '') === 'period';
$confirm = $isPeriod ? 'Вставить период начиная с этого дня? Приёмы будут скопированы по дням.' : null;
?>
<?php // На телефоне плашка поднимается над плавающей кнопкой чата: обе живут в
      // правом нижнем углу, и кнопка перекрыла бы «Вставить сюда». На широком
      // экране кнопки нет, поэтому там плашка снова у самой кромки. ?>
<div class="fixed right-4 bottom-[calc(5.5rem+env(safe-area-inset-bottom))] z-50 w-72 rounded-xl border border-gray-200 bg-white p-4 shadow-lg lg:bottom-4">
	<div class="flex items-start gap-3">
		<div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50">
			<?= calorimetr_kit_icon('clipboard', 'h-4 w-4 text-blue-600') ?>
		</div>
		<div class="min-w-0 flex-1">
			<div class="truncate text-sm font-medium text-gray-800"><?= $this->e((string) ($clipboard['label'] ?? '')) ?></div>
			<div class="mt-0.5 text-xs text-gray-400">
				<?= $this->e(KitDate::datePath((string) ($clipboard['sourceDate'] ?? $date))) ?>
				<?php if ($isPeriod): ?>
					· <?= $this->e(KitDate::datePath((string) $clipboard['periodStart'])) ?> – <?= $this->e(KitDate::datePath((string) $clipboard['periodEnd'])) ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div class="mt-3 flex gap-2">
		<form name="paste" id="form-paste" method="post" action="<?= $this->e(calorimetr_kit_day_url($date)) ?>" class="contents" <?= $confirm !== null ? 'data-confirm="' . $this->e($confirm) . '"' : '' ?>>
			<?= csrf_field() ?>
			<input type="hidden" name="action" value="paste">
			<button type="submit" class="flex-1 rounded-lg bg-green-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-green-700">Вставить сюда</button>
		</form>
		<form name="clear_clipboard" id="form-clear_clipboard" method="post" action="<?= $this->e(calorimetr_kit_day_url($date)) ?>" class="contents">
			<?= csrf_field() ?>
			<input type="hidden" name="action" value="clear_clipboard">
			<button type="submit" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-500 hover:bg-gray-50">Очистить</button>
		</form>
	</div>
</div>
