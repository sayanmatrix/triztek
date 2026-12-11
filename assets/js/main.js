// Theme JavaScript, loaded on every page.

// Header menu: the phone menu button and the dropdown buttons.
( () => {
	const header = document.querySelector( '.site-header' );
	const menuButton = header.querySelector( '.menu-toggle' );
	const dropdownButtons = [ ...header.querySelectorAll( '.submenu-toggle' ) ];
	const desktop = window.matchMedia( '(min-width: 1024px)' );

	// The button is missing when no menu is assigned to the header.
	if ( ! menuButton ) {
		return;
	}

	const isOpen = ( button ) => button.getAttribute( 'aria-expanded' ) === 'true';
	const setOpen = ( button, open ) => button.setAttribute( 'aria-expanded', open );
	const close = ( buttons ) => buttons.forEach( ( button ) => setOpen( button, false ) );

	menuButton.addEventListener( 'click', () => setOpen( menuButton, ! isOpen( menuButton ) ) );

	dropdownButtons.forEach( ( button ) => {
		button.addEventListener( 'click', () => {
			const open = ! isOpen( button );
			close( dropdownButtons );
			setOpen( button, open );
		} );
	} );

	document.addEventListener( 'click', ( event ) => {
		if ( ! header.contains( event.target ) ) {
			close( [ menuButton, ...dropdownButtons ] );
		}
	} );

	// On desktop, close a dropdown once keyboard focus leaves it.
	document.addEventListener( 'focusin', ( event ) => {
		if ( desktop.matches ) {
			close( dropdownButtons.filter( ( button ) => ! button.parentElement.contains( event.target ) ) );
		}
	} );

	// Escape closes the open dropdown first, then the phone menu.
	header.addEventListener( 'keydown', ( event ) => {
		const open = dropdownButtons.find( isOpen ) || ( isOpen( menuButton ) && menuButton );
		if ( event.key === 'Escape' && open ) {
			setOpen( open, false );
			open.focus();
		}
	} );
} )();

// Client logos: the pause button, and pausing while they're off screen.
document.querySelectorAll( '.client-logos' ).forEach( ( logos ) => {
	const button = logos.querySelector( '.client-logos__pause' );

	button.hidden = false;
	button.addEventListener( 'click', () => {
		button.setAttribute( 'aria-pressed', button.getAttribute( 'aria-pressed' ) === 'false' );
	} );

	new IntersectionObserver( ( [ entry ] ) => {
		logos.classList.toggle( 'is-off-screen', ! entry.isIntersecting );
	} ).observe( logos );
} );

// Services: clicking the open one doesn't close it, so there's always an image showing.
document.querySelectorAll( '.services summary' ).forEach( ( summary ) => {
	summary.addEventListener( 'click', ( event ) => {
		if ( summary.parentElement.open ) {
			event.preventDefault();
		}
	} );
} );

// Services: all the images load as the list comes near the screen, so they're ready to fade in.
document.querySelectorAll( '.services' ).forEach( ( services ) => {
	const observer = new IntersectionObserver(
		( [ entry ] ) => {
			if ( entry.isIntersecting ) {
				services.querySelectorAll( 'img' ).forEach( ( image ) => {
					image.loading = 'eager';
				} );
				observer.disconnect();
			}
		},
		{ rootMargin: '100% 0px' }
	);

	observer.observe( services );
} );

// Sliders: the arrows move to the previous or next slide.
document.querySelectorAll( '.slider-arrows' ).forEach( ( arrows ) => {
	const slider = arrows.closest( 'section' ).querySelector( '.slider' );
	const [ previous, next ] = arrows.children;

	const updateArrows = () => {
		previous.disabled = slider.scrollLeft < 2;
		next.disabled = slider.scrollLeft + slider.clientWidth > slider.scrollWidth - 2;
	};

	previous.addEventListener( 'click', () => slider.scrollBy( -slider.clientWidth, 0 ) );
	next.addEventListener( 'click', () => slider.scrollBy( slider.clientWidth, 0 ) );
	slider.addEventListener( 'scroll', updateArrows );
	window.addEventListener( 'resize', updateArrows );

	updateArrows();
	arrows.hidden = slider.children.length < 2;
} );

