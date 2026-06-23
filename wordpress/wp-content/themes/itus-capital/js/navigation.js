(function () {
  'use strict';

  var toggleButton = document.querySelector('.menu-toggle');
  var navMenu = document.getElementById('primary-menu');

  if (!toggleButton || !navMenu) {
    return;
  }

  toggleButton.addEventListener('click', function () {
    var expanded = this.getAttribute('aria-expanded') === 'true' ? false : true;
    this.setAttribute('aria-expanded', expanded);
    navMenu.classList.toggle('toggled-on');
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && navMenu.classList.contains('toggled-on')) {
      navMenu.classList.remove('toggled-on');
      toggleButton.setAttribute('aria-expanded', 'false');
      toggleButton.focus();
    }
  });

  var dropdowns = navMenu.querySelectorAll('.dropdown > a');
  for (var i = 0; i < dropdowns.length; i++) {
    dropdowns[i].addEventListener('click', function (e) {
      if (window.innerWidth <= 992) {
        e.preventDefault();
        var menu = this.parentNode.querySelector('.dropdown-menu');
        if (menu) {
          menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        }
      }
    });
  }

  function handleResize() {
    if (window.innerWidth > 992) {
      navMenu.classList.remove('toggled-on');
      if (toggleButton) {
        toggleButton.setAttribute('aria-expanded', 'false');
      }
      var dropdownMenus = navMenu.querySelectorAll('.dropdown-menu');
      for (var i = 0; i < dropdownMenus.length; i++) {
        dropdownMenus[i].style.display = '';
      }
    }
  }

  var resizeTimer;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(handleResize, 250);
  });

  handleResize();
})();
