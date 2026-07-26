/* =============================================
   EduPrime Institute - jQuery Scripts
   ============================================= */

$(function () {

  // ---- Navbar scroll effect ----
  function handleNavScroll() {
    if ($(window).scrollTop() > 50) {
      $('#mainNav').addClass('scrolled');
    } else {
      $('#mainNav').removeClass('scrolled');
    }
  }

  $(window).on('scroll.nav', handleNavScroll);
  handleNavScroll(); // run on load


  // ---- Animated counter (IntersectionObserver + jQuery) ----
  const speed = 2000; // duration in ms

  function animateCounter($el) {
    const target = parseInt($el.data('target'), 10);
    const increment = target / (speed / 16);
    let current = 0;

    function update() {
      current += increment;
      if (current < target) {
        $el.text(Math.ceil(current).toLocaleString());
        requestAnimationFrame(update);
      } else {
        $el.text(target.toLocaleString());
      }
    }
    update();
  }

  if ($('.counter').length) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          animateCounter($(entry.target));
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    $('.counter').each(function () {
      observer.observe(this);
    });
  }


  // ---- Active nav link on scroll ----
  function highlightNav() {
    const scrollY = $(window).scrollTop();

    $('section[id]').each(function () {
      const sectionTop    = $(this).offset().top - 100;
      const sectionHeight = $(this).outerHeight();
      const sectionId     = $(this).attr('id');

      if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
        $('.navbar-nav .nav-link').removeClass('active');
        $('.navbar-nav .nav-link').filter(function () {
          const href = $(this).attr('href') || '';
          return href === '#' + sectionId || href.includes(sectionId);
        }).addClass('active');
      }
    });
  }

  $(window).on('scroll.navHighlight', highlightNav);


  // ---- Smooth scroll for anchor links ----
  $(document).on('click', 'a[href^="#"]', function (e) {
    const target = $(this).attr('href');
    if ($(target).length) {
      e.preventDefault();
      $('html, body').animate({ scrollTop: $(target).offset().top }, 600);
      // Close mobile navbar if open
      if ($('.navbar-collapse').hasClass('show')) {
        $('.navbar-collapse').collapse('hide');
      }
    }
  });


  // ---- School class list: level filter ----
  $('#schoolLevelFilter button').on('click', function () {
    $('#schoolLevelFilter button').removeClass('active');
    $(this).addClass('active');

    const level = $(this).data('level');
    $('.school-level-group').each(function () {
      if (level === 'all' || $(this).data('level') === level) {
        $(this).slideDown(300);
      } else {
        $(this).slideUp(300);
      }
    });
  });

  // ---- Class list: department filter ----
  $('#classFilter button').on('click', function () {
    $('#classFilter button').removeClass('active btn-primary').addClass('btn-outline-primary');
    $(this).removeClass('btn-outline-primary').addClass('active btn-primary');

    const dept = $(this).data('dept');
    let visible = 0;

    $('.class-row').each(function () {
      if (dept === 'all' || $(this).data('dept') === dept) {
        $(this).show();
        visible++;
      } else {
        $(this).hide();
      }
    });
    $('#visibleCount').text(visible);
  });

  // ---- Class list: live search ----
  $('#classSearch').on('input', function () {
    const query = $(this).val().toLowerCase().trim();
    let visible = 0;

    $('.class-row').each(function () {
      const text = $(this).text().toLowerCase();
      if (text.includes(query)) {
        $(this).show();
        visible++;
      } else {
        $(this).hide();
      }
    });
    $('#visibleCount').text(visible);
  });


  $('#contactForm').on('submit', function (e) {
    e.preventDefault();
    const form = this;

    if (!form.checkValidity()) {
      $(form).addClass('was-validated');
      return;
    }

    const $btn         = $(form).find('button[type="submit"]');
    const originalHTML = $btn.html();

    $btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Sending...')
        .prop('disabled', true);

    // Simulate async send
    setTimeout(function () {
      $btn.html('<i class="bi bi-check-circle-fill me-2"></i>Message Sent!')
          .removeClass('btn-primary')
          .addClass('btn-success');

      $(form).trigger('reset').removeClass('was-validated');

      setTimeout(function () {
        $btn.html(originalHTML)
            .removeClass('btn-success')
            .addClass('btn-primary')
            .prop('disabled', false);
      }, 3000);
    }, 1500);
  });

});
