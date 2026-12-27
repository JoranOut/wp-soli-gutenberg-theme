import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	InspectorControls,
	BlockControls,
	MediaPlaceholder,
	MediaReplaceFlow,
} from '@wordpress/block-editor';
import { PanelBody, TextControl, Disabled } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

const ALLOWED_TYPES = [ 'audio' ];

/**
 * The preview is rendered by render.php, so editor and front end cannot drift.
 */
export default function Edit( { attributes, setAttributes } ) {
	const { id, url, title, caption } = attributes;
	const blockProps = useBlockProps();

	const onSelect = ( media ) => setAttributes( { id: media?.id ?? 0, url: '' } );
	const onSelectURL = ( value ) => setAttributes( { id: 0, url: value } );

	if ( ! id && ! url ) {
		return (
			<div { ...blockProps }>
				<MediaPlaceholder
					icon="format-audio"
					labels={ {
						title: __( 'Audiospeler', 'soli-gutenberg-theme' ),
						instructions: __(
							'Kies of upload een opname, of plak de link naar een mp3.',
							'soli-gutenberg-theme'
						),
					} }
					allowedTypes={ ALLOWED_TYPES }
					accept="audio/*"
					onSelect={ onSelect }
					onSelectURL={ onSelectURL }
				/>
			</div>
		);
	}

	return (
		<>
			<BlockControls group="other">
				<MediaReplaceFlow
					mediaId={ id }
					mediaURL={ url }
					allowedTypes={ ALLOWED_TYPES }
					accept="audio/*"
					onSelect={ onSelect }
					onSelectURL={ onSelectURL }
					name={ __( 'Vervangen', 'soli-gutenberg-theme' ) }
				/>
			</BlockControls>
			<InspectorControls>
				<PanelBody title={ __( 'Teksten', 'soli-gutenberg-theme' ) }>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Titel', 'soli-gutenberg-theme' ) }
						help={ __(
							'Leeg laten voor de titel uit de mediabibliotheek of de bestandsnaam.',
							'soli-gutenberg-theme'
						) }
						value={ title }
						onChange={ ( value ) => setAttributes( { title: value } ) }
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Onderschrift', 'soli-gutenberg-theme' ) }
						help={ __( 'Bijvoorbeeld waar en wanneer het is opgenomen.', 'soli-gutenberg-theme' ) }
						value={ caption }
						onChange={ ( value ) => setAttributes( { caption: value } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<Disabled>
					<ServerSideRender block="soli/audio" attributes={ { id, url, title, caption } } />
				</Disabled>
			</div>
		</>
	);
}
