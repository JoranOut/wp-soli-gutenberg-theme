import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	useInnerBlocksProps,
	InspectorControls,
} from '@wordpress/block-editor';
import { PanelBody, RadioControl } from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {
	const isGuests = attributes.mode === 'guests';
	const blockProps = useBlockProps( {
		className: isGuests ? 'is-mode-guests' : 'is-mode-members',
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'wp-block-soli-members-only__inner' },
		{ template: [ [ 'core/paragraph' ] ] }
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Zichtbaarheid', 'soli-gutenberg-theme' ) }>
					<RadioControl
						label={ __( 'Toon de inhoud aan', 'soli-gutenberg-theme' ) }
						selected={ attributes.mode }
						options={ [
							{
								label: __( 'Ingelogde leden', 'soli-gutenberg-theme' ),
								value: 'members',
							},
							{
								label: __(
									'Bezoekers die niet zijn ingelogd',
									'soli-gutenberg-theme'
								),
								value: 'guests',
							},
						] }
						onChange={ ( mode ) => setAttributes( { mode } ) }
						help={
							isGuests
								? __(
										'Gebruik {login_url} als linkadres om naar de inlogpagina te verwijzen; na het inloggen komt de bezoeker terug op deze pagina.',
										'soli-gutenberg-theme'
								  )
								: __(
										'Bezoekers die niet zijn ingelogd krijgen deze inhoud niet te zien, ook niet in de broncode.',
										'soli-gutenberg-theme'
								  )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<span className="wp-block-soli-members-only__label">
					{ isGuests
						? __(
								'Alleen zichtbaar voor bezoekers die niet zijn ingelogd',
								'soli-gutenberg-theme'
						  )
						: __(
								'Alleen zichtbaar voor ingelogde leden',
								'soli-gutenberg-theme'
						  ) }
				</span>
				<div { ...innerBlocksProps } />
			</div>
		</>
	);
}
