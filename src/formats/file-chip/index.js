/**
 * Format soli/file-chip: a link to a media-library file, styled as a pill with
 * the file type and size. Attachment_Info::refresh_chips() keeps the link, type
 * and size current on the front end.
 */
import { __ } from '@wordpress/i18n';
import {
	registerFormatType,
	applyFormat,
	insert,
	create,
	removeFormat,
} from '@wordpress/rich-text';
import { RichTextToolbarButton, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';

const name = 'soli/file-chip';

function sizeOf( media ) {
	const bytes = media.filesizeInBytes ?? media.media_details?.filesize ?? 0;
	if ( ! bytes ) {
		return '';
	}
	if ( bytes >= 1024 * 1024 ) {
		return `${ ( bytes / 1024 / 1024 ).toFixed( 1 ).replace( '.', ',' ) } MB`;
	}
	return `${ Math.max( 1, Math.round( bytes / 1024 ) ) } kB`;
}

function typeOf( media ) {
	const file = media.filename ?? media.url ?? media.source_url ?? '';
	const ext = file.split( '?' )[ 0 ].split( '.' ).pop();
	return ( ext || media.subtype || '' ).toUpperCase();
}

function Edit( { isActive, value, onChange } ) {
	const onSelect = ( media ) => {
		const format = {
			type: name,
			attributes: {
				url: media.url ?? media.source_url,
				id: String( media.id ),
				fileType: typeOf( media ),
				fileSize: sizeOf( media ),
			},
		};

		// Without a selection the file title becomes the chip text.
		if ( value.start === value.end ) {
			const text = media.title?.raw ?? media.title ?? media.filename ?? '';
			const chip = applyFormat( create( { text } ), format, 0, text.length );
			onChange( insert( value, chip ) );
			return;
		}
		onChange( applyFormat( value, format ) );
	};

	if ( isActive ) {
		return (
			<RichTextToolbarButton
				icon="media-document"
				title={ __( 'Bestandschip verwijderen', 'soli-gutenberg-theme' ) }
				onClick={ () => onChange( removeFormat( value, name ) ) }
				isActive
			/>
		);
	}

	return (
		<MediaUploadCheck>
			<MediaUpload
				onSelect={ onSelect }
				render={ ( { open } ) => (
					<RichTextToolbarButton
						icon="media-document"
						title={ __( 'Bestand als chip', 'soli-gutenberg-theme' ) }
						onClick={ open }
					/>
				) }
			/>
		</MediaUploadCheck>
	);
}

registerFormatType( name, {
	title: __( 'Bestand als chip', 'soli-gutenberg-theme' ),
	tagName: 'a',
	className: 'soli-file-chip',
	attributes: {
		url: 'href',
		id: 'data-id',
		fileType: 'data-type',
		fileSize: 'data-size',
	},
	edit: Edit,
} );
