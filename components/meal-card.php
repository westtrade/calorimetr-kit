<?php

declare(strict_types=1);

/**
 * Карточка приёма пищи: время, продукты, итоги, действия.
 *
 * Скрытые формы (правка времени, правка строки, добавление продукта,
 * подтверждение удаления) переключает Alpine,
 * а сами действия остаются POST-формами: строка правки отправляет
 * `update_product`, строка добавления — `add_product`, время — `set_time`.
 * Так F5 не повторяет действие, а состояние строк не теряется при ошибке.
 *
 * В шапке карточки — «Добавить» с подписью (главное действие, и один значок
 * «+» читался как «ещё») и значок «Шаблоны»: под ним спрятаны «Копировать
 * приём» и «Сохранить шаблон». Подпись значка ушла в `aria-label`, подсказки
 * (`data-tip`) у него нет — подменю раскрывается наведением, и пузырёк
 * всплывал бы поверх его пунктов. Удаление приёма — крестик, как у строк
 * продуктов, шаблонов и замеров. Четыре подписи подряд растягивали шапку на
 * две строки и перевешивали время приёма.
 *
 * @var array{id: string, time: string, products: list<array<string,mixed>>} $meal
 * @var string                                                            $date    ISO-дата дня
 * @var list<array<string,mixed>>                                         $catalog справочник продуктов
 */

use Calorimetr\KitMath;

$catalog ??= [];

$rows = [];
$totals = ['calories' => 0.0, 'protein' => 0.0, 'fat' => 0.0, 'carbs' => 0.0, 'cost' => 0.0, 'weight' => 0.0];

foreach ($meal['products'] as $product) {
	$calc = KitMath::row($product);
	$rows[] = ['product' => $product, 'calc' => $calc];

	foreach ($calc as $key => $value) {
		$totals[$key] += $value;
	}
}

