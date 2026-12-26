<?php
/**
 * Appearance → Soli setup: run the site initializer from wp-admin.
 *
 * Exists so the page structure can be installed on a real host (dev.soli.nl,
 * production) where bin/setup.sh (which drives the local wp-env containers)
 * cannot reach.
 *
 * @package Soli_Gutenberg_Theme
 * @since 0.1.0
 */

namespace Soli\GutenbergTheme;

defined( 'ABSPATH' ) || exit;

/**
 * Admin screen for initializing site content.
 *
 * @since 0.1.0
 */
final class Setup_Screen {

	/**
	 * Menu/page slug.
	 */
	private const SLUG = 'soli-setup';

	/**
	 * Capability required to run the initializer.
	 */
	private const CAPABILITY = 'edit_theme_options';

	/**
	 * Hook the screen into wp-admin.
	 *
	 * @return void
	 */
	public static function register(): void {
		add_action( 'admin_menu', array( self::class, 'add_page' ) );
	}

	/**
	 * Register the Appearance submenu entry.
	 *
	 * @return void
	 */
	public static function add_page(): void {
		add_theme_page(
			__( 'Soli setup', 'soli-gutenberg-theme' ),
			__( 'Soli setup', 'soli-gutenberg-theme' ),
			self::CAPABILITY,
			self::SLUG,
			array( self::class, 'render' )
		);
	}

