(() => {
	const select = document.querySelector('#plugin-request select[name="plugin_plan"]');
	if (!select) return;

	for (const link of document.querySelectorAll('[data-plugin-tariff]')) {
		link.addEventListener('click', () => {
			select.value = link.dataset.pluginTariff;
			select.dispatchEvent(new Event('change', { bubbles: true }));
		});
	}
})();
