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

	const drafts = new WeakMap();

	function draftFor(form) {
		const action = actions[form.elements.namedItem('action')?.value];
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

	window.wpdsSubmitLead = async (form, url) => {
		if (pending.has(form)) throw new Error('Заявка уже отправляется.');
		pending.add(form);
		try {
			const cfg = window.wpdsLeadConfig;
			const body = new FormData(form);
			const action = actions[body.get('action')];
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
			if (cfg.goal && typeof window.ym === 'function' && !counted.has(id)) {
				counted.add(id);
				try {
					window.ym(cfg.counter, 'reachGoal', cfg.goal, { form: action });
				} catch {
					// A counter failure must not prompt the visitor to resend a delivered lead.
				}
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
