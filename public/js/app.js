/* StudyCirclePak — shared jQuery behaviour. */
(function ($) {
  'use strict';

  // Site root (works when the app is served from a sub-folder, e.g. localhost/…/public).
  var BASE = ($('meta[name="app-base"]').attr('content') || '').replace(/\/+$/, '');
  window.appUrl = function (path) { return BASE + '/' + String(path).replace(/^\/+/, ''); };

  $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'), Accept: 'application/json' } });

  // ---------- Toasts ----------
  var TOAST_ICONS = { success: 'bi-check-circle-fill', error: 'bi-x-circle-fill', info: 'bi-info-circle-fill' };
  window.showToast = function (message, type) {
    type = type || 'success';
    var $toast = $(
      '<div class="toast align-items-center t-' + type + '" role="status" aria-live="polite" aria-atomic="true">' +
        '<div class="d-flex align-items-center p-3 gap-2"><i class="bi ' + (TOAST_ICONS[type] || TOAST_ICONS.info) + '"></i>' +
        '<div class="flex-grow-1"></div><button type="button" class="btn-close btn-sm ms-2" data-bs-dismiss="toast" aria-label="Close"></button></div></div>'
    );
    $toast.find('.flex-grow-1').text(message);
    $('#toastArea').append($toast);
    var toast = new bootstrap.Toast($toast[0], { delay: 4000 });
    $toast.on('hidden.bs.toast', function () { $toast.remove(); });
    toast.show();
  };

  // ---------- Confirm dialog: <form data-confirm="Message" data-confirm-title="..." data-confirm-label="..."> ----------
  var pendingConfirmForm = null;
  $(document).on('submit', 'form[data-confirm]', function (e) {
    var $form = $(this);
    if ($form.data('confirmed')) return;
    e.preventDefault();
    pendingConfirmForm = $form;
    var $modal = $('#confirmModal');
    $modal.find('.modal-title').text($form.data('confirm-title') || 'Are you sure?');
    $modal.find('.confirm-message').text($form.data('confirm'));
    $modal.find('.confirm-go').text($form.data('confirm-label') || 'Confirm')
      .toggleClass('btn-danger', $form.data('confirm-danger') !== false && $form.data('confirm-danger') !== 'false')
      .toggleClass('btn-primary', $form.data('confirm-danger') === false || $form.data('confirm-danger') === 'false');
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });
  $(document).on('click', '#confirmModal .confirm-go', function () {
    if (!pendingConfirmForm) return;
    bootstrap.Modal.getInstance(document.getElementById('confirmModal')).hide();
    pendingConfirmForm.data('confirmed', true);
    var form = pendingConfirmForm[0];
    pendingConfirmForm = null;
    if (typeof form.requestSubmit === 'function') form.requestSubmit(); else form.submit();
  });

  // Disable submit buttons (with spinner) while a normal form posts.
  $(document).on('submit', 'form:not([data-no-loading])', function (e) {
    if (e.isDefaultPrevented()) return;
    var $btn = $(this).find('button[type="submit"]').not('[data-no-loading]');
    $btn.prop('disabled', true).prepend('<span class="spinner-border spinner-border-sm" aria-hidden="true"></span>');
  });

  // Restore buttons when the page is shown again from the back/forward cache.
  window.addEventListener('pageshow', function (e) {
    if (e.persisted) $('button[type="submit"]').prop('disabled', false).find('.spinner-border').remove();
  });

  // ---------- Bookmarks ----------
  window.toggleBookmark = function (id, onDone) {
    $.post(appUrl('bookmarks/' + id))
      .done(function (res) {
        showToast(res.bookmarked ? 'Saved to your bookmarks' : 'Removed from saved questions', 'success');
        if (onDone) onDone(res.bookmarked);
      })
      .fail(function (xhr) {
        if (xhr.status === 401) showToast('Log in to save questions for later.', 'info');
        else showToast('Could not update your bookmark. Please try again.', 'error');
      });
  };
  $(document).on('click', '[data-bookmark]', function () {
    var $btn = $(this);
    toggleBookmark($btn.data('bookmark'), function (on) {
      $btn.toggleClass('on', on).find('i').attr('class', on ? 'bi bi-bookmark-fill' : 'bi bi-bookmark');
      $btn.find('.label').text(on ? 'Saved' : 'Save');
    });
  });
  // ---------- Report a question ----------
  var reportQuestionId = null;
  $(document).on('click', '[data-report]', function () {
    reportQuestionId = $(this).attr('data-report');
    if (!reportQuestionId) return;
    var form = document.getElementById('reportForm');
    if (form) form.reset();
    bootstrap.Modal.getOrCreateInstance(document.getElementById('reportModal')).show();
  });
  $(document).on('submit', '#reportForm', function (e) {
    e.preventDefault();
    var $form = $(this), $btn = $form.find('[type=submit]').prop('disabled', true);
    $.post(appUrl('questions/' + reportQuestionId + '/report'), $form.serialize())
      .done(function () {
        bootstrap.Modal.getInstance(document.getElementById('reportModal')).hide();
        showToast('Thanks — this question has been reported for review.', 'success');
      })
      .fail(function (xhr) {
        showToast(xhr.status === 429 ? 'Too many reports — please try again later.'
          : (xhr.responseJSON && xhr.responseJSON.message) || 'Could not send your report. Please try again.', 'error');
      })
      .always(function () { $btn.prop('disabled', false); });
  });

  // ---------- Question list items (browse MCQs, search, saved) ----------
  $(document).on('click', '.q-item .q-head', function () {
    $(this).closest('.q-item').toggleClass('open');
  });
  $(document).on('click', '.q-item .option-btn', function () {
    var $item = $(this).closest('.q-item');
    if ($item.data('revealed')) return;
    $item.data('revealed', true);
    var selected = $(this).data('key');
    var correct = $item.data('correct');
    $item.find('.option-btn').prop('disabled', true).each(function () {
      var key = $(this).data('key');
      if (key === correct) $(this).addClass('correct').find('.key').html('<i class="bi bi-check-lg"></i>');
      else if (key === selected) $(this).addClass('wrong').find('.key').html('<i class="bi bi-x-lg"></i>');
    });
    var $exp = $item.find('.explanation');
    $exp.find('.verdict').html(selected === correct
      ? '<span class="text-success fw-semibold"><i class="bi bi-check-circle"></i> Correct answer!</span>'
      : '<span class="text-danger fw-semibold"><i class="bi bi-x-circle"></i> Incorrect — correct answer is ' + correct + '</span>');
    $exp.removeClass('d-none');
  });

  // ---------- Filters ----------
  $(document).on('change', '[data-autosubmit]', function () { $(this).closest('form').trigger('submit'); });
  var debounceTimer;
  $(document).on('input', '[data-autosubmit-debounce]', function () {
    var $form = $(this).closest('form');
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(function () { $form.trigger('submit'); }, 450);
  });

  // Dependent "Subject" select: <select data-subjects-for="#categorySelect" data-subjects='{"slug-or-id":["A","B"]}'>
  function refreshSubjects($subject) {
    var map = $subject.data('subjects') || {};
    var key = $($subject.data('subjects-for')).val();
    var current = $subject.data('current') || $subject.val();
    var placeholder = $subject.data('placeholder') || 'All Subjects';
    $subject.empty().append($('<option value="">').text(placeholder));
    (map[key] || []).forEach(function (name) {
      $subject.append($('<option>').val(name).text(name).prop('selected', name === current));
    });
    $subject.prop('disabled', !key);
    $subject.data('current', '');
  }
  $('[data-subjects-for]').each(function () {
    var $subject = $(this);
    refreshSubjects($subject);
    $($subject.data('subjects-for')).on('change', function () { refreshSubjects($subject); });
  });

  // Client-side table filter: <input data-filter-table="#usersTable">
  $(document).on('input', '[data-filter-table]', function () {
    var term = $(this).val().toLowerCase();
    $($(this).data('filter-table')).find('tbody tr').each(function () {
      $(this).toggle($(this).text().toLowerCase().indexOf(term) !== -1);
    });
  });

  // FAQ accordion handled by Bootstrap collapse; no JS needed.

  // ---------- Admin CRUD modals ----------
  // <button data-modal-create="#categoryModal"> / <button data-modal-edit="#categoryModal" data-action="/admin/categories/3" data-record='{...}'>
  function fillForm($modal, record) {
    var $form = $modal.find('form');
    $.each(record, function (name, value) {
      var $field = $form.find('[name="' + name + '"]');
      if (!$field.length) return;
      if ($field.is(':checkbox')) $field.prop('checked', !!value);
      else $field.val(value === null ? '' : value);
    });
  }
  $(document).on('click', '[data-modal-create]', function () {
    var $modal = $($(this).data('modal-create'));
    var $form = $modal.find('form');
    $form[0].reset();
    $form.attr('action', $form.data('store-url'));
    $form.find('input[name="_method"]').val('POST');
    $form.find('input[name="_form"]').val('create');
    fillForm($modal, $form.data('defaults') || {});
    $modal.find('.modal-title').text($modal.data('create-title'));
    $modal.find('.submit-label').text($modal.data('create-label'));
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });
  $(document).on('click', '[data-modal-edit]', function () {
    var $modal = $($(this).data('modal-edit'));
    var $form = $modal.find('form');
    $form[0].reset();
    $form.attr('action', $(this).data('action'));
    $form.find('input[name="_method"]').val('PUT');
    $form.find('input[name="_form"]').val('edit:' + $(this).data('action'));
    fillForm($modal, $(this).data('record'));
    $modal.find('.modal-title').text($modal.data('edit-title'));
    $modal.find('.submit-label').text('Save Changes');
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });
  // Re-open a modal after a failed validation (server renders data-reopen on the modal).
  $('.modal[data-reopen]').each(function () {
    var $modal = $(this);
    var formKey = String($modal.data('reopen'));
    var $form = $modal.find('form');
    if (formKey.indexOf('edit:') === 0) {
      $form.attr('action', formKey.slice(5));
      $form.find('input[name="_method"]').val('PUT');
      $modal.find('.modal-title').text($modal.data('edit-title'));
      $modal.find('.submit-label').text('Save Changes');
    } else {
      $form.attr('action', $form.data('store-url'));
      $form.find('input[name="_method"]').val('POST');
      $modal.find('.modal-title').text($modal.data('create-title'));
      $modal.find('.submit-label').text($modal.data('create-label'));
    }
    $form.find('input[name="_form"]').val(formKey);
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });

  // Submission review modal: <button data-review='{...}' data-action="...">
  $(document).on('click', '[data-review]', function () {
    var s = $(this).data('review');
    var $modal = $('#reviewModal');
    $modal.find('form').attr('action', $(this).data('action'));
    $modal.find('[data-field]').each(function () { $(this).text(s[$(this).data('field')] || ''); });
    $modal.find('.diff-badge').attr('class', 'sc-badge diff-badge ' + s.difficultyTone);
    $modal.find('.review-option').each(function () {
      var key = $(this).data('key');
      $(this).toggleClass('border-success bg-success-subtle text-success-emphasis', key === s.correct)
        .find('.text').text(s.options[key]);
    });
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });

  // Bulk select (admin questions)
  $(document).on('change', '#selectAll', function () {
    $('.row-check').prop('checked', this.checked).trigger('change');
  });
  $(document).on('change', '.row-check', function () {
    var n = $('.row-check:checked').length;
    $('#bulkBar').toggleClass('d-none', n === 0).find('.count').text(n);
    $('#selectAll').prop('checked', n > 0 && n === $('.row-check').length);
  });

  // ---------- Charts (Chart.js) ----------
  var PALETTE = ['#2a78d6', '#eb6834', '#1baf7a', '#eda100', '#e87ba4', '#008300'];
  var GRID = '#e1e0d9', TICK = '#898781';
  if (window.Chart) {
    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.font.size = 12;
  }
  $('[data-chart]').each(function () {
    if (!window.Chart) return;
    var el = this, cfg = $(el).data('chart'), canvas = $('<canvas>').appendTo(el)[0], chart;
    var unit = cfg.unit || '';
    if (cfg.type === 'donut') {
      var total = cfg.values.reduce(function (a, b) { return a + b; }, 0);
      chart = new Chart(canvas, {
        type: 'doughnut',
        data: { labels: ['Correct', 'Incorrect', 'Skipped'], datasets: [{ data: total ? cfg.values : [0, 0, 1], backgroundColor: ['#10b981', '#f43f5e', '#cbd5e1'], borderWidth: 0, spacing: 2, borderRadius: 4 }] },
        options: { cutout: '72%', responsive: true, maintainAspectRatio: false, animation: false, plugins: { legend: { display: false }, tooltip: { enabled: total > 0 } } }
      });
    } else if (cfg.type === 'line') {
      chart = new Chart(canvas, {
        type: 'line',
        data: { labels: cfg.labels, datasets: [{ label: cfg.label || '', data: cfg.values, borderColor: '#2563eb', backgroundColor: '#2563eb', borderWidth: 2, tension: .35, pointRadius: 4, pointBorderColor: '#fff', pointBorderWidth: 2, pointHoverRadius: 5 }] },
        options: {
          responsive: true, maintainAspectRatio: false, animation: false,
          plugins: { legend: { display: false }, tooltip: { callbacks: { label: function (c) { return ' ' + c.formattedValue + unit; } } } },
          scales: { x: { grid: { display: false }, ticks: { color: TICK }, border: { color: '#c3c2b7' } }, y: { beginAtZero: true, grid: { color: GRID }, ticks: { color: TICK, callback: function (v) { return v + unit; } }, border: { display: false } } }
        }
      });
    } else if (cfg.type === 'hbar') {
      var labelPlugin = {
        id: 'valueLabels',
        afterDatasetsDraw: function (c) {
          var ctx = c.ctx; ctx.save(); ctx.fillStyle = '#334155'; ctx.font = '600 12px Inter, sans-serif'; ctx.textBaseline = 'middle';
          c.getDatasetMeta(0).data.forEach(function (bar, i) { ctx.fillText(c.data.datasets[0].data[i] + '%', bar.x + 6, bar.y); });
          ctx.restore();
        }
      };
      chart = new Chart(canvas, {
        type: 'bar',
        data: { labels: cfg.labels, datasets: [{ data: cfg.values, backgroundColor: cfg.labels.map(function (_, i) { return PALETTE[i % PALETTE.length]; }), borderRadius: 4, barThickness: 20 }] },
        options: {
          indexAxis: 'y', responsive: true, maintainAspectRatio: false, animation: false, layout: { padding: { right: 40 } },
          plugins: { legend: { display: false }, tooltip: { callbacks: { label: function (c) { return ' ' + (cfg.tooltip || 'Accuracy') + ': ' + c.formattedValue + '%'; } } } },
          scales: { x: { min: 0, max: 100, grid: { color: GRID }, ticks: { color: TICK, callback: function (v) { return v + '%'; } }, border: { color: '#c3c2b7' } }, y: { grid: { display: false }, ticks: { color: '#334155' }, border: { color: '#c3c2b7' } } }
        },
        plugins: [labelPlugin]
      });
    }
  });
})(jQuery);

