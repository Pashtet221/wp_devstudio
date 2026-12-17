(() => {
	'use strict';

	const actions = {
		smart_contact_form_submit: 'smart_contact_form',
		wpds_contact_submit: 'wpds_contact',
		ds_bottom_form_send: 'ds_bottom_form',
		wpds_plugin_request: 'wpds_plugin_request',
		post_cta_submit: 'post_cta_submit',
		wpds_home_calculator_submit: 'wpds_home_calculator'
	};
	const counted = new Set();
	const pending = new WeakSet();

	async function tokenFor(action, key) {
		const error = new Error('Не удалось пройти проверку reCAPTCHA. Обновите страницу и попробуйте снова.');
		const api = window.grecaptcha;
		if (!api || !action || !key) throw error;
		let timer;
		try {
			const token = await Promise.race([
				new Promise(resolve => api.ready(resolve)).then(() => api.execute(key, { action })),
				new Promise((_, reject) => { timer = setTimeout(() => reject(error), 12000); })
			]);
			if (!token) throw error;
			return token;
		} catch {
			throw error;
		} finally {
			clearTimeout(timer);
		}
	}

	window.wpdsSubmitLead = async (form, url) => {
		if (pending.has(form)) throw new Error('Заявка уже отправляется.');
		pending.add(form);
		try {
			const cfg = window.wpdsLeadConfig;
			const body = new FormData(form);
			const action = actions[body.get('action')];
			body.set('g-recaptcha-response', await tokenFor(action, cfg.site_key));
			const response = await fetch(url, {
				method: 'POST', credentials: 'same-origin', body,
				headers: { 'X-Requested-With': 'XMLHttpRequest' }
			});
			const result = await response.json();
			if (result?.success === false) return result;
			const id = result?.data?.lead_id;
			if (!response.ok || result?.success !== true || !id) {
				throw new Error('Не удалось подтвердить отправку. Попробуйте позже.');
			}
			if (cfg.goal && typeof window.ym === 'function' && !counted.has(id)) {
				counted.add(id);
				try {
					window.ym(cfg.counter, 'reachGoal', cfg.goal, { form: action });
				} catch {
					// A counter failure must not prompt the visitor to resend a delivered lead.
				}
			}
			return result;
		} finally {
			pending.delete(form);
		}
	};
})();
