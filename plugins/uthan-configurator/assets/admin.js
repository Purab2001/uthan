( () => {
	const field = document.getElementById( 'uthan_configurator_groups' );
	const list = document.getElementById( 'uthan-configurator-groups' );
	if ( ! field || ! list ) {
		return;
	}
	const { __ } = wp.i18n;
	const T = 'uthan-configurator';
	const columns = [
		[ 'label', __( 'Option', T ), 'text' ],
		[ 'price', __( 'Extra price', T ), 'number' ],
		[ 'color', __( 'Colour (#hex)', T ), 'text' ],
		[ 'width', __( 'Width', T ), 'number' ],
		[ 'depth', __( 'Depth', T ), 'number' ],
		[ 'height', __( 'Height', T ), 'number' ],
	];
	const groups = JSON.parse( field.value || '[]' );
	const save = () => {
		field.value = JSON.stringify( groups );
	};
	const make = ( tag, props = {}, ...children ) => {
		const el = Object.assign( document.createElement( tag ), props );
		el.append( ...children );
		return el;
	};
	// Options need an id before the first save, so "Shown first" can point at them.
	const newId = () => 'o' + Math.random().toString( 36 ).slice( 2, 8 );
	const button = ( text, run, label ) => {
		const el = make( 'button', { type: 'button', className: 'button-link button-link-delete', textContent: text } );
		el.setAttribute( 'aria-label', label || text );
		el.addEventListener( 'click', () => {
			run();
			save();
			draw();
		} );
		return el;
	};
	const input = ( row, key, type, label ) => {
		const el = make( 'input', { type, value: type === 'number' && ! row[ key ] ? '' : row[ key ] || '' } );
		if ( type === 'number' ) {
			el.min = 0;
			el.step = 'any';
		}
		el.setAttribute( 'aria-label', label );
		el.addEventListener( 'input', () => {
			row[ key ] = el.value;
			save();
		} );
		return el;
	};

	function draw() {
		list.replaceChildren(
			...groups.map( ( group, g ) => {
				const head = make( 'tr', {}, ...columns.map( ( c ) => make( 'th', { scope: 'col', textContent: c[ 1 ] } ) ), make( 'th', { scope: 'col', textContent: __( 'Shown first', T ) } ), make( 'th' ) );
				const rows = group.options.map( ( option, o ) => {
					const radio = make( 'input', { type: 'radio', name: 'uthan-default-' + g, checked: group.default === option.id } );
					radio.setAttribute( 'aria-label', __( 'Show this option first', T ) );
					radio.addEventListener( 'change', () => {
						group.default = option.id;
						save();
					} );
					return make(
						'tr',
						{},
						...columns.map( ( [ key, label, type ] ) => make( 'td', {}, input( option, key, type, label ) ) ),
						make( 'td', {}, radio ),
						make( 'td', {}, button( __( 'Remove', T ), () => group.options.splice( o, 1 ), __( 'Remove option', T ) + ' ' + option.label ) )
					);
				} );
				const add = make( 'button', { type: 'button', className: 'button', textContent: __( 'Add an option', T ) } );
				add.addEventListener( 'click', () => {
					group.options.push( { id: newId(), label: '' } );
					save();
					draw();
				} );
				return make(
					'div',
					{ className: 'uthan-admin-group' },
					make( 'div', { className: 'uthan-admin-group__head' }, input( group, 'label', 'text', __( 'Group name', T ) ), button( __( 'Remove group', T ), () => groups.splice( g, 1 ) ) ),
					make( 'div', { className: 'uthan-admin-group__table' }, make( 'table', {}, make( 'thead', {}, head ), make( 'tbody', {}, ...rows ) ) ),
					add
				);
			} )
		);
	}

	document.getElementById( 'uthan-configurator-add' ).addEventListener( 'click', () => {
		const id = newId();
		groups.push( { label: '', default: id, options: [ { id, label: '' } ] } );
		save();
		draw();
		list.lastElementChild.querySelector( 'input' ).focus();
	} );
	draw();
} )();
