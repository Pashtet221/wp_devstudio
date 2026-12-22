// Run with node --test tests/lead-forms-test.js. No network or browser globals required.
const test = require('node:test');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');
const source = fs.readFileSync(require.resolve('../assets/js/lead-forms.js'), 'utf8');

function fixture() {
	const goals = [], requests = [], actions = [];
	const window = {
		wpdsLeadConfig: { counter: 105971907, site_key: 'fixture' },
		grecaptcha: {
			ready: callback => callback(),
			execute: (_, { action }) => 'token-' + actions.push(action)
		},
		ym: (...args) => goals.push(args)
	};
	const form = new Map([['action', 'smart_contact_form_submit']]);
	async function fetch(_, { body }) {
		requests.push(body.get('g-recaptcha-response'));
		return { ok: true, json: () => window.reply };
	}
	const document = new EventTarget();
	const context = { window, document, fetch, FormData: Map, setTimeout, clearTimeout };
	vm.runInNewContext(source, context);
	vm.runInNewContext(source, context); // Duplicate bundle inclusion.
	function emit(type, apiResponse) {
		const event = new Event(type);
		event.detail = { apiResponse, inputs: [{name:'contact', value:'test@example.org'}] };
		document.dispatchEvent(event);
	}
	return { window, actions, goals, requests, emit, send: () => window.wpdsSubmitLead(form, '/ajax') };
}

test('fresh token on every attempt, no conversion from legacy AJAX', async () => {
	const { window, actions, goals, requests, send } = fixture();
	window.reply = { success: false, data: { message: 'Rejected' } };
	await send();
	window.reply = { success: true, data: {} };
	await assert.rejects(send());
	assert.equal(goals.length, 0);
	window.reply.data.lead_id = 'one';
	await send();
	await send();
	assert.equal(goals.length, 0);
	assert.deepEqual(requests, ['token-1', 'token-2', 'token-3', 'token-4']);
	assert.deepEqual(actions, Array(4).fill('smart_contact_form'));
});

test('missing Google API and double click cannot generate extra submissions', async () => {
	const { window, goals, requests, send } = fixture();
	window.reply = { success: true, data: { lead_id: 'two' } };
	const first = send();
	await assert.rejects(send());
	await first;
	delete window.grecaptcha;
	await assert.rejects(send());
	assert.equal(requests.length, 1);
	assert.equal(goals.length, 0);
});

test('draft uses the refreshed nonce, precedes Google and shares the final key without counting a goal', async () => {
	const events = [];
	const consent = { name: 'agree', checked: true, closest: () => ({ after() {} }) };
	const form = new Map([['action', 'smart_contact_form_submit'], ['name', 'Тест'], ['agree', '1'], ['_scf_nonce', 'stale']]);
	form.elements = { namedItem: name => name === 'agree' ? consent : { value: form.get(name) } };
	const window = {
		addEventListener() {},
		wpdsLeadConfig: { counter: 105971907, site_key: 'fixture', ajaxurl: '/ajax', inbox: true },
		location: { pathname: '/services/opencart/' },
		crypto: require('node:crypto').webcrypto,
		grecaptcha: {
			ready: callback => callback(),
			execute: () => { events.push('captcha'); return 'new-token'; }
		},
		ym: () => events.push('goal')
	};
	const document = {
		forms: [], addEventListener() {},
		createElement: () => ({ style: {}, setAttribute() {}, remove() {} })
	};
	let key;
	const fetch = async (_, { body }) => {
		const action = body.get('action');
		events.push(action);
		const success = data => ({ok:true, json:async () => ({success:true,data})});
		if (action === 'wpds_lead_prepare') {
			assert.equal(body.has('name'), false);
			return success({fields:{_scf_nonce:'fresh'},delay:0});
		}
		assert.equal(body.get('_scf_nonce'), 'fresh');
		assert.equal(body.get('lead_path'), '/services/opencart/');
		if (action === 'wpds_lead_save') {
			key = body.get('lead_key');
			assert.equal(body.has('g-recaptcha-response'), false);
			return success({saved:true});
		}
		assert.match(key, /^[a-f0-9]{64}$/);
		assert.equal(body.get('lead_key'), key);
		return success({lead_id:'receipt'});
	};
	vm.runInNewContext(source, { window, document, fetch, FormData:Map, setTimeout, clearTimeout, AbortController });
	await window.wpdsSubmitLead(form, '/ajax');
	assert.deepEqual(events, ['wpds_lead_prepare','wpds_lead_save','captcha','smart_contact_form_submit']);
});

