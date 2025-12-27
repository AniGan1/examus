$(document).ready(function () {
	let navbar = $(".navbar-nav");

	const trackedSections = ["partners", "coworking", "aboutus", "contacts"];

	function checkSections() {
		const windowHeight = $(window).height();
		const scrollPosition = $(window).scrollTop() + windowHeight / 2;

		let activeSectionId = null;

		trackedSections.forEach((sectionId) => {
			const section = $("#" + sectionId);

			if (section.length) {
				const sectionTop = section.offset().top;
				const sectionBottom = sectionTop + section.outerHeight();

				if (scrollPosition >= sectionTop && scrollPosition <= sectionBottom) {
					activeSectionId = sectionId;
				}
			}
		});

		trackedSections.forEach((sectionId) => {
			const link = $("#link_" + sectionId);
			if (sectionId === activeSectionId) {
				link.css({
					"background-color": "#666666",
					color: "#FFFFFF",
				});
			} else {
				link.css({
					"background-color": "",
					color: "",
				});
			}
		});
	}

	$(window).on("scroll", checkSections);
	checkSections();
});