/* Light / dark theme toggle. The theme is first applied by an inline script in layouts/base.blade.php. */
(function () {
  var root = document.documentElement;
  function apply(theme) { root.setAttribute('data-bs-theme', theme); }
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-theme-toggle]');
    if (!btn) return;
    var next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    apply(next);
    try { localStorage.setItem('theme', next); } catch (err) { /* private mode: still switches for this page */ }
  });
})();

/* Live search: <form data-live-search> shows matching subjects, exams and questions while typing.
   Enter with nothing highlighted still submits the form to the full results page. */
(function ($) {
  'use strict';
  $('form[data-live-search]').each(function () {
    var $form = $(this), $input = $form.find('input[name="q"]');
    var $box = $('<div class="live-search" role="listbox" hidden></div>').appendTo($form);
    var timer = null, request = null, active = -1, lastQuery = null;
    $input.attr({ role: 'combobox', 'aria-autocomplete': 'list', 'aria-expanded': 'false' });

    function close() { $box.attr('hidden', true).empty(); active = -1; $input.attr('aria-expanded', 'false'); }
    function items() { return $box.find('a.ls-item'); }
    function highlight(i) {
      var $items = items();
      if (!$items.length) return;
      active = (i + $items.length) % $items.length;
      $items.removeClass('active').attr('aria-selected', 'false').eq(active).addClass('active').attr('aria-selected', 'true');
    }
    function group(title, icon, rows) {
      if (!rows || !rows.length) return null;
      var $g = $('<div class="ls-group"></div>').append($('<div class="ls-heading"></div>').text(title));
      rows.forEach(function (row) {
        var $a = $('<a class="ls-item" role="option"></a>').attr('href', row.url);
        $a.append($('<i class="bi"></i>').addClass('bi-' + icon));
        var $text = $('<span class="ls-text"></span>').append($('<span class="ls-title"></span>').text(row.title));
        if (row.meta) $text.append($('<span class="ls-meta"></span>').text(row.meta));
        $g.append($a.append($text));
      });
      return $g;
    }
    function render(q, data) {
      $box.empty(); active = -1;
      var groups = [group('Subjects', 'grid', data.categories), group('Exams', 'bank', data.exams), group('Questions', 'book', data.questions)]
        .filter(Boolean);
      if (!groups.length) {
        $box.append($('<div class="ls-empty"></div>').text('No quick matches. Press Enter to search everything.'));
      } else {
        $box.append(groups);
      }
      $box.append($('<a class="ls-item ls-all" role="option"></a>').attr('href', $form.attr('action') + '?q=' + encodeURIComponent(q))
        .append($('<i class="bi bi-search"></i>'), $('<span class="ls-text"></span>').text('See all results for “' + q + '”')));
      $box.removeAttr('hidden'); $input.attr('aria-expanded', 'true');
    }
    function lookup() {
      var q = $.trim($input.val());
      if (q.length < 2) { lastQuery = null; close(); return; }
      if (q === lastQuery) return;
      lastQuery = q;
      if (request) request.abort();
      request = $.getJSON(appUrl('search/suggest'), { q: q })
        .done(function (data) { if ($.trim($input.val()) === q) render(q, data); })
        .always(function () { request = null; });
    }

    $input.on('input', function () { clearTimeout(timer); timer = setTimeout(lookup, 250); });
    $input.on('focus', function () { if ($box.children().length) { $box.removeAttr('hidden'); $input.attr('aria-expanded', 'true'); } });
    $input.on('keydown', function (e) {
      if ($box.is('[hidden]')) return;
      if (e.key === 'ArrowDown') { e.preventDefault(); highlight(active + 1); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); highlight(active - 1); }
      else if (e.key === 'Escape') { close(); }
      else if (e.key === 'Enter' && active >= 0) { e.preventDefault(); window.location.href = items().eq(active).attr('href'); }
    });
    $(document).on('click', function (e) { if (!$.contains($form[0], e.target)) { $box.attr('hidden', true); $input.attr('aria-expanded', 'false'); } });
  });
})(jQuery);
