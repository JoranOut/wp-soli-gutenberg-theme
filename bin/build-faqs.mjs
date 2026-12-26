#!/usr/bin/env node
/**
 * Builds content/faqs/faqs.json from content/faqs/faqs-bron.json: the topics and
 * the block markup of every FAQ, read by Faq_Installer (Soli setup, wp soli init-faqs).
 * Edit the bron file by hand or with the check sheet (npm run faq:sheet).
 *
 * Usage: node bin/build-faqs.mjs
 */
import { readFileSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = join( dirname( fileURLToPath( import.meta.url ) ), '..' );
const out = join( root, 'content/faqs/faqs.json' );
const { topics, faqs } = JSON.parse( readFileSync( join( root, 'content/faqs/faqs-bron.json' ), 'utf8' ) );

// Internal links that must exist in the content manifest; catches typos.
const knownPaths = new Set( [
	'/', '/agenda/', '/contact/', '/veelgestelde-vragen/', '/privacy/', '/steun/', '/word-lid/', '/nieuws/', '/mijn-pagina/',
	'/vereniging/', '/vereniging/bestuur/', '/vereniging/eregalerij/', '/vereniging/muziekcentrum/',
	'/vereniging/instrumenten/', '/vereniging/jat/', '/vereniging/lidmaatschap/',
	'/vereniging/lidmaatschap/automatische-incasso/', '/vereniging/muzieklessen/',
	'/vereniging/muziek-op-schoot/', '/vereniging/pr-en-boekingen/', '/vereniging/vrienden-van-soli/',
	'/vereniging/in-veilige-handen/', '/vereniging/in-veilige-handen/omgangsregels/',
	'/vereniging/in-veilige-handen/meldprotocol/', '/vereniging/leden/',
	'/vereniging/overig/project-meer-muziek-in-de-klas/',
	'/orkesten-en-groepen/', '/orkesten-en-groepen/vacatures/', '/orkesten-en-groepen/orkesten/',
	'/orkesten-en-groepen/ensembles/', '/orkesten-en-groepen/opleidingsgroepen-2/',
	'/orkesten-en-groepen/overig/young-soli/',
	...[
		'harmonie-orkest', 'klein-orkest', 'bigband', 'slagwerkgroep', 'oud-goud', 'funband', 'marsorkest',
		'kerstensembles', 'pietenband', 'blokfluitklas', 'slagwerkklas', 'opstapklas',
		'volwassenen-opstapklas', 'samenspelklas', 'opleidingsorkest', 'stil-orkest', 'twirlteam',
	].map( ( slug ) => `/orkesten-en-groepen/${ slug }/` ),
] );

const esc = ( s ) => String( s ).replace( /&/g, '&amp;' ).replace( /</g, '&lt;' ).replace( />/g, '&gt;' ).replace( /"/g, '&quot;' );

const paragraph = ( html ) => `<!-- wp:paragraph -->\n<p>${ html }</p>\n<!-- /wp:paragraph -->`;

const list = ( items ) => '<!-- wp:list -->\n<ul class="wp-block-list">'
	+ items.map( ( item ) => `<!-- wp:list-item -->\n<li>${ item }</li>\n<!-- /wp:list-item -->` ).join( '' )
	+ '</ul>\n<!-- /wp:list -->';

const source = ( text ) => '<!-- wp:paragraph {"className":"soli-faq-source","fontSize":"small"} -->\n'
	+ `<p class="soli-faq-source has-small-font-size"><em>Vastgelegd in: ${ text }</em></p>\n<!-- /wp:paragraph -->`;

const buttons = ( ctas ) => '<!-- wp:buttons -->\n<div class="wp-block-buttons">'
	+ ctas.map( ( cta, i ) => {
		const outline = i > 0;
		const href = cta.mail
			? `mailto:${ cta.mail }@soli.nl?subject=${ encodeURIComponent( cta.subject ) }`
				+ ( cta.body ? `&body=${ encodeURIComponent( cta.body ) }` : '' )
			: cta.href;
		return ( outline ? '<!-- wp:button {"className":"is-style-outline"} -->\n<div class="wp-block-button is-style-outline">' : '<!-- wp:button -->\n<div class="wp-block-button">' )
			+ `<a class="wp-block-button__link wp-element-button" href="${ esc( href ) }">${ cta.label }</a></div>\n<!-- /wp:button -->`;
	} ).join( '\n\n' )
	+ '</div>\n<!-- /wp:buttons -->';

const checkLinks = ( html, question ) => {
	for ( const [ , href ] of html.matchAll( /href="([^"]+)"/g ) ) {
		if ( href.startsWith( '/' ) && ! knownPaths.has( href.split( '#' )[ 0 ] ) ) {
			throw new Error( `Unknown internal link ${ href } in "${ question }"` );
		}
	}
};

const content = ( faq ) => {
	const blocks = faq.a.map( ( part ) => ( typeof part === 'string' ? paragraph( part ) : list( part.list ) ) );
	if ( faq.cta?.length ) {
		blocks.push( buttons( faq.cta ) );
	}
	if ( faq.bron ) {
		blocks.push( source( faq.bron ) );
	}
	const html = blocks.join( '\n\n' );
	checkLinks( html, faq.q );
	return html;
};

const topicSlugs = new Set( topics.map( ( t ) => t.slug ) );
const seen = new Set();

const items = faqs.map( ( faq, i ) => {
	for ( const key of [ 'slug', 'q', 'a', 'topics' ] ) {
		if ( ! faq[ key ] || ( Array.isArray( faq[ key ] ) && ! faq[ key ].length ) ) {
			throw new Error( `FAQ ${ i } ("${ faq.q }") misses ${ key }` );
		}
	}
	const { slug } = faq;
	if ( ! /^[a-z0-9]+(-[a-z0-9]+)*$/.test( slug ) ) {
		throw new Error( `Bad slug ${ slug }` );
	}
	if ( seen.has( slug ) ) {
		throw new Error( `Duplicate slug ${ slug }` );
	}
	seen.add( slug );
	for ( const t of faq.topics ) {
		if ( ! topicSlugs.has( t ) ) {
			throw new Error( `Unknown topic ${ t } in "${ faq.q }"` );
		}
	}

	return {
		slug,
		title: faq.q,
		content: content( faq ),
		topics: faq.topics,
		public: Boolean( faq.public ),
	};
} );

writeFileSync( out, JSON.stringify( { topics, faqs: items }, null, '\t' ) + '\n' );
const publicCount = items.filter( ( f ) => f.public ).length;
console.log( `${ items.length } FAQs (${ publicCount } public, ${ items.length - publicCount } members-only), ${ topics.length } topics → ${ out }` );
