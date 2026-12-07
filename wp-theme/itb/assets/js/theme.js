/**
 * Вкладки: группа со стилем «Вкладки» (is-style-itb-tabs) содержит группы .itb-tab,
 * первый заголовок .itb-tab__title каждой группы становится кнопкой вкладки.
 * Без JS (и в редакторе) вкладки просто идут друг под другом.
 */
( function () {
	document.querySelectorAll( '.is-style-itb-tabs' ).forEach( function ( wrap, w ) {
		var tabs = Array.prototype.filter.call( wrap.children, function ( el ) {
			return el.classList.contains( 'itb-tab' );
		} );
		if ( tabs.length < 2 ) {
			return;
		}

		var nav = document.createElement( 'div' );
		nav.className = 'itb-tabs-nav';
		nav.setAttribute( 'role', 'tablist' );

		var buttons = tabs.map( function ( tab, i ) {
			var title = tab.querySelector( '.itb-tab__title' );
			var id = 'itb-tab-' + w + '-' + i;
			var btn = document.createElement( 'button' );
			btn.type = 'button';
			btn.id = id + '-btn';
			btn.setAttribute( 'role', 'tab' );
			btn.setAttribute( 'aria-controls', id );
			btn.textContent = title ? title.textContent.trim() : 'Вкладка ' + ( i + 1 );
			tab.id = tab.id || id;
			btn.setAttribute( 'aria-controls', tab.id );
			tab.setAttribute( 'role', 'tabpanel' );
			tab.setAttribute( 'aria-labelledby', btn.id );
			nav.appendChild( btn );
			return btn;
		} );

		function select( index ) {
			buttons.forEach( function ( b, i ) {
				var on = i === index;
				b.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				b.tabIndex = on ? 0 : -1;
				tabs[ i ].classList.toggle( 'is-active', on );
				tabs[ i ].hidden = ! on;
			} );
		}

		buttons.forEach( function ( b, i ) {
			b.addEventListener( 'click', function () {
				select( i );
			} );
			b.addEventListener( 'keydown', function ( e ) {
				var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
				if ( d ) {
					var n = ( i + d + buttons.length ) % buttons.length;
					select( n );
					buttons[ n ].focus();
				}
			} );
		} );

		wrap.insertBefore( nav, wrap.firstChild );
		wrap.classList.add( 'is-ready' );
		select( 0 );
	} );
} )();
