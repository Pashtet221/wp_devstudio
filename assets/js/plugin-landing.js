(function () {
	'use strict';

	const gallery = document.querySelector('[data-plugin-gallery]');
	if (gallery) {
		const slides = gallery.querySelectorAll('[data-plugin-slide]');
		const thumbs = gallery.querySelectorAll('[data-plugin-thumb]');
		for (const button of thumbs) {
			button.addEventListener('click', () => {
				for (const slide of slides) {
					slide.classList.toggle('is-active', slide.dataset.pluginSlide === button.dataset.pluginThumb);
				}
				for (const thumb of thumbs) {
					thumb.classList.toggle('is-active', thumb === button);
					thumb.setAttribute('aria-pressed', String(thumb === button));
				}
			});
		}
	}

	const planPicker = document.querySelector('[data-map-plans]');
	if (planPicker) {
		const options = planPicker.querySelector('fieldset');
		const plans = planPicker.querySelectorAll('[data-map-plan]');
		const showPlan = () => {
			const selected = options.querySelector('input:checked').value;
			for (const plan of plans) {
				plan.hidden = plan.dataset.mapPlan !== selected;
			}
		};
		options.addEventListener('change', showPlan);
		showPlan();
		options.hidden = false;
	}

	const form = document.querySelector('[data-plugin-order-form]');
	if (!form) return;
	const status = form.querySelector('.pluginOrderForm__status');
	const submit = form.querySelector('[type="submit"]');

	const comment = form.querySelector('[name="comment"]');
	for (const plan of document.querySelectorAll('[data-plugin-plan]')) {
		plan.addEventListener('click', () => {
			comment.value = 'Вариант: ' + plan.dataset.pluginPlan + '\n' +
				comment.value.replace(/^Вариант: [^\n]*\n/, '');
		});
	}

	form.addEventListener('submit', async (event) => {
		event.preventDefault();
		if (submit.disabled) return;
		submit.disabled = true;
		status.removeAttribute('data-state');
		status.textContent = 'Отправляю заявку…';

		try {
			const response = await fetch(form.getAttribute('action'), {
				method: 'POST',
				body: new FormData(form),
				credentials: 'same-origin'
			});
			const result = await response.json();
			if (!result.success) {
				status.dataset.state = 'error';
				status.textContent = result.data?.message || 'Не удалось отправить заявку. Попробуйте ещё раз.';
				return;
			}
			form.reset();
			status.dataset.state = 'success';
			status.textContent = result.data.message;
		} catch {
			status.dataset.state = 'error';
			status.textContent = 'Не удалось отправить заявку. Попробуйте ещё раз или напишите в Telegram.';
		} finally {
			submit.disabled = false;
		}
	});
}());
