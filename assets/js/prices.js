( function () {
	'use strict';

	const prices = document.querySelector( '.wpds-prices' );
	if ( ! prices ) {
		return;
	}

	const counter = Number( prices.dataset.metrikaCounter );
	const selection = prices.querySelector( '[data-price-selection]' );
	const messengers = prices.querySelectorAll( '[data-price-messenger]' );
	let selectedService = '';

	function reachGoal( goal, params ) {
		if ( counter && typeof window.ym === 'function' ) {
			window.ym( counter, 'reachGoal', goal, params );
		}
	}

	function selectService( service ) {
		selectedService = service;
		selection.textContent = 'Услуга: ' + service;

		for ( const link of messengers ) {
			const url = new URL( link.href );
			url.searchParams.set( 'text', 'Здравствуйте! Хочу уточнить стоимость услуги «' + service + '».' );
			link.href = url.href;
		}
	}

	document.addEventListener( 'click', function ( event ) {
		const link = event.target.closest( 'a[href]' );

		if ( link && link.closest( '.wpds-prices__category-nav' ) ) {
			const category = document.getElementById( link.hash.slice( 1 ) );
			if ( category && category.dataset.priceCategory ) {
				category.open = true;
				reachGoal( 'prices_category_click', { category: category.dataset.priceCategory } );
			}
			return;
		}

		const summary = event.target.closest( '.wpds-prices__price-category > summary' );
		if ( summary && ! summary.parentElement.open ) {
			reachGoal( 'prices_category_click', { category: summary.parentElement.dataset.priceCategory } );
			return;
		}

		if ( ! link ) {
			return;
		}

		const service = link.dataset.priceService;
		if ( service ) {
			const action = link.dataset.priceAction;
			if ( action === 'enquiry' ) {
				selectService( service );
			}
			const category = link.closest( '[data-price-category]' );
			const params = { service, action };
			if ( category ) {
				params.category = category.dataset.priceCategory;
			}
			reachGoal( 'prices_service_click', params );
			return;
		}

		if ( link.hasAttribute( 'data-price-calculator' ) ) {
			reachGoal( 'prices_calculator_click' );
			return;
		}

		const host = link.hostname;
		const channel = host === 't.me' ? 'telegram' : host === 'wa.me' ? 'whatsapp' : '';
		if ( channel ) {
			const params = { channel };
			if ( link.dataset.priceMessenger && selectedService ) {
				params.service = selectedService;
			}
			reachGoal( 'prices_messenger_click', params );
		}
	} );
}() );
