// Блоки, привязанные к шаблонам страниц-архивов:
//  - «Слайдер рубрик услуг» скрыт на архиве услуг (карточки рубрик редактируются в рубриках);
//  - «Плитка услуг» — только на архиве услуг (шаблон «Archive service»);
//  - «Плитка статей» — только на архиве статей (шаблон «Archive blog»).
// Сервер отдаёт список блоков по сохранённому шаблону (theme_allowed_block_types);
// здесь — живое обновление при смене шаблона в боковой панели.
(function (wp) {
  if (!wp || !wp.data || !wp.blocks) {
    return;
  }

  var config = window.themeTemplateBlocks || {};
  var rules = Array.isArray(config.rules) ? config.rules : [];
  var lastTemplate = null;

  if (!rules.length) {
    return;
  }

  wp.data.subscribe(function () {
    var editor = wp.data.select('core/editor');
    var blockEditor = wp.data.select('core/block-editor');

    if (!editor || !blockEditor || !editor.getCurrentPostType || editor.getCurrentPostType() !== 'page') {
      return;
    }

    var template = editor.getEditedPostAttribute('template') || '';

    if (template === lastTemplate) {
      return;
    }
    lastTemplate = template;

    var allowed = blockEditor.getSettings().allowedBlockTypes;
    if (!Array.isArray(allowed)) {
      allowed = wp.blocks.getBlockTypes().map(function (type) {
        return type.name;
      });
    }
    allowed = allowed.slice();

    rules.forEach(function (rule) {
      var names = Array.isArray(rule.names) ? rule.names : [];
      var visible = rule.onlyOn
        ? (Array.isArray(rule.onlyOn) ? rule.onlyOn.indexOf(template) !== -1 : template === rule.onlyOn)
        : template !== rule.exceptOn;

      names.forEach(function (name) {
        var idx = allowed.indexOf(name);
        if (visible && idx === -1) {
          allowed.push(name);
        }
        if (!visible && idx !== -1) {
          allowed.splice(idx, 1);
        }
      });
    });

    wp.data.dispatch('core/block-editor').updateSettings({ allowedBlockTypes: allowed });
  });
})(window.wp);
