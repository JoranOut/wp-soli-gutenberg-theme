#!/usr/bin/env node
/**
 * Writes faq-controle.html: the check sheet (bin/faq-sheet.html) with
 * content/faqs/faqs-bron.json baked in. It downloads a corrected faqs-bron.json.
 */
import { createHash } from 'node:crypto';
import { readFileSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = join( dirname( fileURLToPath( import.meta.url ) ), '..' );
const data = readFileSync( join( root, 'content/faqs/faqs-bron.json' ), 'utf8' );
const json = JSON.stringify( JSON.parse( data ) ).replace( /</g, '\\u003c' ).replace( /\u2028|\u2029/g, '' );
const html = readFileSync( join( root, 'bin/faq-sheet.html' ), 'utf8' ).replace( '/*DATA*/null', () => json )
	.replace( '/*VERSION*/', createHash( 'sha1' ).update( json ).digest( 'hex' ).slice( 0, 12 ) );
const out = join( root, 'faq-controle.html' );

writeFileSync( out, html );
console.log( `Check sheet → ${ out }` );
