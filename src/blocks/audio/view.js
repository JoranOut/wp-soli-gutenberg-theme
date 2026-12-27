/**
 * Swaps the native audio controls of every soli/audio block for the custom player.
 * Starting one recording pauses any other on the page.
 */
const players = new Set();

const formatTime = ( seconds ) => {
	if ( ! Number.isFinite( seconds ) ) {
		return '-:--';
	}
	const whole = Math.floor( seconds );
	return `${ Math.floor( whole / 60 ) }:${ String( whole % 60 ).padStart( 2, '0' ) }`;
};

const init = ( root ) => {
	const audio = root.querySelector( '.soli-audio__media' );
	const toggle = root.querySelector( '.soli-audio__toggle' );
	const bar = root.querySelector( '.soli-audio__bar' );
	const seek = root.querySelector( '.soli-audio__seek' );
	const elapsed = root.querySelector( '.soli-audio__elapsed' );
	const total = root.querySelector( '.soli-audio__total' );
	const error = root.querySelector( '.soli-audio__error' );
	if ( ! audio || ! toggle || ! seek ) {
		return;
	}

	const { labelPlay, labelPause, labelTime } = root.dataset;
	let dragging = false;

	const showPosition = ( time ) => {
		const duration = audio.duration;
		elapsed.textContent = formatTime( time );
		seek.value = String( Math.floor( time ) );
		seek.setAttribute(
			'aria-valuetext',
			labelTime.replace( '%1$s', formatTime( time ) ).replace( '%2$s', formatTime( duration ) )
		);
		const percent = Number.isFinite( duration ) && duration > 0 ? ( time / duration ) * 100 : 0;
		seek.style.setProperty( '--soli-audio-progress', `${ percent }%` );
	};

	const setPlaying = ( playing ) => {
		root.classList.toggle( 'is-playing', playing );
		toggle.setAttribute( 'aria-label', playing ? labelPause : labelPlay );
	};

	const setLoading = ( loading ) => {
		root.classList.toggle( 'is-loading', loading );
		toggle.setAttribute( 'aria-busy', loading ? 'true' : 'false' );
	};

	const onDuration = () => {
		if ( ! Number.isFinite( audio.duration ) ) {
			return;
		}
		seek.max = String( Math.floor( audio.duration ) );
		seek.disabled = false;
		total.textContent = formatTime( audio.duration );
		showPosition( audio.currentTime );
	};

	audio.controls = false;
	toggle.hidden = false;
	bar.hidden = false;
	root.classList.add( 'is-ready' );
	players.add( audio );

	toggle.addEventListener( 'click', () => {
		if ( audio.paused ) {
			setLoading( true );
			audio.play().catch( () => setLoading( false ) );
		} else {
			audio.pause();
		}
	} );

	seek.addEventListener( 'input', () => {
		dragging = true;
		showPosition( Number( seek.value ) );
	} );
	seek.addEventListener( 'change', () => {
		dragging = false;
		audio.currentTime = Number( seek.value );
	} );

	audio.addEventListener( 'play', () => {
		players.forEach( ( other ) => other !== audio && other.pause() );
		setPlaying( true );
	} );
	audio.addEventListener( 'playing', () => setLoading( false ) );
	audio.addEventListener( 'waiting', () => setLoading( true ) );
	audio.addEventListener( 'pause', () => {
		setPlaying( false );
		setLoading( false );
	} );
	audio.addEventListener( 'ended', () => setPlaying( false ) );
	audio.addEventListener( 'loadedmetadata', onDuration );
	audio.addEventListener( 'durationchange', onDuration );
	audio.addEventListener( 'timeupdate', () => ! dragging && showPosition( audio.currentTime ) );
	audio.addEventListener( 'error', () => {
		setPlaying( false );
		setLoading( false );
		root.classList.add( 'is-error' );
		toggle.disabled = true;
		seek.disabled = true;
		bar.hidden = true;
		error.hidden = false;
	} );

	// The metadata may already be in before this module ran.
	if ( audio.readyState >= 1 ) {
		onDuration();
	}
	if ( audio.error ) {
		audio.dispatchEvent( new Event( 'error' ) );
	}
};

document.querySelectorAll( '[data-soli-audio]' ).forEach( init );