$url = calorimetr_kit_day_url($date);
$mealId = (string) $meal['id'];
?>
<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm" x-data="mealCard(<?= calorimetr_kit_catalog_json($catalog) ?>)">
	<div class="flex flex-wrap items-center justify-between gap-x-2 gap-y-1.5 border-b border-gray-100 bg-gray-50/50 px-3 py-3 sm:px-4">
		<!-- Время сдвинуто влево отрицательным отступом, чтобы цифры часов
		     начинались на одной вертикали с числами в таблице: у ячеек отступ
		     `px-4` (16 px), у шапки `px-3` → `sm:px-4`, а у самой кнопки ещё
		     `px-2`. Без сдвига время «висело» на 8 px правее колонки «ккал». -->
		<button
			type="button"
			x-show="!editTime"
			@click="startTime('<?= $this->e($meal['time']) ?>')"
			class="-ml-1 flex items-center gap-1.5 rounded-lg px-2 py-1 text-lg font-semibold transition-colors hover:bg-gray-100 hover:text-blue-600 sm:-ml-2">
			<?= $this->e($meal['time']) ?>
			<?= calorimetr_kit_icon('pencil-thin', 'h-3.5 w-3.5 text-gray-400') ?>
		</button>
		<form name="set_time" id="form-set_time-<?= $this->e((string) $mealId) ?>" method="post" action="<?= $this->e($url) ?>" x-show="editTime" x-cloak class="flex items-center gap-2">
			<?= csrf_field() ?>
			<input type="hidden" name="action" value="set_time">
			<input type="hidden" name="id" value="<?= $this->e($mealId) ?>">
			<!-- Высота поля — ровно как у кнопки времени (`h-9` = 36 px):
			     `type="time"` с `py-1.5` давал 42 px, шапка подрастала на 6 px и
			     карточка прыгала при входе в правку. -->
			<input type="time" name="time" x-model="time" class="h-9 rounded-lg border border-gray-300 px-3 text-lg font-semibold focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
			<button type="submit" class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700">OK</button>
			<button type="button" @click="editTime = false" class="rounded-lg px-3 py-1.5 text-xs font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-700">Отмена</button>
		</form>
		<!-- Пока правится время, на телефоне ряд действий скрыт: поле времени
		     с кнопками «OK» и «Отмена» шире строки, и без этого шапка
		     разъезжалась на вторую строку. На широком экране всё влезает
		     в одну строку, поэтому там действия остаются на месте.
		     Крестик удаления стоит ровно над крестиками удаления продуктов:
		     у ячеек таблицы отступ px-3, а у шапки px-3 → sm:px-4, поэтому на
		     широком экране ряд действий сдвинут на 4 px вправо (`sm:-mr-1`).
		     Размер кнопки и значка такой же, как у строки продукта, иначе
		     центры крестиков расходятся. -->
		<div class="flex flex-wrap items-center gap-1 sm:-mr-1 sm:gap-2"
			x-bind:class="editTime ? 'max-sm:hidden' : ''">
			<!-- «Добавить» подписана: это главное действие карточки, и один
			     значок «+» без текста читался как «ещё». Остальные действия
			     убраны в подменю «Шаблоны» — они нужны реже и раньше растягивали
			     шапку на две строки. -->
			<button type="button" x-on:click="startAdd()"
				class="flex items-center gap-1 rounded-lg bg-blue-50 px-2 py-1.5 text-xs font-medium text-blue-700 transition-colors hover:bg-blue-100">
				<?= calorimetr_kit_icon('plus', 'h-3.5 w-3.5') ?>
				Добавить</button>
			<!-- Активатор подменю — только значок: подпись «Шаблоны» занимала
			     место рядом с «Добавить» и снова растягивала шапку. Смысл
			     возвращает `aria-label`; `data-tip` тут НЕ ставим — подменю и так
			     раскрывается наведением, а пузырёк всплывал бы поверх его первых
			     пунктов. -->
			<!-- Подменю открывается наведением и кликом: мышь не должна
			     требовать лишнего нажатия, а на телефоне наведения нет, поэтому
			     клик остаётся открытием (закрывают уход курсора, клик мимо и
			     Escape). Панель лежит ВНУТРИ этой обёртки, поэтому уход в неё не
			     считается уходом из подменю. `pointerType` вместо
			     `(hover: hover)`: касание тоже присылает pointerenter, и без
			     проверки подменю открывалось бы от любого тапа. -->
			<div class="relative"
				x-on:pointerenter="if ($event.pointerType === 'mouse') tpl = true"
				x-on:pointerleave="if ($event.pointerType === 'mouse') tpl = false"
				x-on:click.outside="tpl = false"
				x-on:keydown.escape.window="tpl = false">
				<button type="button"
					x-on:click="tpl = true"
					x-bind:aria-expanded="tpl ? 'true' : 'false'"
					aria-haspopup="true"
					aria-controls="meal-templates-<?= $this->e($mealId) ?>"
					aria-label="Шаблоны"
					class="rounded-lg p-1.5 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40">
					<?= calorimetr_kit_icon('template', 'h-4 w-4') ?>
				</button>
				<!-- Отступ до панели — padding, а не margin: иначе между кнопкой
				     и меню остаётся мёртвая полоса, на которой click.outside
				     закрывает панель раньше, чем по ней кликнут. -->
				<div x-show="tpl" x-cloak
					x-transition:enter="transition ease-out duration-100"
					x-transition:enter-start="opacity-0 -translate-y-1"
					x-transition:enter-end="opacity-100 translate-y-0"
					x-transition:leave="transition ease-in duration-75"
					x-transition:leave-start="opacity-100 translate-y-0"
					x-transition:leave-end="opacity-0 -translate-y-1"
					class="absolute right-0 top-full z-40 pt-1.5">
					<div id="meal-templates-<?= $this->e($mealId) ?>"
						class="w-52 origin-top-right rounded-xl border border-gray-200 bg-white p-1 shadow-lg">
						<form name="copy_meal" id="form-copy_meal-<?= $this->e((string) $mealId) ?>" method="post" action="<?= $this->e($url) ?>" class="contents">
							<?= csrf_field() ?>
							<input type="hidden" name="action" value="copy_meal">
							<input type="hidden" name="id" value="<?= $this->e($mealId) ?>">
							<button type="submit"
								class="group flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-left text-sm text-gray-700 transition-colors hover:bg-blue-50 hover:text-blue-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40">
								<?= calorimetr_kit_icon('copy', 'h-4 w-4 text-gray-400 group-hover:text-blue-600') ?>
								Копировать приём
							</button>
						</form>
						<form name="save_meal_template" id="form-save_meal_template-<?= $this->e((string) $mealId) ?>" method="post" action="<?= $this->e($url) ?>" x-ref="tplForm" class="hidden">
							<?= csrf_field() ?>
							<input type="hidden" name="action" value="save_meal_template">
							<input type="hidden" name="id" value="<?= $this->e($mealId) ?>">
							<input type="hidden" name="name" x-ref="tplName">
						</form>
						<button type="button"
							x-on:click="tpl = false; const n = prompt('Название шаблона:'); if (n && n.trim()) { $refs.tplName.value = n.trim(); $refs.tplForm.requestSubmit(); }"
							class="group flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-left text-sm text-gray-700 transition-colors hover:bg-blue-50 hover:text-blue-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40">
							<?= calorimetr_kit_icon('template', 'h-4 w-4 text-gray-400 group-hover:text-blue-600') ?>
							Сохранить шаблон
						</button>
					</div>
				</div>
			</div>
			<form name="delete_meal" id="form-delete_meal-<?= $this->e((string) $mealId) ?>" method="post" action="<?= $this->e($url) ?>" class="contents">
				<?= csrf_field() ?>
				<input type="hidden" name="action" value="delete_meal">
				<input type="hidden" name="id" value="<?= $this->e($mealId) ?>">
				<button type="submit" class="rounded p-1 text-gray-400 transition-colors hover:bg-red-50 hover:text-red-500" data-tip="Удалить приём" aria-label="Удалить приём"><?= calorimetr_kit_icon('x', 'h-3.5 w-3.5') ?></button>
			</form>
		</div>
	</div>

	<div class="overflow-x-auto">
		<table class="w-full text-sm">
			<thead>
				<tr class="border-b border-gray-100 text-left text-xs text-gray-400">
					<th class="px-4 py-2 font-medium">Продукт</th>
					<th class="px-3 py-2 text-right font-medium">ккал</th>
					<th class="px-3 py-2 text-right font-medium">Б (г)</th>
					<th class="px-3 py-2 text-right font-medium">Ж (г)</th>
					<th class="px-3 py-2 text-right font-medium">У (г)</th>
					<th class="px-3 py-2 text-right font-medium">Съедено</th>
					<th class="px-3 py-2 text-right font-medium">Цена</th>
					<th class="px-3 py-2"></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($rows as $row): ?>
					<?php
					$product = $row['product'];
					$calc = $row['calc'];
					$productId = (string) $product['id'];
					$cost = (float) $product['product_weight'] > 0
						? (float) $product['cost'] * (float) $product['weight'] / (float) $product['product_weight']
						: (float) $product['cost'];
					?>
					<tr x-show="editing !== '<?= $this->e($productId) ?>'" class="border-b border-gray-50 transition-colors hover:bg-gray-50/50">
						<td class="px-4 py-2.5 font-medium"><?= $this->e((string) $product['name']) ?></td>
						<td class="px-3 py-2.5 text-right text-gray-600"><?= (int) round($calc['calories']) ?></td>
						<td class="px-3 py-2.5 text-right text-gray-600"><?= (int) round($calc['protein']) ?></td>
						<td class="px-3 py-2.5 text-right text-gray-600"><?= (int) round($calc['fat']) ?></td>
						<td class="px-3 py-2.5 text-right text-gray-600"><?= (int) round($calc['carbs']) ?></td>
						<td class="px-3 py-2.5 text-right font-medium text-gray-900"><?= calorimetr_kit_num($product['weight'], 2, true) ?>г</td>
						<td class="px-3 py-2.5 text-right text-gray-600"><?= calorimetr_kit_num($cost, 2) ?>₽</td>
						<td class="px-3 py-2.5">
							<div class="flex justify-end gap-1" x-show="confirmId !== '<?= $this->e($productId) ?>'">
								<button type="button" @click="startEdit(<?= $this->e(calorimetr_kit_product_json($product)) ?>)" class="rounded p-1 text-gray-400 transition-colors hover:bg-blue-50 hover:text-blue-600" aria-label="Редактировать">
									<?= calorimetr_kit_icon('pencil-thin', 'h-3.5 w-3.5') ?>
								</button>
								<button type="button" @click="confirmId = '<?= $this->e($productId) ?>'" class="rounded p-1 text-gray-400 transition-colors hover:bg-red-50 hover:text-red-500" aria-label="Удалить">
									<?= calorimetr_kit_icon('x', 'h-3.5 w-3.5') ?>
								</button>
							</div>
							<div class="flex items-center gap-1" x-show="confirmId === '<?= $this->e($productId) ?>'" x-cloak>
								<form name="delete_product" id="form-delete_product-<?= $this->e((string) $productId) ?>" method="post" action="<?= $this->e($url) ?>" class="contents">
									<?= csrf_field() ?>
									<input type="hidden" name="action" value="delete_product">
									<input type="hidden" name="id" value="<?= $this->e($productId) ?>">
									<button type="submit" class="rounded bg-red-600 px-2 py-0.5 text-xs text-white hover:bg-red-700">Да</button>
								</form>
								<button type="button" @click="confirmId = null" class="rounded px-2 py-0.5 text-xs text-gray-500 hover:bg-gray-100">Нет</button>
							</div>
						</td>
					</tr>

					<tr x-show="editing === '<?= $this->e($productId) ?>'" x-cloak class="border-b border-blue-100 bg-blue-50/50">
						<td colspan="8" class="px-4 py-3">
							<form name="update_product" id="form-update_product-<?= $this->e((string) $productId) ?>" method="post" action="<?= $this->e($url) ?>" class="space-y-3">
								<?= csrf_field() ?>
								<input type="hidden" name="action" value="update_product">
								<input type="hidden" name="id" value="<?= $this->e($productId) ?>">
								<input type="hidden" name="product_id" x-model="edit.productId">
								<?= $this->fetch('calorimetr-kit://components/product-row', [
									'model' => 'edit',
									'nameTemplate' => null,
									'idPrefix' => 'edit-' . $productId,
									'removable' => false,
									'size' => 'text-xs',
									'preview' => true,
									'layout' => 'card',
								]) ?>
								<div class="flex gap-2">
									<button type="submit" class="rounded-lg bg-blue-600 px-4 py-1.5 text-xs font-medium text-white hover:bg-blue-700">Сохранить</button>
									<button type="button" @click="editing = null" class="rounded-lg border border-gray-300 px-4 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">Отмена</button>
								</div>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>

				<tr x-show="adding" x-cloak class="border-b border-blue-100 bg-blue-50/50">
					<td colspan="8" class="px-4 py-3">
						<form name="add_product" id="form-add_product-<?= $this->e((string) $mealId) ?>" method="post" action="<?= $this->e($url) ?>" class="space-y-3">
							<?= csrf_field() ?>
							<input type="hidden" name="action" value="add_product">
							<input type="hidden" name="meal_id" value="<?= $this->e($mealId) ?>">
							<input type="hidden" name="product_id" x-model="draft.productId">
							<?= $this->fetch('calorimetr-kit://components/product-row', [
								'model' => 'draft',
								'nameTemplate' => null,
								'idPrefix' => 'new-' . $mealId,
								'removable' => false,
								'size' => 'text-xs',
								'preview' => true,
								'layout' => 'card',
							]) ?>
							<div class="flex gap-2">
								<button type="submit" class="rounded-lg bg-blue-600 px-4 py-1.5 text-xs font-medium text-white hover:bg-blue-700">Сохранить</button>
								<button type="button" @click="adding = false" class="rounded-lg border border-gray-300 px-4 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">Отмена</button>
							</div>
						</form>
					</td>
				</tr>
			</tbody>
			<tfoot>
				<tr class="border-t border-gray-200 bg-gray-50/50 font-medium">
					<td class="px-4 py-2.5 text-sm text-gray-700">Итого</td>
					<td class="px-3 py-2.5 text-right text-sm text-gray-900"><?= calorimetr_kit_num($totals['calories']) ?><span class="text-xs text-gray-400">ккал</span></td>
					<td class="px-3 py-2.5 text-right text-sm text-gray-900"><?= (int) round($totals['protein']) ?><span class="text-xs text-gray-400">г</span></td>
					<td class="px-3 py-2.5 text-right text-sm text-gray-900"><?= (int) round($totals['fat']) ?><span class="text-xs text-gray-400">г</span></td>
					<td class="px-3 py-2.5 text-right text-sm text-gray-900"><?= (int) round($totals['carbs']) ?><span class="text-xs text-gray-400">г</span></td>
					<td class="px-3 py-2.5 text-right text-sm text-gray-900"><?= (int) round($totals['weight']) ?><span class="text-xs text-gray-400">г</span></td>
					<td class="px-3 py-2.5 text-right text-sm text-gray-900"><?= calorimetr_kit_num($totals['cost'], 2) ?><span class="text-xs text-gray-400">₽</span></td>
					<td class="px-3 py-2.5"></td>
				</tr>
			</tfoot>
		</table>
	</div>
</div>
