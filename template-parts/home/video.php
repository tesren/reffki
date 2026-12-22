<?php
/** Sección del video de Inicio: marco 16:9 con controles propios. El archivo se elige en el administrador (inc/campos.php). */
defined( 'ABSPATH' ) || exit;
$video = reffki_video_inicio();
$icono = fn ( string $trazos ) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $trazos . '</svg>';
$boton = fn ( string $etiqueta, string $accion, string $trazos ) => sprintf( '<button type="button" class="rk-vp-b" data-accion="%s" aria-label="%s">%s</button>', esc_attr( $accion ), esc_attr( $etiqueta ), $icono( $trazos ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- $trazos y $icono son marcado propio.
?>
<section aria-label="<?php esc_attr_e( 'Ver reel completo', 'reffki' ); ?>">
	<div class="rk-rs-st">
		<p class="rk-rs-l"><?php esc_html_e( 'Creamos historias audiovisuales', 'reffki' ); ?></p>
		<div class="rk-rs-f sc" tabindex="0" data-reproductor>
			<video src="<?php echo esc_url( $video['src'] ); ?>"<?php echo $video['poster'] ? ' poster="' . esc_url( $video['poster'] ) . '"' : ''; ?> muted loop playsinline preload="none" controls></video>
			<div class="rk-vp-c" data-centro hidden>
				<button type="button" data-accion="reproducir" aria-label="<?php esc_attr_e( 'Reproducir', 'reffki' ); ?>"><?php echo $icono( '<polygon points="6 3 20 12 6 21 6 3"/>' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			</div>
			<div class="rk-vp-ui" data-controles hidden>
				<div class="rk-vp-in">
					<div class="rk-vp-row">
						<span class="rk-vp-t" data-tiempo>0:00</span>
						<div class="rk-vp-p"><input type="range" class="rk-vp-r" min="0" max="0" step="0.01" value="0" aria-label="<?php esc_attr_e( 'Línea de tiempo', 'reffki' ); ?>" data-linea></div>
						<span class="rk-vp-t" data-duracion>0:00</span>
					</div>
					<div class="rk-vp-row rk-vp-sp">
						<div class="rk-vp-g">
							<?php
							echo $boton( __( 'Retroceder 10 segundos', 'reffki' ), 'atras', '<polygon points="19 20 9 12 19 4 19 20"/><line x1="5" y1="19" x2="5" y2="5"/>' ); // phpcs:ignore WordPress.Security.EscapeOutput
							echo $boton( __( 'Reproducir', 'reffki' ), 'reproducir', '<polygon points="6 3 20 12 6 21 6 3"/>' ); // phpcs:ignore WordPress.Security.EscapeOutput
							echo $boton( __( 'Adelantar 10 segundos', 'reffki' ), 'adelante', '<polygon points="5 4 15 12 5 20 5 4"/><line x1="19" y1="5" x2="19" y2="19"/>' ); // phpcs:ignore WordPress.Security.EscapeOutput
							?>
							<div class="rk-vp-g rk-vp-v">
								<?php echo $boton( __( 'Activar sonido', 'reffki' ), 'sonido', '<polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><line x1="22" y1="9" x2="16" y2="15"/><line x1="16" y1="9" x2="22" y2="15"/>' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<div class="rk-vp-vw"><input type="range" class="rk-vp-r" min="0" max="1" step="0.1" value="0" aria-label="<?php esc_attr_e( 'Volumen', 'reffki' ); ?>" data-volumen></div>
							</div>
						</div>
						<div class="rk-vp-g">
							<?php echo $boton( __( 'Pantalla completa', 'reffki' ), 'pantalla', '<path d="M8 3H5a2 2 0 0 0-2 2v3"/><path d="M21 8V5a2 2 0 0 0-2-2h-3"/><path d="M3 16v3a2 2 0 0 0 2 2h3"/><path d="M16 21h3a2 2 0 0 0 2-2v-3"/>' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</div>
					</div>
				</div>
			</div>
		</div>
		<p class="rk-rs-l"><?php esc_html_e( 'que conectan y generan valor.', 'reffki' ); ?></p>
	</div>
</section>
