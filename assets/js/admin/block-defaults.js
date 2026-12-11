	(function(){
		var root = document.querySelector('.tolstenko-df');
		if (!root) return;

		var panelGroupMap = {
			documents: 'landing',
			team: 'landing',
			cases: 'landing',
			programs: 'landing',
			banks: 'landing',
			flagship: 'landing',
			europe: 'landing',
			quiz: 'landing',
			hero_stats: 'landing',
			situations: 'landing',
			process: 'landing',
			cost: 'landing',
			blog_more: 'landing',
			faq: 'landing',
			field_template: 'main',
			case_section: 'post_sliders',
			reviews: 'post_sliders',
			service_section: 'post_sliders',
			service_section_filters: 'post_sliders',
			blog_section: 'post_sliders',
			blog_section_filters: 'post_sliders',
		};

		// Разложить панели по группам
		root.querySelectorAll('.tolstenko-df-panel').forEach(function(panel){
			var key = panel.getAttribute('data-panel');
			var group = panel.getAttribute('data-group') || panelGroupMap[key];
			if (!group) return;
			var slot = root.querySelector('.tolstenko-df-group-panels[data-group-panels="' + group + '"]');
			if (slot) slot.appendChild(panel);
		});
		var source = root.querySelector('.tolstenko-df-panels-source');
		if (source) source.remove();

		function escapeRegExp(str) {
			return String(str).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
		}

		function directRepeaterItems(listEl) {
			if (!listEl || !listEl.children) return [];
			return Array.prototype.filter.call(listEl.children, function(el){
				return el.matches && el.matches('[data-repeater-item]');
			});
		}

		function detectRepeaterPrefix(listEl, sampleItem) {
			if (listEl) {
				var attrPrefix = listEl.getAttribute('data-name-prefix');
				if (attrPrefix) return attrPrefix;
			}
			if (sampleItem) {
				var nameInputs = sampleItem.querySelectorAll('[name]');
				for (var i = 0; i < nameInputs.length; i++) {
					var n = nameInputs[i].getAttribute('name') || '';
					var m = n.match(/^(tolstenko_block_defaults(?:\[[^\]]+\])+?)\[\d+\](?:\[|$)/);
					if (m) return m[1];
				}
			}
			return '';
		}

		// Функция переиндексации элементов репитера (только прямых потомков, с учётом вложенных data-name-prefix)
		function reindexRepeater(listEl, namePrefix) {
			if (!listEl || !namePrefix) return;
			var items = directRepeaterItems(listEl);
			var regex = new RegExp('^' + escapeRegExp(namePrefix) + '\\[\\d+\\]');
			items.forEach(function(item, idx){
				var replacement = namePrefix + '[' + idx + ']';
				item.querySelectorAll('[name]').forEach(function(input){
					var name = input.getAttribute('name');
					if (name && regex.test(name)) {
						input.setAttribute('name', name.replace(regex, replacement));
					}
				});
				item.querySelectorAll('[data-name-prefix]').forEach(function(nestedList){
					var nestedPrefix = nestedList.getAttribute('data-name-prefix');
					if (nestedPrefix && regex.test(nestedPrefix)) {
						nestedList.setAttribute('data-name-prefix', nestedPrefix.replace(regex, replacement));
					}
				});
				// Обновляем data-атрибуты только для собственных кнопок перемещения элемента
				item.querySelectorAll('[data-move-up], [data-move-down]').forEach(function(btn){
					if (btn.closest('[data-repeater-item]') === item) {
						btn.dataset.index = idx;
					}
				});
			});
		}

		// Функция перемещения элемента
		function moveItem(item, direction) {
			var list = item.parentElement;
			var items = directRepeaterItems(list);
			var index = items.indexOf(item);
			var newIndex = index + direction;
			if (index < 0 || newIndex < 0 || newIndex >= items.length) return;

			var namePrefix = detectRepeaterPrefix(list, item);

			if (newIndex > index) {
				list.insertBefore(item, items[newIndex + 1] || null);
			} else {
				list.insertBefore(item, items[newIndex]);
			}

			if (namePrefix) {
				reindexRepeater(list, namePrefix);
			}
		}

		// Обработка кликов по кнопкам перемещения и удаления
		document.addEventListener('click', function(e){
			var target = e.target;
			if (target.closest && target.closest('[data-move-up]')) {
				e.preventDefault();
				var btn = target.closest('[data-move-up]');
				var item = btn.closest('[data-repeater-item]');
				if (item) moveItem(item, -1);
				return;
			}
			if (target.closest && target.closest('[data-move-down]')) {
				e.preventDefault();
				var btn = target.closest('[data-move-down]');
				var item = btn.closest('[data-repeater-item]');
				if (item) moveItem(item, 1);
				return;
			}
			var removeBtn = target.closest && target.closest('[data-remove-item]');
			if (removeBtn) {
				e.preventDefault();
				var item = removeBtn.closest('[data-repeater-item]');
				if (!item) return;
				var area = item.querySelector('textarea.wp-editor-area');
				if (area && area.id && window.wp && wp.editor && typeof wp.editor.remove === 'function') {
					try { wp.editor.remove(area.id); } catch (err) {}
				}
				var parentList = item.parentElement;
				var removePrefix = detectRepeaterPrefix(parentList, item);
				item.remove();
				if (parentList && removePrefix) {
					reindexRepeater(parentList, removePrefix);
				}
				return;
			}
			var addBtn = target.closest && target.closest('[data-add-item]');
			if (addBtn) {
				e.preventDefault();
				var key = addBtn.getAttribute('data-add-item');
				var panel = addBtn.closest('.tolstenko-df-panel') || document;
				// Ближайший к кнопке список с этим ключом — так работают и вложенные
				// повторители (например, преимущества внутри строки таблицы).
				var list = null;
				for (var scope = addBtn.parentElement; scope && !list; scope = scope.parentElement) {
					list = scope.querySelector('[data-repeater-list="' + key + '"]');
				}
				list = list || panel.querySelector('[data-repeater-list="' + key + '"]') || document.querySelector('[data-repeater-list="' + key + '"]');
				if (!list) return;
				var directItems = list.querySelectorAll(':scope > [data-repeater-item]');
				var idx = directItems.length;
				var html = '';
				// Общий способ: разметка пункта — в <template data-repeater-template="<ключ>"> таба,
				// __prefix__ — префикс имён из data-name-prefix списка, __i__ — уникальный индекс.
				var rowTpl = panel.querySelector && panel.querySelector('template[data-repeater-template="' + key + '"]');
				if (rowTpl) {
					html = rowTpl.innerHTML
						.replace(/__prefix__/g, list.getAttribute('data-name-prefix') || '')
						.replace(/__i__/g, String(Date.now() + idx));
				} else if (key === 'reviews-cards-list') {
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[reviews][cards][' + idx + '][title]" placeholder="Название (Яндекс, 2ГИС…)" style="flex:1"><input type="url" name="tolstenko_block_defaults[reviews][cards][' + idx + '][url]" placeholder="Ссылка" style="flex:1"><input type="number" min="0" max="5" step="0.1" name="tolstenko_block_defaults[reviews][cards][' + idx + '][rating]" value="5.0" style="width:80px" title="Рейтинг (4.9)"><input type="hidden" class="tolstenko-defaults-icon-id" name="tolstenko_block_defaults[reviews][cards][' + idx + '][icon]" value="0"><button type="button" class="button tolstenko-defaults-pick-icon">Иконка</button><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="icon-preview" style="margin-top:8px;"></div></div>';
				} else if (key === 'documents-list') {
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[documents][items][' + idx + '][title]" placeholder="Заглавие"><input type="hidden" class="tolstenko-defaults-icon-id" name="tolstenko_block_defaults[documents][items][' + idx + '][image]" value="0"><button type="button" class="button tolstenko-defaults-pick-icon">Выбрать изображение</button><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="row"><textarea name="tolstenko_block_defaults[documents][items][' + idx + '][text]" rows="2" placeholder="Описание"></textarea></div><div class="row"><textarea name="tolstenko_block_defaults[documents][items][' + idx + '][attributes]" rows="2" placeholder="Атрибуты (по одному в строке)"></textarea></div><div class="icon-preview cert-preview" style="margin-top:8px;"></div></div>';
				} else if (key === 'hero-stats-list') {
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[hero_stats][items][' + idx + '][num]" placeholder="Значение"><input type="text" name="tolstenko_block_defaults[hero_stats][items][' + idx + '][label]" placeholder="Подпись"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div></div>';
				} else if (key === 'situations-list') {
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[situations][items][' + idx + '][title]" placeholder="Заголовок"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="row"><textarea name="tolstenko_block_defaults[situations][items][' + idx + '][text]" rows="2" placeholder="Текст"></textarea></div></div>';
				} else if (key === 'process-list') {
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[process][items][' + idx + '][title]" placeholder="Название шага"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="row"><textarea name="tolstenko_block_defaults[process][items][' + idx + '][text]" rows="3" placeholder="Описание (HTML)"></textarea></div></div>';
		} else if (key === 'cost-prices-list') {
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[cost][prices][' + idx + '][name]" placeholder="Услуга"><input type="text" name="tolstenko_block_defaults[cost][prices][' + idx + '][value]" placeholder="Значение (HTML)"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div></div>';
} else if (key === 'programs-columns-list') {
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[programs][columns][' + idx + '][name]" placeholder="Название"><input type="hidden" class="tolstenko-defaults-icon-id" name="tolstenko_block_defaults[programs][columns][' + idx + '][flag]" value="0"><button type="button" class="button tolstenko-defaults-pick-icon">Флаг</button><input type="text" name="tolstenko_block_defaults[programs][columns][' + idx + '][accent]" placeholder="Акцент (1)" style="width:110px"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="icon-preview" style="margin-top:8px;"></div></div>';
				} else if (key === 'programs-rows-list') {
					var k = Date.now() + idx;
					var rp = 'tolstenko_block_defaults[programs][rows][' + k + ']';
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="' + rp + '[criterion]" placeholder="Критерий"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="muted">Значения по колонкам (по одному в строке)</div><div data-repeater-list="programs-values-list" data-name-prefix="' + rp + '[values]"></div><div class="actions"><button type="button" class="button" data-add-item="programs-values-list">Добавить значение</button></div></div>';
				} else if (key === 'programs-values-list') {
					var vp = list.getAttribute('data-name-prefix') || '';
					if (!vp) return;
					var vk = Date.now() + idx;
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="' + vp + '[' + vk + '][text]" placeholder="Значение" style="flex:1"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div></div>';
				} else if (key === 'banks-items-list') {
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[banks][items][' + idx + '][title]" placeholder="Заголовок карточки"><input type="hidden" class="tolstenko-defaults-icon-id" name="tolstenko_block_defaults[banks][items][' + idx + '][logo]" value="0"><button type="button" class="button tolstenko-defaults-pick-icon">Логотип</button><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="icon-preview" style="margin-top:8px;"></div><div class="row"><input type="text" name="tolstenko_block_defaults[banks][items][' + idx + '][type_text]" style="width:100%" placeholder="Тип счёта"></div><div class="cols"><input type="text" name="tolstenko_block_defaults[banks][items][' + idx + '][fact_1_label]" placeholder="Факт 1 — подпись"><input type="text" name="tolstenko_block_defaults[banks][items][' + idx + '][fact_1_value]" placeholder="Факт 1 — значение"></div><div class="cols"><input type="text" name="tolstenko_block_defaults[banks][items][' + idx + '][fact_2_label]" placeholder="Факт 2 — подпись"><input type="text" name="tolstenko_block_defaults[banks][items][' + idx + '][fact_2_value]" placeholder="Факт 2 — значение"></div><div class="cols"><input type="text" name="tolstenko_block_defaults[banks][items][' + idx + '][link_text]" placeholder="Кнопка"><input type="text" name="tolstenko_block_defaults[banks][items][' + idx + '][link_url]" placeholder="Ссылка кнопки"></div></div>';
<<<<<<< HEAD
} else if (key === 'flagship-cards-list') {
=======
				} else if (key === 'flagship-cards-list') {
>>>>>>> 2c84c89c9fe7e5e3f405c92a5795d92174d606ba
					var ck = Date.now() + idx;
					var cp = 'tolstenko_block_defaults[flagship][cards][' + ck + ']';
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="' + cp + '[country]" placeholder="Страна"><input type="hidden" class="tolstenko-defaults-icon-id" name="' + cp + '[flag]" value="0"><button type="button" class="button tolstenko-defaults-pick-icon">Флаг</button><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="icon-preview" style="margin-top:8px;"></div><div class="cols"><input type="text" name="' + cp + '[price]" placeholder="Цена (HTML)"><input type="text" name="' + cp + '[title]" placeholder="Название программы"></div><div class="row"><textarea name="' + cp + '[text]" rows="3" placeholder="Описание (HTML)"></textarea></div><div class="row"><div class="muted">Факты (иконка + параметр + значение)</div></div><div data-repeater-list="flagship-facts-list" data-name-prefix="' + cp + '[facts]"></div><div class="actions"><button type="button" class="button" data-add-item="flagship-facts-list">Добавить факт</button></div><div class="cols"><input type="text" name="' + cp + '[btn_text]" placeholder="Кнопка"><input type="text" name="' + cp + '[btn_url]" placeholder="Ссылка кнопки"></div></div>';
				} else if (key === 'flagship-links-list') {
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="hidden" class="tolstenko-defaults-icon-id" name="tolstenko_block_defaults[flagship][links][' + idx + '][icon]" value="0"><button type="button" class="button tolstenko-defaults-pick-icon">Иконка</button><input type="text" name="tolstenko_block_defaults[flagship][links][' + idx + '][url]" placeholder="Ссылка (https://wa.me/…, https://t.me/…)" style="flex:1"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="icon-preview" style="margin-top:8px;"></div></div>';
				} else if (key === 'flagship-rows-list') {
					var rk = Date.now() + idx;
					var rp = 'tolstenko_block_defaults[flagship][rows][' + rk + ']';
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="' + rp + '[name]" placeholder="Название (подпись — в &lt;span&gt;)" style="flex:1"><input type="hidden" class="tolstenko-defaults-icon-id" name="' + rp + '[flag]" value="0"><button type="button" class="button tolstenko-defaults-pick-icon">Флаг</button><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="icon-preview" style="margin-top:8px;"></div><div class="cols"><input type="text" name="' + rp + '[price]" placeholder="Стоимость"><input type="text" name="' + rp + '[term]" placeholder="Срок оформления"><input type="text" name="' + rp + '[link]" placeholder="Ссылка кнопки (пусто = #modal)"></div><div class="muted">Преимущества</div><div data-repeater-list="flagship-benefits-list" data-name-prefix="' + rp + '[benefits]"></div><div class="actions"><button type="button" class="button" data-add-item="flagship-benefits-list">Добавить преимущество</button></div></div>';
				} else if (key === 'seo-rows-list') {
					// Разметка строки — из <template> (theme_seo_section_render_admin_row в inc/seo-section.php).
					var seoTpl = document.getElementById('seo-row-template');
					if (seoTpl) html = seoTpl.innerHTML.replace(/__i__/g, String(Date.now() + idx));
				} else if (key === 'seo-items-list') {
					var sip = list.getAttribute('data-name-prefix') || '';
					if (!sip) return;
					var sik = Date.now() + idx;
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="' + sip + '[' + sik + '][title]" placeholder="Заголовок пункта" style="flex:1"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="row"><textarea name="' + sip + '[' + sik + '][text]" rows="2" placeholder="Текст пункта (HTML)"></textarea></div></div>';
				} else if (key === 'seo-gallery-list') {
					var sgp = list.getAttribute('data-name-prefix') || '';
					if (!sgp) return;
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="hidden" class="tolstenko-defaults-icon-id" name="' + sgp + '[' + (Date.now() + idx) + '][image]" value="0"><button type="button" class="button tolstenko-defaults-pick-icon">Фото</button><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="icon-preview" style="margin-top:8px;"></div></div>';
				} else if (key === 'quiz-stats-list') {
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[quiz][stats][' + idx + '][value]" placeholder="Значение (1 мин)"><input type="text" name="tolstenko_block_defaults[quiz][stats][' + idx + '][label]" placeholder="Подпись (на прохождение)" style="flex:1"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div></div>';
				} else if (key === 'quiz-steps-list') {
					var qp = 'tolstenko_block_defaults[quiz][steps][' + (Date.now() + idx) + ']';
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="' + qp + '[question]" placeholder="Вопрос" style="flex:1"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="muted">Варианты ответа</div><div data-repeater-list="quiz-options-list" data-name-prefix="' + qp + '[options]"></div><div class="actions"><button type="button" class="button" data-add-item="quiz-options-list">Добавить вариант</button></div></div>';
				} else if (key === 'quiz-options-list') {
					var op = list.getAttribute('data-name-prefix') || '';
					if (!op) return;
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="' + op + '[' + (Date.now() + idx) + '][text]" placeholder="Вариант ответа" style="flex:1"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div></div>';
				} else if (key === 'flagship-benefits-list') {
					var bp = list.getAttribute('data-name-prefix') || '';
					if (!bp) return;
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="' + bp + '[' + (Date.now() + idx) + '][text]" placeholder="Преимущество" style="flex:1"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div></div>';
				} else if (key === 'flagship-facts-list') {
					var fp = list.getAttribute('data-name-prefix') || '';
					if (!fp) return;
					var fk = Date.now() + idx;
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="hidden" class="tolstenko-defaults-icon-id" name="' + fp + '[' + fk + '][icon]" value="0"><button type="button" class="button tolstenko-defaults-pick-icon">Иконка</button><input type="text" name="' + fp + '[' + fk + '][param]" placeholder="Параметр" style="flex:1"><input type="text" name="' + fp + '[' + fk + '][value]" placeholder="Значение" style="flex:1"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="icon-preview" style="margin-top:8px;"></div></div>';
				} else if (key === 'europe-rows-list') {
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[europe][rows][' + idx + '][country]" placeholder="Страна"><input type="hidden" class="tolstenko-defaults-icon-id" name="tolstenko_block_defaults[europe][rows][' + idx + '][flag]" value="0"><button type="button" class="button tolstenko-defaults-pick-icon">Флаг</button><input type="text" name="tolstenko_block_defaults[europe][rows][' + idx + '][note]" placeholder="Примечание"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="icon-preview" style="margin-top:8px;"></div><div class="cols"><input type="text" name="tolstenko_block_defaults[europe][rows][' + idx + '][price]" placeholder="Стоимость"><input type="text" name="tolstenko_block_defaults[europe][rows][' + idx + '][term]" placeholder="Срок оформления"></div><div class="row"><textarea name="tolstenko_block_defaults[europe][rows][' + idx + '][benefits]" rows="3" placeholder="Преимущества (по одному в строке)"></textarea></div><div class="cols"><input type="text" name="tolstenko_block_defaults[europe][rows][' + idx + '][link_text]" placeholder="Ссылка — текст"><input type="text" name="tolstenko_block_defaults[europe][rows][' + idx + '][link_url]" placeholder="Ссылка — URL"></div></div>';
				} else if (key === 'faq-list') {
					var editorId = 'tolstenko_faq_redactor_' + idx + '_' + Date.now();
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[faq][items][' + idx + '][quest]" placeholder="Вопрос" style="width:100%"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="row tolstenko-faq-editor-wrap"><p class="description" style="margin:0 0 6px;">Ответ</p><textarea id="' + editorId + '" name="tolstenko_block_defaults[faq][items][' + idx + '][unswer]" rows="8" class="wp-editor-area"></textarea></div></div>';
					list.insertAdjacentHTML('beforeend', html);
					if (window.wp && wp.editor && typeof wp.editor.initialize === 'function') {
						wp.editor.initialize(editorId, {
							tinymce: {
								wpautop: true,
								plugins: 'charmap colorpicker hr lists paste tabfocus textcolor wordpress wpautoresize wpeditimage wpemoji wpgallery wplink wptextpattern',
								toolbar1: 'formatselect,bold,italic,bullist,numlist,blockquote,alignleft,aligncenter,alignright,link,unlink,wp_adv',
								toolbar2: 'strikethrough,hr,forecolor,pastetext,removeformat,charmap,outdent,indent,undo,redo'
							},
							quicktags: true,
							mediaButtons: true
						});
					}
					html = '';
				} else if (key === 'result-items-list') {
					var k = Date.now() + idx;
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[result][items][' + k + '][title]" placeholder="Название"><input type="hidden" class="tolstenko-defaults-icon-id" name="tolstenko_block_defaults[result][items][' + k + '][icon]" value="0"><button type="button" class="button tolstenko-defaults-pick-icon">Выбрать иконку</button><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="row"><textarea name="tolstenko_block_defaults[result][items][' + k + '][text]" rows="2" placeholder="Текст"></textarea></div><div class="icon-preview" style="margin-top:8px;"></div></div>';
				} else if (key === 'compare-rows-list') {
					var k = Date.now() + idx;
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[compare][rows][' + k + '][criterion]" placeholder="Критерий"><input type="text" name="tolstenko_block_defaults[compare][rows][' + k + '][self]" placeholder="Сам"><input type="text" name="tolstenko_block_defaults[compare][rows][' + k + '][mediator]" placeholder="Через посредника"><input type="text" name="tolstenko_block_defaults[compare][rows][' + k + '][us]" placeholder="Напрямую с нами"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div></div>';
				} else if (key === 'why_us-items-list') {
					var k = Date.now() + idx;
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[why_us][items][' + k + '][title]" placeholder="Название"><input type="hidden" class="tolstenko-defaults-icon-id" name="tolstenko_block_defaults[why_us][items][' + k + '][icon]" value="0"><button type="button" class="button tolstenko-defaults-pick-icon">Выбрать иконку</button><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="row"><textarea name="tolstenko_block_defaults[why_us][items][' + k + '][text]" rows="2" placeholder="Текст"></textarea></div><div class="icon-preview" style="margin-top:8px;"></div></div>';
				} else if (key === 'infra-items-list') {
					var k = Date.now() + idx;
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[infra][items][' + k + '][text]" placeholder="Пункт"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div></div>';
				} else if (key === 'about-stats-list') {
					var k = Date.now() + idx;
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[about][stats][' + k + '][num]" placeholder="Число"><button type="button" class="button move-btn" data-move-up title="Вверх">↑</button><button type="button" class="button move-btn" data-move-down title="Вниз">↓</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="row"><textarea name="tolstenko_block_defaults[about][stats][' + k + '][label]" rows="2" placeholder="Подпись (перенос строки = новая строка)"></textarea></div></div>';
				} else if (key === 'main-hero-list') {
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[main_hero][items][' + idx + '][title]" placeholder="Акцент (золотым)" style="flex:1"><button type="button" class="button move-btn" data-move-up title="Вверх">&uarr;</button><button type="button" class="button move-btn" data-move-down title="Вниз">&darr;</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="row"><textarea name="tolstenko_block_defaults[main_hero][items][' + idx + '][text]" rows="2" placeholder="Текст пункта"></textarea></div></div>';
				} else if (key === 'field-template-list') {
					html = '<div class="repeater-item" data-repeater-item><div class="cols"><input type="text" name="tolstenko_block_defaults[field_template][items][' + idx + '][title]" placeholder="Текстовое поле (заголовок)" style="flex:1"><button type="button" class="button move-btn" data-move-up title="Вверх">&uarr;</button><button type="button" class="button move-btn" data-move-down title="Вниз">&darr;</button><button type="button" class="button" data-remove-item>Удалить</button></div><div class="row"><textarea name="tolstenko_block_defaults[field_template][items][' + idx + '][text]" rows="2" placeholder="Текстовая область"></textarea></div></div>';
				}
				if (html) list.insertAdjacentHTML('beforeend', html);
			}
		});

		function refreshFaqEditors(){
			if (typeof tinymce === 'undefined') return;
			window.setTimeout(function(){
				var editors = tinymce.editors || [];
				for (var i = 0; i < editors.length; i++) {
					var ed = editors[i];
					if (!ed || !ed.id || (ed.id.indexOf('tolstenko_faq_redactor_') !== 0 && ed.id.indexOf('tolstenko_field_template_') !== 0)) continue;
					try {
						ed.fire('show');
						if (ed.theme && typeof ed.theme.resizeTo === 'function') {
							ed.theme.resizeTo('100%', 180);
						}
					} catch (err) {}
				}
			}, 60);
		}

		function activateTab(tab){
			if (!tab) return;
			var target = tab.getAttribute('data-panel');
			var group = tab.getAttribute('data-group') || panelGroupMap[target] || '';
			root.querySelectorAll('.tolstenko-df-tab').forEach(function(t){ t.classList.remove('active'); });
			root.querySelectorAll('.tolstenko-df-panel').forEach(function(p){ p.classList.remove('active'); });
			root.querySelectorAll('.tolstenko-df-tabs-group').forEach(function(g){ g.classList.remove('is-active'); });
			tab.classList.add('active');
			var panel = root.querySelector('.tolstenko-df-panel[data-panel="' + target + '"]');
			if (panel) panel.classList.add('active');
			var groupEl = root.querySelector('.tolstenko-df-tabs-group[data-group="' + group + '"]');
			if (groupEl) {
				groupEl.classList.add('is-active');
				groupEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
			}
			if (target === 'faq' || target === 'field_template' || target === 'about' || target === 'infra') refreshFaqEditors();
		}

		root.querySelectorAll('.tolstenko-df-tab').forEach(function(tab){
			tab.addEventListener('click', function(){
				activateTab(tab);
			});
		});

		var initial = root.querySelector('.tolstenko-df-tab.active') || root.querySelector('.tolstenko-df-tab');
		activateTab(initial);

		function assignBracketPath(target, keys, value) {
			var cur = target;
			for (var i = 0; i < keys.length; i++) {
				var k = keys[i];
				var isLast = (i === keys.length - 1);
				var nextKey = isLast ? null : keys[i + 1];
				if (isLast) {
					if (k === '') {
						if (Array.isArray(cur)) cur.push(value);
					} else {
						cur[k] = value;
					}
				} else {
					if (k === '') {
						var nextContainer = (nextKey === '') ? [] : {};
						cur.push(nextContainer);
						cur = nextContainer;
					} else {
						if (cur[k] === undefined || cur[k] === null || typeof cur[k] !== 'object') {
							cur[k] = (nextKey === '') ? [] : {};
						} else if (nextKey === '' && !Array.isArray(cur[k])) {
							cur[k] = [];
						}
						cur = cur[k];
					}
				}
			}
		}

		function serializeBlockDefaultsForm(form) {
			var payload = {};
			var serializedEls = [];
			var elements = form.elements || [];
			for (var i = 0; i < elements.length; i++) {
				var el = elements[i];
				if (!el || el.disabled || !el.name) continue;
				if (el.name.indexOf('tolstenko_block_defaults[') !== 0) continue;
				var tag = (el.tagName || '').toLowerCase();
				var type = (el.type || '').toLowerCase();
				if (tag === 'button' || type === 'submit' || type === 'button' || type === 'reset' || type === 'file') continue;
				serializedEls.push(el);
				if ((type === 'checkbox' || type === 'radio') && !el.checked) continue;

				var rest = el.name.slice('tolstenko_block_defaults'.length);
				var keys = [];
				var re = /\[([^\]]*)\]/g;
				var m;
				while ((m = re.exec(rest)) !== null) {
					keys.push(m[1]);
				}
				if (!keys.length) continue;

				if (tag === 'select' && el.multiple) {
					for (var o = 0; o < el.options.length; o++) {
						if (el.options[o].selected) {
							assignBracketPath(payload, keys, el.options[o].value);
						}
					}
				} else {
					assignBracketPath(payload, keys, el.value);
				}
			}
			return { payload: payload, elements: serializedEls };
		}

		var defaultsForm = root.closest('form');
		if (defaultsForm) {
			defaultsForm.addEventListener('submit', function(){
				if (typeof tinymce !== 'undefined' && typeof tinymce.triggerSave === 'function') {
					tinymce.triggerSave();
				}
				var jsonInput = defaultsForm.querySelector('input[name="tolstenko_block_defaults_json"]');
				if (jsonInput) {
					try {
						var res = serializeBlockDefaultsForm(defaultsForm);
						jsonInput.value = JSON.stringify(res.payload);
						// Отключаем отдельные поля перед отправкой, чтобы обойти PHP max_input_vars
						res.elements.forEach(function(el){ el.disabled = true; });
					} catch (err) {
						jsonInput.value = '';
					}
				}
			});
		}

		function bindIconPicker(scope){
			scope.querySelectorAll('.tolstenko-defaults-pick-icon').forEach(function(btn){
				if (btn.dataset.bound) return;
				btn.dataset.bound = '1';
				btn.addEventListener('click', function(ev){
					ev.preventDefault();
					if (typeof wp === 'undefined' || !wp.media) return;
					var row = btn.closest('[data-repeater-item], .tolstenko-defaults-image-row');
					if (!row) return;
					var input = row.querySelector('.tolstenko-defaults-icon-id');
					var preview = row.querySelector('.icon-preview');
					var frame = wp.media({ title: 'Выберите иконку', button: { text: 'Использовать' }, multiple: false, library: { type: 'image' } });
					frame.on('select', function(){
						var sel = frame.state().get('selection').first();
						if (!sel) return;
						var json = sel.toJSON();
						input.value = json.id || 0;
						var img = (json.sizes && json.sizes.thumbnail && json.sizes.thumbnail.url) || json.url || '';
						preview.innerHTML = img ? '<img src="' + img + '" alt="">' : '';
					});
					frame.open();
				});
			});
		}
		bindIconPicker(document);

		// «SEO-наполнение»: в строке видны только поля выбранного вида (data-seo-show).
		function syncSeoRow(row){
			var select = row.querySelector('[data-seo-layout]');
			if (!select) return;
			row.querySelectorAll('[data-seo-show]').forEach(function(box){
				if (box.closest('[data-seo-row]') !== row) return;
				box.hidden = box.getAttribute('data-seo-show').split(' ').indexOf(select.value) === -1;
			});
		}
		document.querySelectorAll('[data-seo-row]').forEach(syncSeoRow);
		document.addEventListener('change', function(e){
			if (e.target.matches && e.target.matches('[data-seo-layout]')) {
				syncSeoRow(e.target.closest('[data-seo-row]'));
			}
		});
		document.addEventListener('click', function(e){
			var btn = e.target;
			if (btn.matches && btn.matches('[data-add-item]')) {
				setTimeout(function(){ bindIconPicker(document); }, 0);
			}
			if (btn.matches && btn.matches('.tolstenko-defaults-remove-icon')) {
				e.preventDefault();
				var row = btn.closest('[data-repeater-item], .tolstenko-defaults-image-row');
				if (!row) return;
				var input = row.querySelector('.tolstenko-defaults-icon-id');
				var preview = row.querySelector('.icon-preview');
				if (input) input.value = '0';
				if (preview) { preview.innerHTML = ''; preview.style.display = 'none'; }
				btn.classList.add('hidden');
			}
		});

// ---------- Ссылки «Стоимость»: репитер как в записи «Команда» ----------
		(function(){
			var template = document.getElementById('cost-links-template');
			if (!template) return;

			var repeater = template.parentNode.querySelector('.cost-links-repeater');
			if (!repeater) return;

			var index = repeater.querySelectorAll('.cost-link-row').length;
			var frame = null;

			document.addEventListener('click', function(e){
				var target = e.target;
				if (!target || !target.closest) return;

				if (target.closest('.cost-add-link')) {
					e.preventDefault();
					repeater.insertAdjacentHTML('beforeend', template.innerHTML.replace(/__INDEX__/g, index));
					index++;
					return;
				}

				if (target.closest('.cost-remove-link')) {
					e.preventDefault();
					var rowToRemove = target.closest('.cost-link-row');
					if (rowToRemove) rowToRemove.remove();
					return;
				}if (target.closest('.cost-link-choose-icon')) {
					e.preventDefault();
					if (typeof wp === 'undefined' || !wp.media) return;

					var row = target.closest('.cost-link-row');
					if (!row) return;

					if (!frame) {
						frame = wp.media({
							title: 'Выберите SVG иконку',
							button: { text: 'Использовать иконку' },
							multiple: false,
							library: { type: 'image' }
						});

						frame.on('select', function(){
							var selection = frame.state().get('selection').first();
							if (!selection) return;

							var json = selection.toJSON();
							var activeRow = frame.__activeRow;
							if (!activeRow) return;

							activeRow.querySelector('.cost-link-icon-id').value = json.id || '';

							var preview = activeRow.querySelector('.cost-link-icon-preview');
							var img = (json.sizes && json.sizes.thumbnail && json.sizes.thumbnail.url) || json.url || '';

							if (preview) {
								preview.src = img;
								preview.style.display = img ? 'block' : 'none';
							}

							var removeIcon = activeRow.querySelector('.cost-link-remove-icon');
							if (removeIcon && img) removeIcon.classList.remove('hidden');
						});
					}

					frame.__activeRow = row;
					frame.open();
					return;
				}

				if (target.closest('.cost-link-remove-icon')) {
					e.preventDefault();
					var iconRow = target.closest('.cost-link-row');
					if (!iconRow) return;

					iconRow.querySelector('.cost-link-icon-id').value = '';

					var iconPreview = iconRow.querySelector('.cost-link-icon-preview');
					if (iconPreview) {
						iconPreview.src = '';
						iconPreview.style.display = 'none';
					}

					target.closest('.cost-link-remove-icon').classList.add('hidden');
				}
			});
		})();		function bindVideoPicker(scope){
			scope.querySelectorAll('.tolstenko-defaults-pick-video').forEach(function(btn){
				if (btn.dataset.bound) return;
				btn.dataset.bound = '1';
				btn.addEventListener('click', function(ev){
					ev.preventDefault();
					if (typeof wp === 'undefined' || !wp.media) return;
					var row = btn.closest('.tolstenko-defaults-image-row');
					if (!row) return;
					var input = row.querySelector('.tolstenko-defaults-icon-id');
					var preview = row.querySelector('.icon-preview');
					var frame = wp.media({
						title: 'Выберите видео',
						button: { text: 'Использовать' },
						multiple: false,
						library: { type: 'video' }
					});
					frame.on('select', function(){
						var sel = frame.state().get('selection').first();
						if (!sel) return;
						var json = sel.toJSON();
						input.value = json.id || 0;
						var name = (json.filename || json.title || json.url || '');
						if (name && name.indexOf('/') !== -1) {
							name = name.split('/').pop();
						}
						preview.textContent = name || '';
					});
					frame.open();
				});
			});
		}
		bindVideoPicker(document);
	})();
