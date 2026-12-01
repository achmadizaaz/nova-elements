<?php
/**
 * Breadcrumbs. The last crumb without a URL is the current page.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_schema = $view['schema'];
$nova_last = count( $view['trail'] ) - 1;
?>
<nav class="nova-widget nova-nav nova-nav--<?php echo esc_attr( $kind . ' nova-nav--' . $preset ); ?>" aria-label="<?php esc_attr_e( 'Breadcrumb', 'nova-elements' ); ?>">
	<ol class="nova-nav__crumbs"<?php echo $nova_schema ? ' itemscope itemtype="https://schema.org/BreadcrumbList"' : ''; ?>>
		<?php foreach ( $view['trail'] as $nova_index => list( $nova_label, $nova_url ) ) : ?>
			<li class="nova-nav__crumb"<?php echo $nova_schema ? ' itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"' : ''; ?>>
				<?php if ( '' !== $nova_url ) : ?>
					<a href="<?php echo esc_url( $nova_url ); ?>"<?php echo $nova_schema ? ' itemprop="item"' : ''; ?>><span<?php echo $nova_schema ? ' itemprop="name"' : ''; ?>><?php echo esc_html( $nova_label ); ?></span></a>
				<?php else : ?>
					<span<?php echo $nova_index === $nova_last ? ' aria-current="page"' : ''; ?><?php echo $nova_schema ? ' itemprop="name"' : ''; ?>><?php echo esc_html( $nova_label ); ?></span>
				<?php endif; ?>
				<?php if ( $nova_schema ) : ?>
					<meta itemprop="position" content="<?php echo esc_attr( (string) ( $nova_index + 1 ) ); ?>">
				<?php endif; ?>
				<?php if ( $nova_index < $nova_last ) : ?>
					<span class="nova-nav__separator" aria-hidden="true"><?php echo esc_html( $view['separator'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
