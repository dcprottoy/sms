/* =============================================
   EduPrime Admin Dashboard - jQuery Scripts
   ============================================= */

$(function () {

  /* ---- Sidebar toggle ---- */
  var $sidebar   = $('.sidebar');
  var $mainArea  = $('.main-area');
  var $overlay   = $('.sidebar-overlay');
  var isMobile   = () => $(window).width() < 993;

  $('#sidebarToggle').on('click', function () {
    if (isMobile()) {
      $sidebar.toggleClass('mobile-open');
      $overlay.toggle();
    } else {
      $sidebar.toggleClass('collapsed');
      $mainArea.toggleClass('expanded');
    }
  });

  $overlay.on('click', function () {
    $sidebar.removeClass('mobile-open');
    $overlay.hide();
  });

  /* ---- Sidebar accordion submenus ---- */
  // Toggle open/close on parent click
  $(document).on('click', '.nav-item-parent', function () {
    var $submenu = $(this).next('.nav-submenu');
    var isOpen   = $(this).hasClass('open');

    // Close all others
    $('.nav-item-parent.open').not(this).removeClass('open')
      .next('.nav-submenu').slideUp(200).removeClass('open');

    if (isOpen) {
      $(this).removeClass('open');
      $submenu.slideUp(200).removeClass('open');
    } else {
      $(this).addClass('open');
      $submenu.slideDown(200).addClass('open');
    }
  });

  // Auto-open parent if a child is active
  var currentPage = window.location.pathname.split('/').pop() || 'index.html';

  $('.nav-sub-item').each(function () {
    if ($(this).data('page') === currentPage) {
      $(this).addClass('active');
      var $parent = $(this).closest('.nav-submenu');
      $parent.addClass('open').css('display','block');
      $parent.prev('.nav-item-parent').addClass('open');
    }
  });

  /* ---- Active nav link (top-level) ---- */
  $('.nav-item-dash').each(function () {
    if ($(this).data('page') === currentPage) {
      $(this).addClass('active');
    }
  });

  /* ---- Animated stat counters ---- */
  $('.stat-count').each(function () {
    var $el     = $(this);
    var target  = parseInt($el.data('target'), 10);
    var duration = 1800;
    var increment = target / (duration / 16);
    var current = 0;

    function tick () {
      current += increment;
      if (current < target) {
        $el.text(Math.ceil(current).toLocaleString());
        requestAnimationFrame(tick);
      } else {
        $el.text(target.toLocaleString());
      }
    }

    var observer = new IntersectionObserver(function (entries) {
      if (entries[0].isIntersecting) {
        tick();
        observer.disconnect();
      }
    }, { threshold: 0.4 });

    observer.observe($el[0]);
  });

  /* ---- Bar chart animation ---- */
  function animateBars () {
    $('.bar-fill').each(function () {
      var h = $(this).data('h');
      $(this).css('height', h + 'px');
    });
  }

  var chartObserver = new IntersectionObserver(function (entries) {
    if (entries[0].isIntersecting) { animateBars(); chartObserver.disconnect(); }
  }, { threshold: 0.3 });

  if ($('.chart-wrap').length) chartObserver.observe($('.chart-wrap')[0]);

  /* ---- Donut chart draw ---- */
  function drawDonut (svgId, segments) {
    var $svg = $('#' + svgId);
    if (!$svg.length) return;

    var r  = 60;
    var cx = 80; var cy = 80;
    var circumference = 2 * Math.PI * r;
    var offset = 0;
    var total  = segments.reduce(function (a, b) { return a + b.val; }, 0);

    segments.forEach(function (seg) {
      var pct  = seg.val / total;
      var dash = pct * circumference;
      var gap  = circumference - dash;

      var circle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
      circle.setAttribute('cx', cx);
      circle.setAttribute('cy', cy);
      circle.setAttribute('r', r);
      circle.setAttribute('fill', 'none');
      circle.setAttribute('stroke', seg.color);
      circle.setAttribute('stroke-width', '18');
      circle.setAttribute('stroke-dasharray', dash + ' ' + gap);
      circle.setAttribute('stroke-dashoffset', -offset);
      circle.style.transition = 'stroke-dasharray 1s ease';
      $svg[0].appendChild(circle);

      offset += dash;
    });
  }

  drawDonut('donutSvg', [
    { val: 45, color: '#0d6efd' },
    { val: 25, color: '#198754' },
    { val: 18, color: '#ffc107' },
    { val: 12, color: '#dc3545' }
  ]);

  /* ---- Table search ---- */
  $(document).on('input', '.table-search', function () {
    var query = $(this).val().toLowerCase();
    var $tbody = $($(this).data('target'));
    $tbody.find('tr').each(function () {
      $(this).toggle($(this).text().toLowerCase().includes(query));
    });
  });

  /* ---- Confirm delete ---- */
  $(document).on('click', '.btn-delete', function (e) {
    e.preventDefault();
    var name = $(this).data('name') || 'এই আইটেম';
    if (confirm('"' + name + '" মুছে ফেলবেন?')) {
      $(this).closest('tr').fadeOut(300, function () { $(this).remove(); });
    }
  });

  /* ---- Toast notification helper ---- */
  window.showToast = function (msg, type) {
    type = type || 'success';
    var icons = { success: 'check-circle-fill', danger: 'x-circle-fill', warning: 'exclamation-triangle-fill', info: 'info-circle-fill' };
    var $toast = $('<div class="dash-toast tag-' + type + ' d-flex align-items-center gap-2 shadow-lg">' +
      '<i class="bi bi-' + icons[type] + '"></i><span>' + msg + '</span></div>');
    $('body').append($toast);
    $toast.css({ position: 'fixed', bottom: '1.5rem', right: '1.5rem', padding: '0.75rem 1.25rem',
                 borderRadius: '0.6rem', zIndex: 9999, fontSize: '0.875rem', minWidth: '260px',
                 animation: 'none', opacity: 1 });
    setTimeout(function () { $toast.fadeOut(400, function () { $(this).remove(); }); }, 3000);
  };

  /* ---- Form submit feedback ---- */
  $(document).on('submit', '.dash-form', function (e) {
    e.preventDefault();
    var $btn = $(this).find('[type=submit]');
    var orig = $btn.html();
    $btn.html('<span class="spinner-border spinner-border-sm me-2"></span>সংরক্ষণ হচ্ছে...').prop('disabled', true);
    setTimeout(function () {
      $btn.html(orig).prop('disabled', false);
      window.showToast('সফলভাবে সংরক্ষিত হয়েছে!', 'success');
    }, 1200);
  });

});
