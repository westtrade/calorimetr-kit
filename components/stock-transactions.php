<?php

declare(strict_types=1);

/**
 * История операций с запасами: дата, тип, описание, количество.
 *
 * Новые операции сверху: порядок задаёт `Stock::transactions()` (дата, затем
 * порядок вставки). Удаления транзакции в слое данных нет, поэтому колонки
 * действий здесь нет.
 *
 * @var list<array<string,mixed>> $transactions движения по запасам
 */

use Calorimetr\KitMath;

$transactions ??= [];

// Подписи и цвета бейджа: неизвестный тип показывается корректировкой.
$types = [
	'purchase' => ['label' => 'Закупка', 'class' => 'bg-green-100 text-green-800'],
	'consumption' => ['label' => 'Расход', 'class' => 'bg-red-100 text-red-800'],
	'correction' => ['label' => 'Корректировка', 'class' => 'bg-gray-100 text-gray-800'],
];
?>
<div>
	<h2 class="mb-4 text-lg font-semibold text-gray-900">История операций</h2>
	<?php if ($transactions === []): ?>
		<div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-8 text-center text-gray-500">
			Нет операций с запасами.
		</div>
	<?php else: ?>
		<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
			<table class="w-full">
				<thead class="border-b border-gray-200 bg-gray-50">
					<tr>
						<th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Дата</th>
						<th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Тип</th>
						<th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Описание</th>
						<th class="px-4 py-3 text-right text-sm font-medium text-gray-600">Кол-во</th>
						<th class="px-4 py-3 text-right text-sm font-medium text-gray-600"></th>
					</tr>
				</thead>
				<tbody class="divide-y divide-gray-100">
					<?php foreach ($transactions as $transaction): ?>
						<?php
						$quantity = (float) $transaction['quantity'];
						$type = $types[(string) $transaction['type']] ?? $types['correction'];
						?>
						<tr class="hover:bg-gray-50 transition-colors">
							<td class="px-4 py-3 text-sm text-gray-600"><?= $this->e((string) $transaction['date']) ?></td>
							<td class="px-4 py-3 text-sm">
								<span class="<?= clsx('inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium', $type['class']) ?>">
									<?= $this->e($type['label']) ?>
								</span>
							</td>
							<td class="px-4 py-3 text-sm text-gray-900"><?= $this->e((string) $transaction['description']) ?></td>
							<td class="<?= clsx('px-4 py-3 text-right text-sm font-medium', [
								'text-green-600' => $quantity > 0,
								'text-red-600' => $quantity < 0,
							]) ?>">
								<?= $quantity > 0 ? '+' : '' ?><?= calorimetr_kit_num($quantity, 2, true) ?> г
							</td>
							<td class="px-4 py-3 text-right">
								<form name="delete_transaction" id="form-delete_transaction-<?= $this->e((string) $transaction['id']) ?>" method="post" action="/stock">
									<?= csrf_field() ?>
									<input type="hidden" name="action" value="delete_transaction">
									<input type="hidden" name="id" value="<?= $this->e((string) $transaction['id']) ?>">
									<button type="submit" class="text-sm text-red-500 hover:text-red-700">Удалить</button>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	<?php endif; ?>
</div>
