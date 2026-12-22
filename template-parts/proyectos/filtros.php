<?php defined( 'ABSPATH' ) || exit; ?>
<div data-px="filtros" data-filtros class="mt-12 flex flex-wrap items-center gap-2.5" role="tablist" aria-label="<?php esc_attr_e( 'Filtrar por', 'reffki' ); ?>">
	<?php foreach ( reffki_proyectos_filtros() as $clave => $rotulo ) : $activo = 'todos' === $clave; ?>
		<button type="button" role="tab" aria-selected="<?php echo $activo ? 'true' : 'false'; ?>" data-filtro="<?php echo esc_attr( $clave ); ?>" class="h-11 rounded-full border px-5 text-[15px] font-semibold transition <?php echo $activo ? 'border-[var(--block)] bg-[var(--block)] text-[var(--on-block)]' : 'border-[var(--ink-muted)]/50 text-[var(--ink)] hover:border-[var(--ink)]'; ?>"><?php echo esc_html( $rotulo ); ?></button>
	<?php endforeach; ?>
</div>
