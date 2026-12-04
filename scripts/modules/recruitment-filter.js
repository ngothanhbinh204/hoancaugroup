(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		if (typeof canhcamAjax === 'undefined') {
			return;
		}

		var section = document.querySelector('section.recruitment-job');
		if (!section) {
			return;
		}

		var form = section.querySelector('form[data-recruitment-filter-form]');
		var resultsWrap = section.querySelector('.recruitment-results-wrap');
		var resultsBody = section.querySelector('.recruitment-results-body');
		var loader = section.querySelector('.recruitment-loading');
		if (!form || !resultsWrap || !resultsBody) {
			return;
		}

		var activeController = null;

		function setLoading(isLoading) {
			if (loader) {
				loader.classList.toggle('hidden', !isLoading);
				loader.classList.toggle('flex', isLoading);
			}
			resultsBody.classList.toggle('opacity-50', isLoading);
			resultsBody.classList.toggle('pointer-events-none', isLoading);
		}

		function fetchJobs(paged, shouldScroll) {
			if (activeController && typeof activeController.abort === 'function') {
				activeController.abort();
			}
			activeController = typeof AbortController !== 'undefined' ? new AbortController() : null;

			var industryEl = form.querySelector('select[name="industry"]');
			var locationEl = form.querySelector('select[name="location"]');
			var postedEl = form.querySelector('select[name="posted"]');
			var baseUrl = form.getAttribute('data-base-url') || window.location.pathname;

			var body = new URLSearchParams();
			body.append('action', 'canhcam_filter_recruitment');
			body.append('nonce', canhcamAjax.nonce);
			body.append('industry', industryEl ? industryEl.value : '');
			body.append('location', locationEl ? locationEl.value : '');
			body.append('posted', postedEl ? postedEl.value : 'newest');
			body.append('paged', String(paged || 1));
			body.append('base_url', baseUrl);

			setLoading(true);

			var fetchOpts = {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString(),
			};
			if (activeController) {
				fetchOpts.signal = activeController.signal;
			}

			fetch(canhcamAjax.ajaxUrl, fetchOpts)
				.then(function (res) { return res.json(); })
				.then(function (res) {
					if (!res || !res.success || !res.data || typeof res.data.html !== 'string') {
						return;
					}
					resultsBody.innerHTML = res.data.html;
					if (shouldScroll) {
						section.scrollIntoView({ behavior: 'smooth', block: 'start' });
					}
				})
				.catch(function (err) {
					if (err && err.name === 'AbortError') {
						return;
					}
				})
				.finally(function () {
					setLoading(false);
				});
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			fetchJobs(1, false);
		});

		var selects = form.querySelectorAll('select');
		selects.forEach(function (sel) {
			sel.addEventListener('change', function () {
				fetchJobs(1, false);
			});
		});

		resultsWrap.addEventListener('click', function (e) {
			var link = e.target.closest('.pagination a');
			if (!link) {
				return;
			}
			e.preventDefault();
			var targetPage = parseInt(link.getAttribute('data-page') || '1', 10);
			if (!targetPage || targetPage < 1) {
				targetPage = 1;
			}
			fetchJobs(targetPage, true);
		});
	});
})();
