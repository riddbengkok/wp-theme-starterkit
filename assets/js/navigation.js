/**
 * Mobile menu toggle functionality
 */
(function() {
	const menuToggle = document.querySelector('.menu-toggle');
	const primaryMenu = document.querySelector('#primary-menu');
	const siteNavigation = document.querySelector('#site-navigation');

	if (menuToggle && primaryMenu) {
		menuToggle.addEventListener('click', function(e) {
			e.preventDefault();
			e.stopPropagation();
			
			const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
			const newState = !isExpanded;
			
			menuToggle.setAttribute('aria-expanded', newState);
			
			// Toggle mobile menu classes
			if (newState) {
				// Show mobile menu
				primaryMenu.classList.remove('hidden');
				primaryMenu.classList.add('flex', 'flex-col', 'absolute', 'top-full', 'left-0', 'right-0', 'bg-white', 'shadow-lg', 'py-4', 'z-50', 'mt-2', 'w-full');
				
				// Update menu items for mobile
				const menuItems = primaryMenu.querySelectorAll('li');
				menuItems.forEach(function(item) {
					item.classList.add('w-full');
					const link = item.querySelector('a');
					if (link) {
						link.classList.add('block', 'w-full', 'px-4', 'py-3');
					}
				});
			} else {
				// Hide mobile menu
				primaryMenu.classList.add('hidden');
				primaryMenu.classList.remove('flex', 'flex-col', 'absolute', 'top-full', 'left-0', 'right-0', 'bg-white', 'shadow-lg', 'py-4', 'z-50', 'mt-2', 'w-full');
			}
		});

		// Close menu when clicking outside
		document.addEventListener('click', function(event) {
			if (siteNavigation && !siteNavigation.contains(event.target)) {
				if (menuToggle.getAttribute('aria-expanded') === 'true') {
					menuToggle.setAttribute('aria-expanded', 'false');
					primaryMenu.classList.add('hidden');
					primaryMenu.classList.remove('flex', 'flex-col', 'absolute', 'top-full', 'left-0', 'right-0', 'bg-white', 'shadow-lg', 'py-4', 'z-50', 'mt-2', 'w-full');
				}
			}
		});

		// Close menu on window resize if it becomes desktop view
		window.addEventListener('resize', function() {
			if (window.innerWidth >= 768) {
				if (menuToggle.getAttribute('aria-expanded') === 'true') {
					menuToggle.setAttribute('aria-expanded', 'false');
					primaryMenu.classList.add('hidden');
					primaryMenu.classList.remove('flex', 'flex-col', 'absolute', 'top-full', 'left-0', 'right-0', 'bg-white', 'shadow-lg', 'py-4', 'z-50', 'mt-2', 'w-full');
				}
			}
		});
	}
})();

