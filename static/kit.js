// Демонстрационный рантайм кита: то, без чего образцы не отвечают на клик.
//
// Зачем файл здесь. Компоненты кита — копия компонентов проекта, и их
// интерактив держится на Alpine-моделях из `app.js` проекта: подсказки
// справочника, живой расчёт строки, карта магазинов, клавиши календаря.
// В проекте, где кита ещё нет, этих моделей нет — разметка отрисуется, а
// выпадающие списки и пересчёт молча не работают. Поэтому кит приносит
// минимальный набор: ровно те функции и модели, которые называют его
// образцы, ни строкой больше.
//
// Когда файл не нужен. Проект со своим клиентом (как `welby` с `app.js`)
// задаёт настройку `layout` — страницы кита встают в его макет, там уже есть
// и Alpine, и модели. Тогда этот файл не грузится вовсе: его подключает
// только `calorimetr-kit://layouts/base`.
//
// Alpine тоже не тащим: если в проекте его нет, разметка просто останется
// статичной. Своя копия библиотеки в бандле означала бы вторую версию Alpine
// на странице и её обслуживание.

// Пустая строка продукта. `crypto.randomUUID` есть только в защищённом
// контексте (https или localhost), поэтому запасной вариант обязателен:
// на http-стенде формы падали бы на пустом месте.
const welbyEmptyProduct = () => ({
	id: typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function'
		? crypto.randomUUID()
		: 'p' + Math.random().toString(36).slice(2),
	productId: '',
	name: '',
	calories: 0,
	protein: 0,
	fat: 0,
	carbs: 0,
	productWeight: 0,
	weight: 0,
	cost: 0,
	open: false,
});

// Число для экрана: разряды через неразрывный пробел. Копия `welby_num()`
// проекта — значение здесь считает клиент, сервер до этих мест не достаёт.
const welbyNum = (value, decimals = 0) => {
	const [whole, fraction] = Number(value).toFixed(decimals).split('.');
	const grouped = whole.replace(/\B(?=(\d{3})+(?!\d))/g, '\u00A0');

	return fraction === undefined ? grouped : `${grouped}.${fraction}`;
};

// Живой расчёт строки: КБЖУ и цена по введённым весу и продукту.
const welbyPreview = (p) => {
	const factor = p.weight / 100;
	const costFactor = p.productWeight > 0 ? p.weight / p.productWeight : 1;

	return {
		calories: Math.round(p.calories * factor),
		protein: Math.round(p.protein * factor),
		fat: Math.round(p.fat * factor),
		carbs: Math.round(p.carbs * factor),
		cost: (p.cost * costFactor).toFixed(2),
	};
};

// Подсказки справочника: поиск по подстроке, не больше восьми строк.
const welbySuggest = (catalog, name) => {
	const query = (name || '').trim().toLowerCase();

	if (query === '') return [];

	return catalog.filter((item) => item.name.toLowerCase().includes(query)).slice(0, 8);
};

// Выбор подсказки заполняет КБЖУ, вес упаковки и цену.
const welbyPick = (target, product) => {
	target.productId = product.id;
	target.name = product.name;
	target.calories = product.calories;
	target.protein = product.protein;
	target.fat = product.fat;
	target.carbs = product.carbs;
	target.productWeight = product.weight;
	target.cost = product.cost;
	target.open = false;
};

// Модели регистрируются до старта Alpine: тот проходит по `x-data` при
// загрузке, и `Alpine.data()` после старта на готовой разметке не сработает.
// Кнопка «показать пароль»: состояние поля сервер не хранит, а Alpine здесь
// ни при чём — обработчик навешивается на документ и живёт без библиотеки.
document.addEventListener('click', (event) => {
	const button = event.target.closest('[data-password-toggle]');

	if (!button) return;

	event.preventDefault();

	const field = button.parentElement.querySelector('input');

	if (!field) return;

	field.type = field.type === 'password' ? 'text' : 'password';

	const hide = button.querySelector('[data-password-icon="hide"]');
	const show = button.querySelector('[data-password-icon="show"]');

	if (hide) hide.classList.toggle('hidden', field.type === 'text');
	if (show) show.classList.toggle('hidden', field.type === 'password');
});

