/*
 * StudyCirclePak quiz engine (jQuery) — used by the practice session (instant feedback) and the timed test page.
 * Config comes from window.QUIZ = { mode: 'practice'|'test', questions, title, testId, timeLimitSeconds, submitUrl, sittingToken, bookmarks }.
 * The server scores only the questions it issued for sittingToken, once, using its own clock.
 */
(function ($) {
  'use strict';
  var cfg = window.QUIZ;
  if (!cfg) return;

  var KEYS = ['A', 'B', 'C', 'D'];
  var isPractice = cfg.mode === 'practice';
  var questions = cfg.questions;
  var state = { index: 0, answers: {}, revealed: {}, marked: {}, submitting: false, startedAt: Date.now() };
  var bookmarks = {};
  (cfg.bookmarks || []).forEach(function (id) { bookmarks[id] = true; });

  function esc(text) { return $('<div>').text(text == null ? '' : String(text)).html(); }
  function diffTone(d) { return d === 'Easy' ? 'success' : d === 'Medium' ? 'warning' : d === 'Hard' ? 'danger' : 'accent'; }
  function answeredCount() { return Object.keys(state.answers).filter(function (k) { return state.answers[k]; }).length; }

  function renderQuestion() {
    var q = questions[state.index];
    var selected = state.answers[q.id] || null;
    var revealed = isPractice && !!state.revealed[q.id];
    var last = state.index === questions.length - 1;

    $('#qCounter').text(isPractice
      ? 'Question ' + String(state.index + 1).padStart(2, '0') + ' / ' + questions.length
      : 'Question ' + (state.index + 1) + ' of ' + questions.length);
    $('#qProgress').css('width', ((state.index + 1) / questions.length * 100) + '%');
    $('#qBadges').html(isPractice
      ? '<span class="sc-badge brand">' + esc(q.subject) + '</span> <span class="sc-badge ' + diffTone(q.difficulty) + '">' + esc(q.difficulty) + '</span>'
      : '');
    $('#qText').text(q.text);
    $('[data-report]').attr('data-report', q.id); // Report button follows the current question

    var html = '';
    KEYS.forEach(function (key) {
      var cls = 'option-btn', mark = key;
      if (revealed) {
        if (key === q.correctAnswer) { cls += ' correct'; mark = '<i class="bi bi-check-lg"></i>'; }
        else if (key === selected) { cls += ' wrong'; mark = '<i class="bi bi-x-lg"></i>'; }
      } else if (key === selected) { cls += ' selected'; }
      html += '<button type="button" class="' + cls + '" data-key="' + key + '"' + (revealed ? ' disabled' : '') + '>' +
        '<span class="key">' + mark + '</span><span class="flex-grow-1">' + esc(q.options[key]) + '</span></button>';
    });
    $('#qOptions').html(html);

    if (revealed) {
      var verdict = !selected
        ? '<span class="text-slate-500 fw-semibold">Not answered — correct answer is <strong class="text-slate-800">' + q.correctAnswer + '</strong></span>'
        : selected === q.correctAnswer
          ? '<span class="text-success fw-semibold"><i class="bi bi-check-circle"></i> Correct answer!</span>'
          : '<span class="text-danger fw-semibold"><i class="bi bi-x-circle"></i> Incorrect — correct answer is ' + q.correctAnswer + '</span>';
      $('#qExplanation').removeClass('d-none').html(
        '<div>' + verdict + '</div><div class="d-flex gap-2 mt-3"><i class="bi bi-lightbulb text-amber"></i><p class="mb-0 text-slate-600 lh-relaxed">' + esc(q.explanation) + '</p></div>');
    } else {
      $('#qExplanation').addClass('d-none').empty();
    }

    // Bookmark / mark buttons
    var bm = !!bookmarks[q.id];
    $('#btnBookmark').toggleClass('on', bm).find('i').attr('class', bm ? 'bi bi-bookmark-fill' : 'bi bi-bookmark');
    var marked = !!state.marked[q.id];
    $('#btnMark').toggleClass('marked', marked);
    $('#btnMark .label').text(isPractice ? (marked ? 'Marked' : 'Mark for review') : (marked ? 'Unmark' : 'Mark for Review'));

    $('#btnPrev').prop('disabled', state.index === 0);
    $('#btnNext').toggleClass('d-none', last);
    $('#btnFinish').toggleClass('d-none', !last);
    $('#answeredBadge').text(answeredCount() + '/' + questions.length + ' answered');
    renderNavigator();
  }

  function renderNavigator() {
    var html = '';
    questions.forEach(function (q, i) {
      var cls = state.marked[q.id] ? 'marked' : state.answers[q.id] ? 'answered' : '';
      if (i === state.index) cls += ' current';
      html += '<button type="button" class="' + cls + '" data-jump="' + i + '">' + (i + 1) + '</button>';
    });
    $('.qnav').html(html);
  }

  function go(index) {
    state.index = Math.max(0, Math.min(questions.length - 1, index));
    renderQuestion();
    $('html, body').animate({ scrollTop: 0 }, 150);
  }

  $(document).on('click', '#qOptions .option-btn', function () {
    var q = questions[state.index];
    if (isPractice && state.revealed[q.id]) return;
    state.answers[q.id] = $(this).data('key');
    if (isPractice) state.revealed[q.id] = true;
    renderQuestion();
  });
  $(document).on('click', '[data-jump]', function () { go(Number($(this).data('jump'))); });
  $('#btnPrev').on('click', function () { go(state.index - 1); });
  $('#btnNext').on('click', function () { go(state.index + 1); });
  $('#btnMark').on('click', function () {
    var id = questions[state.index].id;
    state.marked[id] = !state.marked[id];
    renderQuestion();
  });
  $('#btnBookmark').on('click', function () {
    var id = questions[state.index].id;
    toggleBookmark(id, function (on) { bookmarks[id] = on; renderQuestion(); });
  });

  // ---------- Submit ----------
  function submit() {
    if (state.submitting) return;
    state.submitting = true;
    $('.btn-submit-quiz').prop('disabled', true).prepend('<span class="spinner-border spinner-border-sm" aria-hidden="true"></span>');
    var answers = {};
    questions.forEach(function (q) { answers[q.id] = state.answers[q.id] || null; });
    $.ajax({
      url: cfg.submitUrl,
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify({ sittingToken: cfg.sittingToken, answers: answers })
    }).done(function (res) {
      window.removeEventListener('beforeunload', warnOnLeave);
      window.location.href = res.url;
    }).fail(function (xhr) {
      state.submitting = false;
      $('.btn-submit-quiz').prop('disabled', false).find('.spinner-border').remove();
      showToast(xhr.status === 429 ? 'Too many submissions — please wait a few minutes and try again.'
        : xhr.status === 410 ? (xhr.responseJSON && xhr.responseJSON.message) || 'This session has expired. Please start a new one.'
        : 'Could not submit your answers. Please try again.', 'error');
    });
  }

  if (isPractice) {
    $('#btnFinish').on('click', submit);
  } else {
    $('.btn-open-submit').on('click', function () {
      $('#submitMessage').text('You have answered ' + answeredCount() + ' of ' + questions.length + ' questions. Once submitted, you cannot change your answers.');
      bootstrap.Modal.getOrCreateInstance(document.getElementById('submitModal')).show();
    });
    $('#confirmSubmit').on('click', function () {
      bootstrap.Modal.getInstance(document.getElementById('submitModal')).hide();
      submit();
    });
  }

  function warnOnLeave(e) {
    if (!state.submitting && answeredCount() > 0) { e.preventDefault(); e.returnValue = ''; }
  }
  window.addEventListener('beforeunload', warnOnLeave);

  // ---------- Exit ----------
  // Always confirm in our own dialog, then skip the browser's "Leave site?".
  $('#btnExit').on('click', function (e) {
    if (state.submitting) return;
    e.preventDefault();
    var href = this.href, done = answeredCount();
    var $modal = $('#confirmModal');
    $modal.find('.modal-title').text(isPractice ? 'Exit practice?' : 'Exit test?');
    $modal.find('.confirm-message').text(done === 0
      ? 'You have not answered any questions yet. Are you sure you want to leave?'
      : 'You have answered ' + done + ' of ' + questions.length + ' questions. '
        + (isPractice ? 'Your progress in this session will not be saved.' : 'This attempt will not be submitted or scored.'));
    $modal.find('.confirm-go').text('Exit').off('click.exit').on('click.exit', function () {
      window.removeEventListener('beforeunload', warnOnLeave);
      window.location.href = href;
    });
    $modal.one('hidden.bs.modal', function () { $modal.find('.confirm-go').off('click.exit'); });
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });

  // ---------- Timer ----------
  if (cfg.timeLimitSeconds > 0) {
    var remaining = cfg.timeLimitSeconds;
    var $timer = $('#timer').removeClass('d-none');
    var tick = function () {
      var m = Math.floor(Math.max(0, remaining) / 60), s = Math.max(0, remaining) % 60;
      $timer.find('.t').text(String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0'));
      $timer.toggleClass('low', remaining <= 60);
      if (remaining <= 0) {
        clearInterval(interval);
        showToast("Time's up — submitting your answers.", 'info');
        submit();
      }
      remaining--;
    };
    var interval = setInterval(tick, 1000);
    tick();
  }

  if (questions.length) renderQuestion();
})(jQuery);
