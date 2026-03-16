/**
 * SCROLL ANIMATION
 * Aplica estado visual al header cuando el usuario hace scroll.
 */

(function () {
	var header = document.querySelector("header.site-header") || document.querySelector("header");
	var logoImage = header ? header.querySelector(".logo img") : null;
	var logoTop = logoImage ? logoImage.getAttribute("data-logo-top") : null;
	var logoScrolled = logoImage ? logoImage.getAttribute("data-logo-scrolled") : null;

	if (!header) {
		return;
	}

	function syncHeaderScrollState() {
		if (window.scrollY > 20) {
			header.classList.add("is-scrolled");
			if (logoImage && logoScrolled) {
				logoImage.src = logoScrolled;
			}
		} else {
			header.classList.remove("is-scrolled");
			if (logoImage && logoTop) {
				logoImage.src = logoTop;
			}
		}
	}

	window.addEventListener("scroll", syncHeaderScrollState, { passive: true });
	syncHeaderScrollState();
})();




