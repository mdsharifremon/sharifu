/* Mobile menu: tapping the dim area or a link closes it (links to homepage sections stay on the same page). */
document.addEventListener("click", function (e) {
	var open = e.target.closest && e.target.closest(".wp-block-navigation__responsive-container.is-menu-open");
	if (!open) return;
	var t = e.target;
	var isDim = t === open || t.classList.contains("wp-block-navigation__responsive-close") || t.classList.contains("wp-block-navigation__responsive-dialog");
	if (isDim || t.closest("a[href]")) {
		var close = open.querySelector(".wp-block-navigation__responsive-container-close");
		if (close) close.click();
	}
});
