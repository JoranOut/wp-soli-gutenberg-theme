import { __, sprintf } from '@wordpress/i18n';
import {
	useBlockProps,
	useInnerBlocksProps,
	InspectorControls,
} from '@wordpress/block-editor';
import { PanelBody, RangeControl } from '@wordpress/components';

/**
 * The editor always shows the inner blocks; the per-post choice is made in render.php.
 */
export default function Edit( { attributes, setAttributes } ) {
	const { odds } = attributes;
	const blockProps = useBlockProps();
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		template: [ [ 'core/post-featured-image' ] ],
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Kans', 'soli-gutenberg-theme' ) }>
					<RangeControl
						label={ __( 'Toon bij 1 op de …', 'soli-gutenberg-theme' ) }
						value={ odds }
						onChange={ ( value ) => setAttributes( { odds: value } ) }
						min={ 1 }
						max={ 20 }
						help={ sprintf(
							/* translators: %d: N in "1 in N posts". */
							__(
								'Op de site verschijnt de inhoud bij gemiddeld 1 op de %d berichten, steeds bij dezelfde berichten. In de editor is hij altijd zichtbaar.',
								'soli-gutenberg-theme'
							),
							odds
						) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...innerBlocksProps } />
		</>
	);
}
