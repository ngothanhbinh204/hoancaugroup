(function () {
	'use strict';

	function refreshLazyload(scope) {
		if (!window.lozad) {
			return;
		}
		if (typeof window.lozad.observe === 'function') {
			window.lozad.observe();
		} else if (typeof window.lozad === 'function') {
			window.lozad().observe();
		}
		if (scope && typeof window.lozad.triggerLoad === 'function') {
			scope.querySelectorAll('img.lozad, .lozad').forEach(function (el) {
				window.lozad.triggerLoad(el);
			});
		}
	}

	function bindHomeTabItems(pane) {
		var items = pane.querySelectorAll('.col-left .wrap [tab-item="parent"]');
		var contents = pane.querySelectorAll('.col-right [tab-content="parent"]');
		if (!items.length) {
			return;
		}
		items.forEach(function (item) {
			item.addEventListener('mouseenter', function () {
				if (item.classList.contains('active')) {
					return;
				}
				var val = item.getAttribute('tab-item-value');
				items.forEach(function (el) {
					el.classList.remove('active');
				});
				item.classList.add('active');
				contents.forEach(function (content) {
					if (content.getAttribute('tab-content-value') === val) {
						content.classList.add('active');
					} else {
						content.classList.remove('active');
					}
				});
				refreshLazyload(pane);
			});
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		if (typeof canhcamAjax === 'undefined') {
			return;
		}

		// Home Section 5 AJAX filter
		var homeSection = document.querySelector('section.home-5');
		if (homeSection) {
			var homeSelect = homeSection.querySelector('select[name="service"], #service');
			if (homeSelect) {
				homeSelect.addEventListener('change', function () {
					var statusId = homeSelect.value || '0';
					var activeTabLink = homeSection.querySelector('.tabslet-tab li.active a');
					var activePane = homeSection.querySelector('.tabslet-content.active');
					if (!activePane) {
						return;
					}
					var selectProject = homeSection.querySelector('.select-project');
					var wrapperMain = activePane.querySelector('.wrapper-main');
					var catId = activeTabLink ? (activeTabLink.getAttribute('data-cat-id') || '0') : '0';
					var body = new URLSearchParams();
					body.append('action', 'canhcam_filter_projects');
					body.append('nonce', canhcamAjax.nonce);
					body.append('context', 'home');
					body.append('cat_id', catId);
					body.append('status_id', statusId);

					if (selectProject) {
						selectProject.classList.add('loading');
					}
					if (wrapperMain) {
						wrapperMain.classList.add('loading');
					}

					fetch(canhcamAjax.ajaxUrl, {
						method: 'POST',
						headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
						body: body.toString(),
					})
						.then(function (res) { return res.json(); })
						.then(function (res) {
							if (!res || !res.success || !res.data) {
								return;
							}
							var listWrap = activePane.querySelector('.col-left .wrap, .list-project');
							var imgWrap = activePane.querySelector('.col-right .image-ratio, .col-right .box-img-wrap, .col-right');
							var mobileWrap = activePane.querySelector('.wrap-mobile .swiper-wrapper');

							if (listWrap && typeof res.data.desktop_list === 'string') {
								listWrap.innerHTML = res.data.desktop_list;
							}
							if (imgWrap && typeof res.data.desktop_imgs === 'string') {
								imgWrap.innerHTML = res.data.desktop_imgs;
							}
							if (mobileWrap && typeof res.data.mobile_slides === 'string') {
								mobileWrap.innerHTML = res.data.mobile_slides;
								var mobileSwiperEl = activePane.querySelector('.wrap-mobile .swiper');
								if (mobileSwiperEl && mobileSwiperEl.swiper) {
									mobileSwiperEl.swiper.update();
								}
							}

							bindHomeTabItems(activePane);
							refreshLazyload(activePane);
						})
						.catch(function () {})
						.finally(function () {
							if (selectProject) {
								selectProject.classList.remove('loading');
							}
							if (wrapperMain) {
								wrapperMain.classList.remove('loading');
							}
						});
				});
			}
		}

		// ProjectList Section project-2 AJAX filter
		var projectSection = document.querySelector('section.project-2');
		if (projectSection) {
			var projectSelect = projectSection.querySelector('select[name="service"], #service');
			if (projectSelect) {
				projectSelect.addEventListener('change', function () {
					var statusId = projectSelect.value || '0';
					var activeTabLink = projectSection.querySelector('.tabslet-tab li.active a');
					var activePane = projectSection.querySelector('.tabslet-content.active');
					if (!activePane) {
						return;
					}
					var selectProject = projectSection.querySelector('.select-project');
					var catId = activeTabLink ? (activeTabLink.getAttribute('data-cat-id') || '0') : '0';
					var body = new URLSearchParams();
					body.append('action', 'canhcam_filter_projects');
					body.append('nonce', canhcamAjax.nonce);
					body.append('context', 'project-list');
					body.append('cat_id', catId);
					body.append('status_id', statusId);

					if (selectProject) {
						selectProject.classList.add('loading');
					}
					activePane.classList.add('loading');

					fetch(canhcamAjax.ajaxUrl, {
						method: 'POST',
						headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
						body: body.toString(),
					})
						.then(function (res) { return res.json(); })
						.then(function (res) {
							if (!res || !res.success || !res.data) {
								return;
							}
							var swiperWrap = activePane.querySelector('.swiper-wrapper');
							if (swiperWrap && typeof res.data.html === 'string') {
								swiperWrap.innerHTML = res.data.html;
								var swiperEl = activePane.querySelector('.swiper');
								if (swiperEl && swiperEl.swiper) {
									swiperEl.swiper.update();
								}
							}
							refreshLazyload(activePane);
						})
						.catch(function () {})
						.finally(function () {
							if (selectProject) {
								selectProject.classList.remove('loading');
							}
							activePane.classList.remove('loading');
						});
				});
			}
		}
	});
})();
