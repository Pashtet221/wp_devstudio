( function () {
	'use strict';

	for ( const link of document.querySelectorAll( '[data-migration-case]' ) ) {
		const dialog = document.getElementById( link.dataset.migrationCase );
		if ( ! dialog || typeof dialog.showModal !== 'function' ) {
			continue;
		}

		const template = dialog.querySelector( 'template' );
		const body = dialog.querySelector( '.wpds-migration__case-body' );
		link.setAttribute( 'aria-haspopup', 'dialog' );
		link.setAttribute( 'aria-controls', dialog.id );

		link.addEventListener( 'click', function ( event ) {
			if ( event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey ) {
				return;
			}
			event.preventDefault();
			if ( ! body.hasChildNodes() ) {
				body.append( template.content.cloneNode( true ) );
			}
			body.scrollTop = 0;
			dialog.showModal();
		} );

		dialog.addEventListener( 'close', function () {
			for ( const media of body.querySelectorAll( 'video, audio' ) ) {
				media.pause();
			}
			link.focus( { preventScroll: true } );
		} );
	}
}() );