test('CF7 submits once through its API and counts only confirmed deliveries', async () => {
	const { window, goals, actions, requests, emit } = fixture();
	const form = new Map([['wpds_profile', 'smart_contact_form']]);
	const events = new Map();
	form.wpcf7 = {};
	form.addEventListener = (name, fn) => events.set(name, fn);
	form.removeEventListener = name => events.delete(name);
	const tokens = [];
	window.wpcf7 = {
		async submit() {
			const formData = new Map();
			events.get('wpcf7beforesubmit')({ detail: { formData } });
			tokens.push(formData.get('g-recaptcha-response'));
			if (window.reply.status === 'mail_sent') emit('wpcf7mailsent', { ...window.reply });
			events.get('wpcf7submit')({ detail: { apiResponse: window.reply } });
		}
	};
	for (const status of ['validation_failed', 'aborted', 'spam', 'mail_failed']) {
		window.reply = { status };
		assert.equal((await window.wpdsSubmitLead(form)).success, false);
	}
	assert.equal(goals.length, 0);
	window.reply = { status: 'mail_sent', lead_id: 'cf7-id' };
	await window.wpdsSubmitLead(form);
	await window.wpdsSubmitLead(form);
	assert.equal(goals.length, 1);
	assert.equal(events.size, 0);
	assert.equal(requests.length, 0);
	assert.equal(new Set(tokens).size, 6);
	assert.ok(actions.every(action => action === 'smart_contact_form'));
	form.set('wpds_profile', 'wpds_notify');
	window.reply = { status: 'mail_sent', lead_id: 'notification' };
	await window.wpdsSubmitLead(form);
	assert.deepEqual(goals, [
		[105971907, 'reachGoal', 'lead_success'],
		[105971907, 'reachGoal', 'lead_success']
	]);
});

test('native CF7 events without theme receipts, errors and unavailable analytics', () => {
	const { emit, goals, window } = fixture();
	for (const type of ['click', 'input', 'submit', 'wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed', 'wpcf7submit']) {
		emit(type, {});
	}
	emit('wpcf7mailsent', {status: 'mail_failed'});
	assert.equal(goals.length, 0);
	const response = {status: 'mail_sent'};
	emit('wpcf7mailsent', response);
	emit('wpcf7mailsent', response);
	emit('wpcf7mailsent', {...response});
	assert.equal(goals.length, 2);
	delete window.ym;
	emit('wpcf7mailsent', {});
	window.ym = () => { throw Error('unavailable'); };
	emit('wpcf7mailsent', {});
});

test('CF7 retries only explicit pre-mail expiry, once and with a different token', async () => {
	const { window, goals, emit, requests } = fixture();
	const form = new Map([['wpds_profile', 'smart_contact_form'], ['task', 'keep this text']]);
	const listeners = new Map();
	form.wpcf7 = {};
	form.addEventListener = (name, fn) => listeners.set(name, fn);
	form.removeEventListener = name => listeners.delete(name);
	const tokens = [];
	const expired = { status: 'aborted', retry_token: true };
	const sent = { status: 'mail_sent', lead_id: 'accepted' };
	const queue = [expired, sent, expired, expired, { status: 'mail_failed', retry_token: true }, null, expired];
	window.wpcf7 = {
		async submit() {
			const formData = new Map();
			listeners.get('wpcf7beforesubmit')({ detail: { formData } });
			tokens.push(formData.get('g-recaptcha-response'));
			const apiResponse = queue.shift();
			if (!apiResponse) throw Error('network');
			if (apiResponse === sent) emit('wpcf7mailsent', apiResponse);
			listeners.get('wpcf7submit')({ detail: { apiResponse } });
		}
	};
	const send = () => window.wpdsSubmitLead(form);
	assert.equal((await send()).success, true);
	assert.equal(tokens.length, 2);
	assert.equal((await send()).success, false);
	assert.equal(tokens.length, 4);
	assert.equal((await send()).success, false);
	assert.equal(tokens.length, 5);
	await assert.rejects(send(), /подтвердить/);
	assert.equal(tokens.length, 6);
	window.grecaptcha.execute = () => 'same-token';
	await assert.rejects(send(), /reCAPTCHA/);
	assert.equal(tokens.length, 7);
	assert.equal(new Set(tokens).size, 7);
	assert.equal(goals.length, 1);
	assert.equal(requests.length, 0);
	assert.equal(form.get('task'), 'keep this text');
});
