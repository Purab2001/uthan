/* Keeps the drawing, the prices and the measurements in step with the chosen options.
   The total here is only for display: the server prices the cart itself. */
( () => {
	const config = document.querySelector( '.uthan-config' );
	if ( ! config ) {
		return;
	}
	const preview = document.querySelector( '.uthan-preview' );
	const total = document.querySelector( '.uthan-config-buy__total' );
	const sum = document.querySelector( '.uthan-config-buy__sum' );
	const size = document.querySelector( '.wp-block-product-specifications-item-dimensions td, .woocommerce-product-attributes-item--dimensions td' );
	const startSize = size ? size.textContent : '';
	const money = JSON.parse( config.dataset.money );

	const price = ( amount ) => {
		const [ whole, part ] = amount.toFixed( money.decimals ).split( '.' );
		const number = whole.replace( /\B(?=(\d{3})+(?!\d))/g, () => money.comma ) + ( part ? money.point + part : '' );
		return money.format.replace( '%1$s', () => money.symbol ).replace( '%2$s', () => number ).replace( /&nbsp;/g, '\u00a0' );
	};

	const update = () => {
		let amount = parseFloat( config.dataset.base );
		let dimensions = startSize;
		const parts = [ config.dataset.baseLabel + ' ' + price( amount ) ];
		const chosen = {};

		config.querySelectorAll( '.uthan-config__group' ).forEach( ( group ) => {
			const input = group.querySelector( 'input:checked' );
			if ( ! input ) {
				return;
			}
			const extra = parseFloat( input.dataset.price );
			amount += extra;
			chosen[ group.dataset.group ] = input.value;
			dimensions = input.dataset.size || dimensions;
			group.querySelector( '.uthan-config__extra' ).textContent = extra ? '+' + price( extra ) : config.dataset.included;
			if ( extra ) {
				parts.push( group.dataset.label + ' ' + price( extra ) );
			}
			if ( preview && input.dataset.color ) {
				preview.style.setProperty( '--uc-' + group.dataset.group, input.dataset.color );
			}
		} );

		total.textContent = price( amount );
		sum.textContent = parts.join( ' + ' );
		if ( size ) {
			size.textContent = dimensions;
		}
		if ( preview ) {
			const matches = ( rule ) => {
				const [ group, option ] = rule.split( ':' );
				return chosen[ group ] === option;
			};
			preview.querySelectorAll( '[data-show]' ).forEach( ( el ) => {
				el.style.display = matches( el.dataset.show ) ? '' : 'none';
			} );
			preview.querySelectorAll( '[data-hide]' ).forEach( ( el ) => {
				el.style.display = matches( el.dataset.hide ) ? 'none' : '';
			} );
		}
	};

	config.classList.add( 'is-live' );
	config.addEventListener( 'change', update );
	// Browsers may restore earlier choices when someone comes back to the page.
	window.addEventListener( 'pageshow', update );
	update();
} )();
