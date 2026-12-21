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
	// One delegated listener, including CF7 forms inserted after page load.
	if (!window.wpdsCF7GoalBound) {
		window.wpdsCF7GoalBound = true;
		const receipts = new Set();
		const responses = new WeakSet();
		document.addEventListener('wpcf7mailsent', event => {
			const response = event.detail?.apiResponse;
			if (response?.status && response.status !== 'mail_sent') return;
			if (typeof window.ym !== 'function') return;

			// Native CF7 forms may lack the theme's unique receipt ID.
			const id = response?.lead_id;
			const delivery = response || event.detail || event;
			if (responses.has(delivery) || (id && receipts.has(id))) return;
			responses.add(delivery);
			if (id) receipts.add(id);
			try {
				window.ym(window.wpdsLeadConfig.counter, 'reachGoal', 'lead_success');
			} catch {
				// Analytics errors must not interrupt CF7's success handling.
			}
		}, false);
	}

	const pending = new WeakSet();

	const drafts = new WeakMap();

	function draftFor(form) {
		const action = actions[form.elements.namedItem('action')?.value] || form.elements.namedItem('wpds_profile')?.value;
		if (!action) return null;
		if (drafts.has(form)) return drafts.get(form);

		const key = Array.from(window.crypto.getRandomValues(new Uint8Array(32)),
			n => n.toString(16).padStart(2, '0')).join('');
		const consent = form.elements.namedItem('agree') || form.elements.namedItem('calc_agree');
		const note = document.createElement('small');
		note.style.display = 'block';
		note.setAttribute('role', 'status');
		const info = 'После согласия данные сохраняются до отправки. Неотправленные заявки хранятся 7 дней.';
		const draft = { action, key, revision: 0, note, info };
		if (consent) {
			draft.consent = consent;
			note.textContent = info;
			const label = consent.closest('label') || consent;
			label.after(note);
		} else {
			const label = document.createElement('label');
			const optIn = document.createElement('input');
			optIn.type = 'checkbox';
			optIn.name = 'draft_consent';
			optIn.value = '1';
			label.append(optIn, ' Сохранять черновик заявки на сайте до 7 дней');
			form.querySelector('[type="submit"]')?.before(label, note);
			draft.consent = optIn;
			draft.info = '';
		}
		drafts.set(form, draft);
		return draft;
	}

	async function inboxRequest(body, keepalive = false) {
		const controller = new AbortController();
		const timeout = setTimeout(() => controller.abort(), 4500);
		try {
			const res = await fetch(window.wpdsLeadConfig.ajaxurl, {
				method: 'POST', credentials: 'same-origin', body, keepalive, signal: controller.signal
			});
			const result = await res.json();
			if (!res.ok || !result.success) throw new Error('inbox');
			return result.data;
		} finally {
			clearTimeout(timeout);
		}
	}

	// Fetch fresh nonces for cached pages without sending any visitor fields.
	function prepare(form, draft) {
		if (!draft.ready) {
			const body = new FormData();
			body.set('action', 'wpds_lead_prepare');
			body.set('lead_form', draft.action);
			if (form.elements.namedItem('wpds_profile')?.value) body.set('wpds_profile', draft.action);
			for (const name of ['_scf_time', '_wpds_time', '_wpds_calc_time']) {
				const field = form.elements.namedItem(name);
				if (field) body.set(name, field.value);
			}
			draft.ready = inboxRequest(body).then(({ fields, delay }) => {
				draft.waitUntil = Date.now() + delay * 1000;
				draft.refreshed = Date.now();
				return fields;
			}).catch(() => {
				draft.ready = null;
				return {};
			});
		}
		return draft.ready;
	}

	function stamp(body, draft) {
		body.set('lead_key', draft.key);
		body.set('lead_revision', String(++draft.revision));
		body.set('lead_path', window.location.pathname);
		body.set('lead_form', draft.action);
	}

	async function saveDraft(form, draft, snapshot, leaving = false) {
		clearTimeout(draft.timer);
		draft.timer = null;
		if (!draft.consent.checked) return;
		const body = new FormData();
		for (const [key, value] of snapshot) {
			if (typeof value === 'string' && key !== 'g-recaptcha-response') body.set(key, value);
		}
		if (body.has('lead_name')) body.set('name', body.get('lead_name'));
		if (body.has('lead_comment')) body.set('comment', body.get('lead_comment'));
		stamp(body, draft);
		const revision = draft.revision;
		body.set('action', 'wpds_lead_save');
		try {
			await inboxRequest(body, leaving);
			if (revision === draft.revision && draft.consent.checked) {
				draft.saved = true;
				draft.note.textContent = 'Черновик сохранён на сайте. Заявка ещё не отправлена.';
			}
		} catch {
			if (revision === draft.revision) {
				draft.note.textContent = 'Черновик не сохранён. Можно отправить форму вручную.';
			}
		}
	}

	function initDrafts() {
		for (const form of document.forms) {
			const draft = draftFor(form);
			if (!draft) continue;
			if (form.matches('.wpds-cf7')) {
				// CF7's regular submit listener would send before the async token is ready.
				form.addEventListener('submit', event => {
					event.preventDefault();
					event.stopImmediatePropagation();
					if (pending.has(form)) return;
					window.wpdsSubmitLead(form).catch(error => {
						draftFor(form).note.textContent = error.message;
					});
				}, true);
			}
			form.addEventListener('focusin', () => prepare(form, draftFor(form)));
			const changed = () => {
				const current = draftFor(form);
				clearTimeout(current.timer);
				current.revision++;
				current.saved = false;
				current.note.textContent = current.info;
				if (!current.consent.checked || pending.has(form)) return;
				current.timer = setTimeout(async () => {
					const fields = await prepare(form, current);
					if (pending.has(form) || drafts.get(form) !== current) return;
					const body = new FormData(form);
					for (const [key, value] of Object.entries(fields)) body.set(key, value);
					await saveDraft(form, current, body);
				}, 700);
			};
			form.addEventListener('input', changed);
			form.addEventListener('change', changed);
			window.addEventListener('pagehide', () => {
				const current = drafts.get(form);
				if (current?.timer && !pending.has(form)) saveDraft(form, current, new FormData(form), true);
			});
		}
	}

	if (window.wpdsLeadConfig?.inbox) {
		if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initDrafts);
		else initDrafts();
	}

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

	async function sendCF7(form, body) {
		const error = new Error('Не удалось подтвердить отправку. Данные остались в форме. Повторите попытку.');
		if (!window.wpcf7?.submit || !form.wpcf7) throw error;
		let reply;
		const populate = event => {
			// Use the same snapshot as the draft, with refreshed nonces and a single-use token.
			for (const [name, value] of body) event.detail.formData.set(name, value);
		};
		const receive = event => { reply = event.detail.apiResponse; };
		form.addEventListener('wpcf7beforesubmit', populate);
		form.addEventListener('wpcf7submit', receive);
		try {
			await window.wpcf7.submit(form);
			if (!reply) throw error;
			return { success: reply.status === 'mail_sent', data: reply };
		} catch {
			if (form.wpcf7.status === 'submitting') {
				form.wpcf7.status = form.dataset.status = 'failed';
				form.classList.replace('submitting', 'failed');
			}
			throw error;
		} finally {
			form.removeEventListener('wpcf7beforesubmit', populate);
			form.removeEventListener('wpcf7submit', receive);
		}
	}

	window.wpdsSubmitLead = async (form, url) => {
		if (pending.has(form)) throw new Error('Заявка уже отправляется.');
		pending.add(form);
		try {
			const cfg = window.wpdsLeadConfig;
			const body = new FormData(form);
			const action = actions[body.get('action')] || body.get('wpds_profile');
			const draft = cfg.inbox && draftFor(form);
			if (draft) {
				clearTimeout(draft.timer);
				if (Date.now() - draft.refreshed > 3600000) draft.ready = null;
				const fields = await prepare(form, draft);
				for (const [key, value] of Object.entries(fields)) body.set(key, value);
				await saveDraft(form, draft, body);
				stamp(body, draft);
				if (draft.waitUntil > Date.now()) {
					await new Promise(resolve => setTimeout(resolve, draft.waitUntil - Date.now()));
				}
			}
			let response, result;
			for (let attempt = 0; attempt < 2; attempt++) {
				const token = await tokenFor(action, cfg.site_key);
				if (draft) draft.note.textContent = 'Проверяем заявку…';
				body.set('g-recaptcha-response', token);
				if (body.has('wpds_profile')) {
					result = await sendCF7(form, body);
					response = { ok: true };
					break;
				}
				response = await fetch(url, {
					method: 'POST', credentials: 'same-origin', body,
					headers: { 'X-Requested-With': 'XMLHttpRequest' }
				});
				result = await response.json();
				if (result?.success !== false || !result.data?.retry_token) break;
			}
			if (result?.success === false) {
				if (draft) {
					draft.ready = null;
					draft.note.textContent = draft.saved
						? 'Заявка не отправлена. Данные сохранены на сайте. Можно повторить попытку.'
						: 'Заявка не отправлена. Данные остались в форме.';
				}
				return result;
			}
			const id = result?.data?.lead_id;
			if (!response.ok || result?.success !== true || !id) {
				throw new Error('Не удалось подтвердить отправку. Попробуйте позже.');
			}
			if (draft) {
				draft.note.remove();
				if (draft.consent.name === 'draft_consent') draft.consent.closest('label').remove();
				drafts.delete(form);
				draftFor(form);
			}
			return result;
		} catch (error) {
			const draft = drafts.get(form);
			if (draft) {
				draft.ready = null;
				draft.note.textContent = draft.saved
					? 'Отправка не подтверждена. Данные сохранены на сайте.'
					: 'Отправка не подтверждена. Данные остались в форме.';
			}
			throw error;
		} finally {
			pending.delete(form);
		}
	};
})();
