/* =============================================
   Module Selection - jQuery Scripts
   ============================================= */

$(function () {

  /* ---- Module card click feedback ---- */
  $(document).on('click', '.module-card', function (e) {
    var $card = $(this);
    var moduleName = $card.find('h6').text();

    /* Brief scale feedback */
    $card.css('transform', 'scale(0.97)');
    setTimeout(function () {
      $card.css('transform', '');
    }, 150);
  });

  /* ---- Animate module cards on scroll ---- */
  var $moduleCards = $('.module-card');

  if ($moduleCards.length) {
    var cardObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var $card = $(entry.target);
          $card.css({
            opacity: 1,
            transform: 'translateY(0)'
          });
          cardObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });

    $moduleCards.each(function (index) {
      $(this)
        .css({
          opacity: 0,
          transform: 'translateY(20px)',
          transition: 'opacity 0.5s ease ' + (index * 0.05) + 's, transform 0.5s ease ' + (index * 0.05) + 's'
        })
        .each(function () {
          cardObserver.observe(this);
        });
    });
  }

  /* ---- Quick stat counter animation ---- */
  $('.quick-stat .qs-info h5').each(function () {
    var $el = $(this);
    var target = parseInt($el.data('target'), 10);

    if (isNaN(target)) return;

    var observer = new IntersectionObserver(function (entries) {
      if (entries[0].isIntersecting) {
        var current = 0;
        var duration = 1200;
        var increment = target / (duration / 16);

        function tick () {
          current += increment;
          if (current < target) {
            $el.text(Math.ceil(current).toLocaleString());
            requestAnimationFrame(tick);
          } else {
            $el.text(target.toLocaleString());
          }
        }

        tick();
        observer.disconnect();
      }
    }, { threshold: 0.4 });

    observer.observe($el[0]);
  });

  /* ---- Search filter for modules (if search input exists) ---- */
  $(document).on('input', '.module-search', function () {
    var query = $(this).val().toLowerCase();
    $('.module-card').each(function () {
      var text = $(this).text().toLowerCase();
      $(this).toggle(text.includes(query));
    });
  });

});