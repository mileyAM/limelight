/* LimeLight front-end interactions. */
(function () {
	'use strict';

	var toggle = document.querySelector('.ll-nav-toggle');
	var nav = document.getElementById('ll-primary-nav');

	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var isOpen = nav.classList.toggle('ll-nav-open');
			toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		});
	}
})();
