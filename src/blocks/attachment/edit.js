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

/**
 * The preview is rendered by render.php, so editor and front end cannot drift.
 */
export default function Edit( { attributes, setAttributes } ) {
	const { id, url, title, label, buttonText } = attributes;
	const blockProps = useBlockProps();

	const onSelect = ( media ) => setAttributes( { id: media?.id ?? 0, url: '' } );

	if ( ! id && ! url ) {
		return (
			<div { ...blockProps }>
				<MediaPlaceholder
					icon="media-document"
					labels={ {
						title: __( 'Bijlage', 'soli-gutenberg-theme' ),
						instructions: __(
							'Kies of upload een bestand: pdf, afbeelding, audio, video of kantoorbestand.',
							'soli-gutenberg-theme'
						),
					} }
					onSelect={ onSelect }
				/>
			</div>
		);
	}

	return (
		<>
			<BlockControls group="other">
				<MediaReplaceFlow
					mediaId={ id }
					onSelect={ onSelect }
					name={ __( 'Vervangen', 'soli-gutenberg-theme' ) }
				/>
			</BlockControls>
			<InspectorControls>
				<PanelBody title={ __( 'Teksten', 'soli-gutenberg-theme' ) }>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Titel', 'soli-gutenberg-theme' ) }
						help={ __( 'Leeg laten voor de titel uit de mediabibliotheek.', 'soli-gutenberg-theme' ) }
						value={ title }
						onChange={ ( value ) => setAttributes( { title: value } ) }
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Label', 'soli-gutenberg-theme' ) }
						help={ __( 'Leeg laten voor het bestandstype, zoals Document of Afbeelding.', 'soli-gutenberg-theme' ) }
						value={ label }
						onChange={ ( value ) => setAttributes( { label: value } ) }
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Knoptekst', 'soli-gutenberg-theme' ) }
						placeholder={ __( 'Downloaden', 'soli-gutenberg-theme' ) }
						value={ buttonText }
						onChange={ ( value ) => setAttributes( { buttonText: value } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<Disabled>
					<ServerSideRender
						block="soli/attachment"
						attributes={ { id, url, title, label, buttonText } }
					/>
				</Disabled>
			</div>
		</>
	);
}
