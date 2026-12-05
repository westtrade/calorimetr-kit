<?php

declare(strict_types=1);

/**
 * Профиль: вес, цель, белок на кг, рост, пол и дата рождения.
 *
 * Поля без истории берутся из spec (`birthday` — дата, остальные — текст),
 * затем идут четыре числовых поля
 * профиля. Пол — группа кнопок с радиокнопками внутри (`fieldset` + скрытое
 * `input[type=radio]` + подпись-кнопка со значком), а не выпадающий список:
 * вариантов три, и все они должны быть видны сразу.
 *
 * @var array<string,string>      $profile  значения профиля
 * @var list<array<string,mixed>> $spec     все параметры замеров
 * @var string                    $redirect адрес POST-формы
 */

$profile ??= [];
$spec ??= [];
$redirect ??= '/measurements';

$profileSpec = array_values(array_filter($spec, static fn (array $param): bool => empty($param['has_history'])));

$value = static fn (string $key): string => (string) ($profile[$key] ?? '');
?>
<div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
	<h2 class="mb-4 text-sm font-semibold text-gray-800">Профиль</h2>
	<form name="save_profile" id="form-save_profile" method="post" action="<?= $this->e($redirect) ?>">
		<?= csrf_field() ?>
		<input type="hidden" name="action" value="save_profile">

		<div class="grid grid-cols-2 gap-4">
			<?php foreach ($profileSpec as $param): ?>
				<?php $id = (string) $param['id']; ?>
				<?php if ($id === 'gender'): ?>
					<?php
					// Пол — группа кнопок, а не выпадающий список: все три варианта
					// видны сразу. Радио скрыто (`sr-only`), кнопкой работает его
					// подпись, а `peer-checked` подсвечивает выбранный вариант —
					// так группа остаётся обычной формой без JS: без Alpine и без
					// htmx выбранное значение всё равно уедет в POST.
					// На телефоне группа занимает обе колонки: три подписи в
					// половину ширины не влезают.
					$genders = [
						['male', 'Мужской', 'male'],
						['female', 'Женский', 'female'],
						['', 'Не указан', 'dash'],
					];
					?>
					<fieldset class="col-span-2 sm:col-span-1">
						<legend class="mb-1 block text-xs font-medium text-gray-600"><?= $this->e((string) $param['label']) ?></legend>
						<?php // Кнопки стоят вплотную и делят рамки: у первой скруглены левые
						// углы, у последней — правые, у средних углов нет, а каждая
						// следующая сдвинута на 1 px влево (`-ml-px`), чтобы рамки не
						// двоились. Выбранная кнопка поднимается над соседями (`z-10`),
						// иначе её синяя рамка перекрывалась бы серой рамкой соседа. ?>
						<div class="flex">
							<?php foreach ($genders as $index => [$genderValue, $genderLabel, $genderIcon]): ?>
								<?php $edge = $index === 0 ? 'rounded-l-lg' : ($index === count($genders) - 1 ? 'rounded-r-lg' : 'rounded-none'); ?>
								<label class="min-w-0 flex-1">
									<input type="radio" id="profile-gender-<?= $genderValue === '' ? 'none' : $this->e($genderValue) ?>" name="profile[gender]" value="<?= $this->e($genderValue) ?>" class="peer sr-only" <?= $value('gender') === $genderValue ? 'checked' : '' ?>>
									<span class="relative flex items-center justify-center gap-1.5 <?= $edge ?> <?= $index === 0 ? '' : '-ml-px' ?> border border-gray-300 px-2 py-2 text-sm text-gray-600 transition-colors hover:bg-gray-50 peer-checked:z-10 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:font-medium peer-checked:text-blue-700 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-500/20"><?= calorimetr_kit_icon($genderIcon, 'h-4 w-4 shrink-0') ?><span class="truncate"><?= $this->e($genderLabel) ?></span></span>
								</label>
							<?php endforeach; ?>
						</div>
					</fieldset>
				<?php else: ?>
					<div>
						<label for="profile-<?= $this->e($id) ?>" class="mb-1 block text-xs font-medium text-gray-600"><?= $this->e((string) $param['label']) ?></label>
						<?php if ($id === 'birthday'): ?>
							<input id="profile-birthday" type="date" name="profile[birthday]" value="<?= $this->e($value('birthday')) ?>" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
						<?php else: ?>
							<input id="profile-<?= $this->e($id) ?>" type="text" name="profile[<?= $this->e($id) ?>]" value="<?= $this->e($value($id)) ?>" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
						<?php endif; ?>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>

			<div>
				<label for="profile-weight" class="mb-1 block text-xs font-medium text-gray-600">Вес (кг)</label>
				<input id="profile-weight" type="text" inputmode="decimal" autocomplete="off" data-decimal name="profile[weight]" value="<?= $this->e($value('weight')) ?>" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
			</div>
			<div>
				<label for="profile-height" class="mb-1 block text-xs font-medium text-gray-600">Рост (см)</label>
				<input id="profile-height" type="text" inputmode="decimal" autocomplete="off" data-decimal name="profile[height]" value="<?= $this->e($value('height')) ?>" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
			</div>
			<div>
				<label for="profile-weight_goal" class="mb-1 block text-xs font-medium text-gray-600">Цель (кг)</label>
				<input id="profile-weight_goal" type="text" inputmode="decimal" autocomplete="off" data-decimal name="profile[weight_goal]" value="<?= $this->e($value('weight_goal')) ?>" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
			</div>
			<div>
				<label for="profile-protein_per_kg" class="mb-1 block text-xs font-medium text-gray-600">Белок (г/кг)</label>
				<input id="profile-protein_per_kg" type="text" inputmode="decimal" autocomplete="off" data-decimal placeholder="1.6" name="profile[protein_per_kg]" value="<?= $this->e($value('protein_per_kg')) ?>" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none">
			</div>
		</div>

		<button type="submit" class="mt-4 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-all hover:bg-blue-700 active:scale-[0.98]">
			Сохранить
		</button>
	</form>
</div>
