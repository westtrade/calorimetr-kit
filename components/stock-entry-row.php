<?php

declare(strict_types=1);

/**
 * Строка текущих запасов: продукт, остаток, единица, дата, действия.
 *
 * Остаток — обычное число, поэтому правка сделана строкой под записью:
 * `?edit=<id>` раскрывает её, как `?edit` в дне. Отрицательный остаток
 * подсвечен фоном строки и красным числом: его видно, не читая значение.
 *
 * @var array<string,mixed> $entry   запись запаса
 * @var bool                $editing показать строку правки количества
 */

use Calorimetr\KitMath;

$editing ??= false;
$negative = (float) $entry['quantity'] < 0;
?>
<tr class="<?= clsx('hover:bg-gray-50 transition-colors', ['bg-red-50' => $negative]) ?>">
	<td class="px-4 py-3 text-sm font-medium text-gray-900"><?= $this->e((string) $entry['product_name']) ?></td>
	<td class="<?= clsx('px-4 py-3 text-right text-sm', ['text-red-600' => $negative, 'font-semibold' => $negative]) ?>">
		<?= calorimetr_kit_num($entry['quantity'], 2, true) ?>
	</td>
	<td class="px-4 py-3 text-right text-sm text-gray-500"><?= $this->e((string) $entry['unit']) ?></td>
	<td class="px-4 py-3 text-right text-sm text-gray-500"><?= $this->e((string) $entry['added_at']) ?></td>
	<td class="px-4 py-3 text-right">
		<form name="delete_entry" id="form-delete_entry-<?= $this->e((string) $entry['id']) ?>" method="post" action="/stock" class="contents">
			<?= csrf_field() ?>
			<input type="hidden" name="action" value="delete_entry">
			<input type="hidden" name="id" value="<?= $this->e((string) $entry['id']) ?>">
			<button type="submit" class="text-red-500 hover:text-red-700 text-sm">
				Удалить
			</button>
		</form>
	</td>
</tr>

<?php if ($editing): ?>
	<tr class="bg-blue-50/50">
		<td colspan="5" class="px-4 py-3">
			<form name="set_quantity" id="form-set_quantity-<?= $this->e((string) $entry['id']) ?>" method="post" action="/stock" class="flex flex-wrap items-end gap-2">
				<?= csrf_field() ?>
				<input type="hidden" name="action" value="set_quantity">
				<input type="hidden" name="id" value="<?= $this->e((string) $entry['id']) ?>">
				<div class="w-40">
					<label class="field-label" for="edit-quantity-<?= $this->e((string) $entry['id']) ?>">Количество (г)</label>
					<input
						id="edit-quantity-<?= $this->e((string) $entry['id']) ?>"
						type="number"
						name="quantity"
						step="1"
						required
						value="<?= $this->e(KitMath::num((float) $entry['quantity'])) ?>"
						class="field-input">
				</div>
				<button type="submit" class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-medium text-white hover:bg-blue-700">Сохранить</button>
				<a href="/stock" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50">Отмена</a>
			</form>
		</td>
	</tr>
<?php endif; ?>