// Copy buttons: copy the text in data-copy, then say so for two seconds.
document.querySelectorAll( '[data-copy]' ).forEach( ( button ) => {
	const label = button.querySelector( 'span' );
	const text = label.textContent;

	button.addEventListener( 'click', async () => {
		try {
			await navigator.clipboard.writeText( button.dataset.copy );
		} catch {
			return; // The browser blocked copying.
		}

		label.textContent = button.dataset.copied;
		setTimeout( () => {
			label.textContent = text;
		}, 2000 );
	} );
} );

// Enquiry form (Contact Form 7): once it's sent, swap the form for the thank-you panel,
// reproducing the old post-and-redirect behaviour. The message is the form's own "mail sent"
// message, edited under Contact > Enquiry > Messages.
document.addEventListener( 'wpcf7mailsent', ( event ) => {
	const form = event.target;

	if ( ! form.classList || ! form.classList.contains( 'contact-form' ) ) {
		return;
	}

	const panel = document.createElement( 'div' );
	panel.className = 'contact-form contact-form--sent';
	panel.id = form.id;
	panel.tabIndex = -1;
	panel.textContent = event.detail?.apiResponse?.message || '';

	( form.closest( '.wpcf7' ) || form ).replaceWith( panel );
	panel.focus();
} );

// Scroll effects: these fade up the first time they're scrolled to, and the stats count up.
( () => {
	const selectors = [
		'.stats li',
		'.section-header > *',
		'.section-top > :not(.section-header)',
		'.why-sap__subheader',
		'.why-sap__fact',
		'.why-sap__panel',
		'.why-sap__card',
		'.services',
		'.why-us__button',
		'.why-us li',
		'.industry-card',
		'.post-card',
		'.slider',
		'.testimonials__more',
		'.contact-form',
		'.about-us-statement > *',
		'.about-us-panel',
	];
	const elements = [ ...document.querySelectorAll( selectors.join() ) ];

	// Counts up from 0 to a number like 3000+. Anything else, like 24/7, stays as it is.
	const countUp = ( element, delay ) => {
		const text = element.textContent;
		const parts = text.match( /^(\D*)(\d[\d,]*)(\D*)$/ );

		if ( ! parts || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			return;
		}

		const [ , before, number, after ] = parts;
		const total = Number( number.replaceAll( ',', '' ) );
		const start = performance.now() + delay;
		const count = document.createElement( 'span' );

		count.textContent = number;
		element.replaceChildren( before, count, after );
		count.style.width = `${ count.getBoundingClientRect().width }px`;
		count.className = 'stats__count';

		const step = ( now ) => {
			const progress = Math.max( 0, ( now - start ) / 1800 );

			if ( progress >= 1 ) {
				element.textContent = text;
				return;
			}

			const value = Math.floor( total * progress * ( 2 - progress ) ); // Slows down toward the end
			count.textContent = number.includes( ',' ) ? value.toLocaleString( 'en-US' ) : value;
			requestAnimationFrame( step );
		};

		step( start );
	};

	const observer = new IntersectionObserver(
		( entries ) => {
			let delay = 0;

			entries.forEach( ( { isIntersecting, boundingClientRect, target } ) => {
				if ( ! isIntersecting ) {
					return;
				}

				const number = target.querySelector( '.stats__number' );

				if ( number ) {
					countUp( number, delay );
				}

				target.style.setProperty( '--delay', `${ delay }ms` );
				target.classList.replace( 'is-waiting', 'is-revealed' );
				observer.unobserve( target );

				// Those on screen appear one after another.
				if ( boundingClientRect.bottom > 0 ) {
					delay = Math.min( delay + 100, 300 );
				}
			} );
		},
		{ rootMargin: '100000px 0px -10%' } // Includes anything already scrolled past
	);

	// Anything already on screen stays visible.
	elements
		.filter( ( element ) => element.getBoundingClientRect().top > window.innerHeight )
		.forEach( ( element ) => element.classList.add( 'is-waiting' ) );

	elements.forEach( ( element ) => observer.observe( element ) );
} )();