	/**
	 * Render the screen and handle submissions.
	 *
	 * @return void
	 */
	public static function render(): void {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'Je hebt geen rechten om deze pagina te openen.', 'soli-gutenberg-theme' ) );
		}

		$report = null;

		if ( isset( $_POST['soli_action'] ) ) {
			check_admin_referer( 'soli_setup' );

			$action = sanitize_key( wp_unslash( $_POST['soli_action'] ) );

			if ( 'pages' === $action ) {
				$report = Site_Initializer::init_pages();
			} elseif ( 'demo' === $action ) {
				$report = Site_Initializer::seed_demo_content();
			} elseif ( 'menu' === $action ) {
				$report = Main_Menu::install();
			} elseif ( 'taken' === $action ) {
				$report = Taken_Installer::install();
			} elseif ( 'faqs' === $action ) {
				$report = Faq_Installer::install();
			} elseif ( 'overwrite' === $action ) {
				$report = self::overwrite();
			}
		}

		$changed = Site_Initializer::changed_items();

		$total    = count( Content_Manifest::pages() ) + count( Content_Manifest::groups() ) + 1;
		$existing = self::count_existing_pages();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Soli setup', 'soli-gutenberg-theme' ); ?></h1>

			<p>
				<?php
				printf(
					/* translators: 1: number of pages present, 2: total pages in the manifest. */
					esc_html__( '%1$d van de %2$d pagina\'s uit het thema bestaat al.', 'soli-gutenberg-theme' ),
					(int) $existing,
					(int) $total
				);
				?>
			</p>

			<?php if ( is_array( $report ) ) : ?>
				<?php self::render_report( $report ); ?>
			<?php endif; ?>

			<div class="card">
				<h2><?php esc_html_e( 'Paginastructuur', 'soli-gutenberg-theme' ); ?></h2>
				<p>
					<?php esc_html_e( 'Maakt alle pagina\'s aan met de juiste hiërarchie, paginasjablonen en startinhoud uit de thema-patronen, en zet de voorpagina en berichtenpagina goed. Bestaande pagina\'s worden overgeslagen. Herhaald uitvoeren is veilig en overschrijft niets.', 'soli-gutenberg-theme' ); ?>
				</p>
				<form method="post">
					<?php wp_nonce_field( 'soli_setup' ); ?>
					<input type="hidden" name="soli_action" value="pages" />
					<?php submit_button( __( 'Paginastructuur aanmaken', 'soli-gutenberg-theme' ), 'primary', 'submit', false ); ?>
				</form>
			</div>

			<div class="card soli-setup-overwrite">
				<h2><?php esc_html_e( 'Pagina\'s terugzetten naar het thema', 'soli-gutenberg-theme' ); ?></h2>
				<?php if ( empty( $changed ) ) : ?>
					<p><?php esc_html_e( 'Alle pagina\'s en berichten uit het thema komen overeen met de themaversie.', 'soli-gutenberg-theme' ); ?></p>
				<?php else : ?>
					<p>
						<?php esc_html_e( 'Deze pagina\'s en berichten wijken af van de versie in het thema, bijvoorbeeld omdat iemand ze in de editor heeft aangepast of omdat het thema nieuwere inhoud heeft.', 'soli-gutenberg-theme' ); ?>
					</p>
					<div class="notice notice-warning inline">
						<p>
							<strong><?php esc_html_e( 'Let op:', 'soli-gutenberg-theme' ); ?></strong>
							<?php esc_html_e( 'de aangevinkte items krijgen de inhoud, titel, bovenliggende pagina en het sjabloon uit het thema. Wijzigingen die in de editor zijn gemaakt verdwijnen van de site. De huidige versie blijft als revisie bewaard, zodat je die in de editor kunt terugzetten. Adres, kinderpagina\'s en menulinks blijven gewoon werken.', 'soli-gutenberg-theme' ); ?>
						</p>
					</div>
					<form method="post">
						<?php wp_nonce_field( 'soli_setup' ); ?>
						<input type="hidden" name="soli_action" value="overwrite" />
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Te vervangen items', 'soli-gutenberg-theme' ); ?></legend>
							<?php foreach ( $changed as $key => $post_id ) : ?>
								<p>
									<label>
										<input type="checkbox" name="soli_overwrite[]" value="<?php echo esc_attr( $key ); ?>" />
										<?php echo esc_html( get_the_title( $post_id ) ); ?>
										<code><?php echo esc_html( $key ); ?></code>
									</label>
									<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'bekijken', 'soli-gutenberg-theme' ); ?></a>
								</p>
							<?php endforeach; ?>
						</fieldset>
						<p>
							<label>
								<input type="checkbox" name="soli_overwrite_confirm" value="1" required />
								<?php esc_html_e( 'Ik begrijp dat de aangevinkte items worden overschreven.', 'soli-gutenberg-theme' ); ?>
							</label>
						</p>
						<?php submit_button( __( 'Aangevinkte items vervangen', 'soli-gutenberg-theme' ), 'delete', 'submit', false ); ?>
					</form>
				<?php endif; ?>
			</div>

			<div class="card">
				<h2><?php esc_html_e( 'Hoofdmenu', 'soli-gutenberg-theme' ); ?></h2>
				<p>
					<?php esc_html_e( 'Zet het hoofdmenu van soli.nl neer, met megapanelen onder "Orkesten en groepen" en "Vereniging", en laat de header dat menu gebruiken. Draai eerst Paginastructuur: het menu linkt naar die pagina\'s. Overschrijft een eerder geïnstalleerd hoofdmenu (de vorige versie blijft als revisie bewaard) en vervangt de navigatie in een aangepaste header. Vereist de plugin wp-soli-menu-blocks-plugin.', 'soli-gutenberg-theme' ); ?>
				</p>
				<form method="post">
					<?php wp_nonce_field( 'soli_setup' ); ?>
					<input type="hidden" name="soli_action" value="menu" />
					<?php submit_button( __( 'Hoofdmenu installeren', 'soli-gutenberg-theme' ), 'secondary', 'submit', false ); ?>
				</form>
			</div>

			<div class="card">
				<h2><?php esc_html_e( 'Vrijwilligerstaken', 'soli-gutenberg-theme' ); ?></h2>
				<p>
					<?php
					printf(
						/* translators: %d: number of taken. */
						esc_html__( 'Maakt %d vrijwilligerstaken aan en publiceert ze, van schoonmaakteam tot penningmeester. Ze zijn alleen zichtbaar voor ingelogde leden. Een taak met dezelfde naam of slug wordt overgeslagen, dus herhaald uitvoeren maakt niets dubbel. Vereist de plugin wp-soli-taken-plugin.', 'soli-gutenberg-theme' ),
						count( Taken_Installer::taken() )
					);
					?>
				</p>
				<form method="post">
					<?php wp_nonce_field( 'soli_setup' ); ?>
					<input type="hidden" name="soli_action" value="taken" />
					<?php submit_button( __( 'Taken aanmaken', 'soli-gutenberg-theme' ), 'secondary', 'submit', false ); ?>
				</form>
			</div>

			<div class="card">
				<h2><?php esc_html_e( 'Veelgestelde vragen', 'soli-gutenberg-theme' ); ?></h2>
				<p>
					<?php
					$soli_faq_data = Faq_Installer::data();
					printf(
						/* translators: 1: number of FAQs, 2: number of topics. */
						esc_html__( 'Publiceert %1$d veelgestelde vragen, verdeeld over %2$d onderwerpen, van lid worden tot het vijfjarenplan. Vragen die alleen voor leden zijn, blijven onzichtbaar voor bezoekers die niet zijn ingelogd. Een vraag met dezelfde titel of slug wordt overgeslagen en een bestaand onderwerp houdt zijn naam, dus herhaald uitvoeren maakt niets dubbel. Vereist de plugin wp-soli-faq-plugin.', 'soli-gutenberg-theme' ),
						count( $soli_faq_data['faqs'] ),
						count( $soli_faq_data['topics'] )
					);
					?>
				</p>
				<form method="post">
					<?php wp_nonce_field( 'soli_setup' ); ?>
					<input type="hidden" name="soli_action" value="faqs" />
					<?php submit_button( __( 'Veelgestelde vragen aanmaken', 'soli-gutenberg-theme' ), 'secondary', 'submit', false ); ?>
				</form>
			</div>

			<div class="card">
				<h2><?php esc_html_e( 'Demo-inhoud', 'soli-gutenberg-theme' ); ?></h2>
				<p>
					<?php esc_html_e( 'Alleen voor ontwikkel- en testomgevingen: zet demofoto\'s op de groepspagina\'s en voegt de nieuwsberichten uit de mockup toe. Verwijdert ook het standaard "Hallo wereld!"-bericht van WordPress. Gebruik dit niet op de productiesite.', 'soli-gutenberg-theme' ); ?>
				</p>
				<form method="post">
					<?php wp_nonce_field( 'soli_setup' ); ?>
					<input type="hidden" name="soli_action" value="demo" />
					<?php submit_button( __( 'Demo-inhoud toevoegen', 'soli-gutenberg-theme' ), 'secondary', 'submit', false ); ?>
				</form>
			</div>
		</div>
		<?php
	}

	/**
	 * Handle the overwrite form: only items that still differ are touched.
	 *
	 * Called after check_admin_referer() in render().
	 *
	 * @return array{created: string[], skipped: string[], overwritten?: string[], warnings?: string[]} Run report.
	 */
	private static function overwrite(): array {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- verified in render().
		if ( empty( $_POST['soli_overwrite_confirm'] ) ) {
			return array(
				'created'  => array(),
				'skipped'  => array(),
				'warnings' => array( __( 'Niets vervangen: vink eerst aan dat je begrijpt dat de items worden overschreven.', 'soli-gutenberg-theme' ) ),
			);
		}

		$asked = isset( $_POST['soli_overwrite'] ) && is_array( $_POST['soli_overwrite'] )
			? array_map( 'sanitize_key', wp_unslash( $_POST['soli_overwrite'] ) )
			: array();
		// phpcs:enable

		$keys = array_values( array_intersect( array_keys( Site_Initializer::changed_items() ), $asked ) );
		if ( empty( $keys ) ) {
			return array(
				'created'  => array(),
				'skipped'  => array(),
				'warnings' => array( __( 'Niets vervangen: er was geen afwijkend item aangevinkt.', 'soli-gutenberg-theme' ) ),
			);
		}

		return Site_Initializer::init_pages( $keys );
	}

	/**
	 * Print the result of a run.
	 *
	 * @param array{created: string[], skipped: string[]} $report Run report.
	 * @return void
	 */
	private static function render_report( array $report ): void {
		if ( ! empty( $report['warnings'] ) ) :
			?>
			<div class="notice notice-warning">
				<?php foreach ( $report['warnings'] as $warning ) : ?>
					<p><?php echo esc_html( $warning ); ?></p>
				<?php endforeach; ?>
			</div>
			<?php
		endif;
		if ( empty( $report['created'] ) && empty( $report['skipped'] ) ) {
			return;
		}
		?>
		<div class="notice notice-success">
			<?php if ( ! empty( $report['overwritten'] ) ) : ?>
				<p>
					<?php
					printf(
						/* translators: %s: comma-separated list of replaced items. */
						esc_html__( 'Vervangen door de themaversie: %s', 'soli-gutenberg-theme' ),
						esc_html( implode( ', ', $report['overwritten'] ) )
					);
					?>
				</p>
			<?php endif; ?>
			<p>
				<?php
				printf(
					/* translators: 1: number created, 2: number skipped. */
					esc_html__( 'Klaar: %1$d aangemaakt, %2$d overgeslagen (bestond al).', 'soli-gutenberg-theme' ),
					count( $report['created'] ),
					count( $report['skipped'] )
				);
				?>
			</p>
			<?php if ( ! empty( $report['created'] ) ) : ?>
				<p><?php echo esc_html( implode( ', ', $report['created'] ) ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * How many manifest pages already exist.
	 *
	 * @return int Count.
	 */
	private static function count_existing_pages(): int {
		$slugs = array( 'home' );

		foreach ( Content_Manifest::pages() as $page ) {
			$slugs[] = $page['slug'];
		}
		foreach ( Content_Manifest::groups() as $group ) {
			$slugs[] = $group['slug'];
		}

		$found = get_posts(
			array(
				'post_type'        => 'page',
				'post_status'      => 'any',
				'post_name__in'    => $slugs,
				'numberposts'      => count( $slugs ),
				'fields'           => 'ids',
				'suppress_filters' => false,
			)
		);

		// Pages sharing a slug elsewhere on the site would push this past the total.
		return min( count( $found ), count( $slugs ) );
	}
}