// Числовые поля принимают и точку, и запятую: `3,1` становится `3.1`.
// Фаза перехвата — раньше `x-model`, иначе модель прочитала бы запятую и
// `parseFloat` вернул бы целую часть. В `type="number"` браузер выбрасывал
// запятую целиком, поэтому такие поля в разметке — `type="text"` +
// `inputmode="decimal"` + `data-decimal`.
document.addEventListener(
	'input',
	(event) => {
		const field = event.target;

		if (!(field instanceof HTMLInputElement) || !field.hasAttribute('data-decimal')) return;

		const cleaned = field.value.replace(/,/g, '.').replace(/[^\d.]/g, '');
		const dot = cleaned.indexOf('.');
		const next = dot === -1 ? cleaned : cleaned.slice(0, dot + 1) + cleaned.slice(dot + 1).replace(/\./g, '');

		if (next !== field.value) field.value = next;
	},
	true,
);

document.addEventListener('alpine:init', () => {
	// Форма нового приёма: строки продуктов живут только на клиенте.
	Alpine.data('mealForm', (catalog, time) => ({
		catalog,
		time,
		rows: [welbyEmptyProduct()],

		add() {
			this.rows.push(welbyEmptyProduct());
		},

		remove(id) {
			this.rows = this.rows.filter((row) => row.id !== id);
		},
	}));

	// Карточка приёма: правка времени, правка строки, добавление продукта.
	Alpine.data('mealCard', (catalog) => ({
		catalog,
		time: '',
		editTime: false,
		editing: null,
		confirmId: null,
		adding: false,
		tpl: false,
		edit: welbyEmptyProduct(),
		draft: welbyEmptyProduct(),

		startTime(time) {
			this.time = time;
			this.editTime = true;
		},

		startEdit(product) {
			this.edit = { ...welbyEmptyProduct(), ...product, open: false };
			this.editing = product.id;
			this.confirmId = null;
		},

		startAdd() {
			this.draft = welbyEmptyProduct();
			this.adding = true;
		},
	}));

	// Форма продукта: состав и живой пересчёт КБЖУ по граммам.
	Alpine.data('productForm', (catalog, initial) => ({
		catalog,
		composite: !!initial?.composite,
		custom: !!initial?.custom,
		components: (initial?.components ?? []).map((row, i) => ({
			key: `c${i}`,
			productId: row.productId,
			name: row.name ?? '',
			grams: row.grams,
			open: false,
		})),
		calories: initial?.calories ?? 0,
		protein: initial?.protein ?? 0,
		fat: initial?.fat ?? 0,
		carbs: initial?.carbs ?? 0,
		weight: initial?.weight ?? 0,
		cost: initial?.cost ?? 0,
		newPhotos: [],

		pickPhotos(event) {
			const chosen = Array.from(event?.target?.files || []);

			// Старые адреса отзываем: браузер держал бы блобы до перезагрузки.
			for (const item of this.newPhotos) URL.revokeObjectURL(item.url);

			this.newPhotos = chosen.map((file) => ({ file, url: URL.createObjectURL(file) }));
		},

		add() {
			this.components.push({
				key: Math.random().toString(36).slice(2),
				productId: '',
				name: '',
				grams: 0,
				open: false,
			});
		},

		pickComponent(row, product) {
			row.productId = product.id;
			row.name = product.name;
			row.open = false;
		},

		remove(index) {
			this.components.splice(index, 1);
		},

		calc() {
			let calories = 0;
			let protein = 0;
			let fat = 0;
			let carbs = 0;
			let cost = 0;

			for (const row of this.components) {
				const product = this.catalog.find((item) => item.id === row.productId);
				if (!product) continue;

				const grams = Number(row.grams) || 0;
				const factor = grams / 100;
				calories += product.calories * factor;
				protein += product.protein * factor;
				fat += product.fat * factor;
				carbs += product.carbs * factor;
				const costPer100 = product.weight > 0 ? (product.cost / product.weight) * 100 : product.cost;
				cost += costPer100 * grams;
			}

			this.calories = Math.round(calories);
			this.protein = Math.round(protein * 10) / 10;
			this.fat = Math.round(fat * 10) / 10;
			this.carbs = Math.round(carbs * 10) / 10;
			this.cost = Math.round(cost * 100) / 100;
		},
	}));

	// Карта магазинов: тайлы OSM, проекция Меркатора, точки по координатам.
	Alpine.data('storeMap', (points) => ({
		points: Array.isArray(points) ? points : [],
		tiles: [],
		markers: [],
		observer: null,

		init() {
			this.render();

			// Поворот телефона и смена колонки меняют размер подложки:
			// без перерисовки тайлы остались бы от прежней ширины.
			if (typeof ResizeObserver === 'function') {
				this.observer = new ResizeObserver(() => this.render());
				this.observer.observe(this.$refs.canvas);
			}
		},

		destroy() {
			this.observer?.disconnect();
		},

		project(lat, lon, zoom) {
			const size = 256 * Math.pow(2, zoom);
			const clamped = Math.max(-85.05112878, Math.min(85.05112878, lat));
			const sin = Math.sin((clamped * Math.PI) / 180);

			return {
				x: ((lon + 180) / 360) * size,
				y: (0.5 - Math.log((1 + sin) / (1 - sin)) / (4 * Math.PI)) * size,
			};
		},

		render() {
			const canvas = this.$refs.canvas;

			if (!canvas) return;

			const width = canvas.clientWidth;
			const height = canvas.clientHeight;

			if (width === 0 || height === 0) return;

			const points = this.points;

			// Одна точка — квартал вокруг неё, несколько — самый крупный зум,
			// на котором все ещё влезают с полями.
			let zoom = 14;
			let centerLat = 55.7558;
			let centerLon = 37.6173;

			if (points.length > 0) {
				const lats = points.map((p) => p.lat);
				const lons = points.map((p) => p.lon);

				centerLat = (Math.min(...lats) + Math.max(...lats)) / 2;
				centerLon = (Math.min(...lons) + Math.max(...lons)) / 2;

				if (points.length > 1) {
					for (zoom = 17; zoom > 1; zoom -= 1) {
						const a = this.project(Math.min(...lats), Math.min(...lons), zoom);
						const b = this.project(Math.max(...lats), Math.max(...lons), zoom);

						if (b.x - a.x <= width - 48 && b.y - a.y <= height - 48) break;
					}
				}
			}

			const center = this.project(centerLat, centerLon, zoom);
			const originX = center.x - width / 2;
			const originY = center.y - height / 2;
			const count = Math.pow(2, zoom);

			const tiles = [];
			const firstX = Math.floor(originX / 256);
			const firstY = Math.floor(originY / 256);
			const lastX = Math.floor((originX + width) / 256);
			const lastY = Math.floor((originY + height) / 256);

			for (let x = firstX; x <= lastX; x += 1) {
				for (let y = firstY; y <= lastY; y += 1) {
					if (y < 0 || y >= count) continue;

					// Мир по горизонтали замыкается: номер тайла по модулю.
					const tileX = ((x % count) + count) % count;

					tiles.push({
						key: `${zoom}/${tileX}/${y}`,
						src: `https://tile.openstreetmap.org/${zoom}/${tileX}/${y}.png`,
						style: `left:${x * 256 - originX}px;top:${y * 256 - originY}px;width:256px;height:256px;`,
					});
				}
			}

			this.tiles = tiles;
			this.markers = points.map((point) => {
				const at = this.project(point.lat, point.lon, zoom);

				return {
					id: point.id,
					title: [point.chain, point.name].filter(Boolean).join(' · '),
					style: `left:${at.x - originX}px;top:${at.y - originY}px;`,
				};
			});
		},
	}));

	// Клавиши календаря: одна точка входа в tab-порядке, стрелки по клеткам.
	Alpine.data('calendarKeys', (today, month) => ({
		cells: [],

		init() {
			this.cells = [...this.$el.querySelectorAll('a[data-date]')];

			const shown = (cell) => !month || cell.dataset.date.slice(0, 7) === month;
			const start = this.cells.find((cell) => shown(cell) && cell.getAttribute('aria-current') === 'page')
				|| this.cells.find((cell) => shown(cell) && cell.getAttribute('aria-current') === 'date')
				|| this.cells.find(shown)
				|| this.cells[0];

			this.cells.forEach((cell) => {
				cell.tabIndex = cell === start ? 0 : -1;
			});
		},

		// Сдвиг фокуса на N клеток: ← → — день, ↑ ↓ — неделя.
		move(shift) {
			const index = this.cells.indexOf(document.activeElement);
			const target = this.cells[index + shift];

			if (!target) return;

			this.cells.forEach((cell) => {
				cell.tabIndex = -1;
			});

			target.tabIndex = 0;
			target.focus();
		},

		focusToday() {
			const cell = this.cells.find((item) => item.dataset.date === today);

			if (cell) cell.focus();
		},
	}));
});
