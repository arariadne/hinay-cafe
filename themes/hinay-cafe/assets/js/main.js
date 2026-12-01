(function () {
  'use strict';

  var all = function (selector) { return Array.prototype.slice.call(document.querySelectorAll(selector)); };
  var press = function (buttons, active) {
    buttons.forEach(function (b) { b.setAttribute('aria-pressed', String(b === active)); });
  };

  // Mobile menu.
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.getElementById('site-nav');
  if (toggle && nav) {
    var setOpen = function (open) {
      nav.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', String(open));
    };
    toggle.addEventListener('click', function () { setOpen(!nav.classList.contains('is-open')); });
    nav.addEventListener('click', function (e) { if (e.target.closest('a')) setOpen(false); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) { setOpen(false); toggle.focus(); }
    });
  }

  // Current time in Cebu, as minutes since midnight, whatever the visitor's own time zone.
  function cebuMinutes() {
    var parts = new Intl.DateTimeFormat('en-GB', { timeZone: 'Asia/Manila', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' })
      .format(new Date()).split(':');
    return Number(parts[0]) * 60 + Number(parts[1]);
  }
  function toMinutes(text) {
    var match = /^(\d{1,2}):(\d{2})$/.exec(text || '');
    return match ? Number(match[1]) * 60 + Number(match[2]) : null;
  }

  // Open or closed sign.
  var status = document.querySelector('.status');
  if (status) {
    var open = toMinutes(status.dataset.open);
    var close = toMinutes(status.dataset.close);
    if (open !== null && close !== null && open < close) {
      var update = function () {
        var now = cebuMinutes();
        var isOpen = now >= open && now < close;
        var text = isOpen ? 'Open now in Cebu' : 'Closed now in Cebu';
        status.classList.toggle('is-open', isOpen);
        if (status.textContent !== text) status.textContent = text;
        status.hidden = false;
      };
      update();
      setInterval(update, 60000);
    }
  }

  // Time-of-day window.
  var scene = document.querySelector('.window');
  var momentButtons = all('[data-show]');
  if (scene && momentButtons.length) {
    var show = function (name) {
      scene.setAttribute('data-moment', name);
      press(momentButtons, document.querySelector('[data-show="' + name + '"]'));
      all('[data-text]').forEach(function (p) { p.hidden = p.dataset.text !== name; });
    };
    momentButtons.forEach(function (b) { b.addEventListener('click', function () { show(b.dataset.show); }); });
    var hour = cebuMinutes() / 60;
    show(hour >= 4 && hour < 12 ? 'morning' : hour >= 12 && hour < 17 ? 'afternoon' : 'evening');
  }

  // Menu category filter.
  var filters = all('[data-filter]');
  var groups = all('.menu-group');
  var board = document.querySelector('.menu-groups');
  filters.forEach(function (button) {
    button.addEventListener('click', function () {
      if (button.getAttribute('aria-pressed') === 'true') return;
      var filter = button.dataset.filter;
      var shown = 0;
      press(filters, button);
      board.classList.toggle('is-filtered', filter !== 'all');
      groups.forEach(function (group) {
        group.hidden = filter !== 'all' && group.dataset.group !== filter;
      });
      var dishes = all('.menu-group:not([hidden]) .dish');
      all('.dish').forEach(function (dish) { dish.classList.remove('is-entering'); });
      void board.offsetWidth; // Lets the entrance animation start again.
      dishes.forEach(function (dish) {
        dish.style.setProperty('--i', shown++);
        dish.classList.add('is-entering');
      });
    });
  });

  // Underline the navigation link for the section being read.
  var sectionLinks = all('.nav ul a[href*="#"]').filter(function (a) { return a.pathname === window.location.pathname && a.hash; });
  if (sectionLinks.length && 'IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        sectionLinks.forEach(function (a) {
          if (a.hash !== '#' + entry.target.id) return;
          if (entry.isIntersecting) a.setAttribute('aria-current', 'location');
          else a.removeAttribute('aria-current');
        });
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    sectionLinks.forEach(function (a) {
      var section = document.getElementById(a.hash.slice(1));
      if (section) observer.observe(section);
    });
  }
})();
