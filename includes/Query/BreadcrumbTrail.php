<?php

namespace NovaElements\Query;

defined( 'ABSPATH' ) || exit;

/**
 * Builds a breadcrumb trail for the current request from public WordPress data.
 * Each crumb is [ label, url ]; the last crumb is the current location and has no URL.
 */
final class BreadcrumbTrail {
	public static function build( string $home_label, ?\WP_Post $fallback = null ): array {
		$trail = array( array( $home_label, home_url( '/' ) ) );
		if ( is_front_page() ) {
			return array( array( $home_label, '' ) );
		}

		$object = get_queried_object();
		if ( ! $object instanceof \WP_Post && ! $object instanceof \WP_Term && ! $object instanceof \WP_Post_Type && ! $object instanceof \WP_User && $fallback ) {
			// Elementor editor previews render outside the page's main query.
			$object = $fallback;
		}

		if ( is_home() && $object instanceof \WP_Post ) {
			$trail[] = array( get_the_title( $object ), '' );
		} elseif ( $object instanceof \WP_Post ) {
			$trail = array_merge( $trail, self::post_parents( $object ) );
			$trail[] = array( get_the_title( $object ), '' );
		} elseif ( $object instanceof \WP_Term ) {
			$trail = array_merge( $trail, self::term_ancestors( $object ) );
			$trail[] = array( $object->name, '' );
		} elseif ( $object instanceof \WP_Post_Type ) {
			$trail[] = array( $object->labels->name, '' );
		} elseif ( $object instanceof \WP_User ) {
			$trail[] = array( $object->display_name, '' );
		} elseif ( is_search() ) {
			/* translators: %s: search terms. */
			$trail[] = array( sprintf( __( 'Search results for “%s”', 'nova-elements' ), get_search_query( false ) ), '' );
		} elseif ( is_404() ) {
			$trail[] = array( __( 'Page not found', 'nova-elements' ), '' );
		} elseif ( is_date() ) {
			$trail[] = array( get_the_archive_title(), '' );
		}
		return array_map( static fn ( array $crumb ): array => array( wp_strip_all_tags( (string) $crumb[0] ), $crumb[1] ), $trail );
	}

	/** Links between home and a post: its archive or posts page, a primary category path, or page ancestors. */
	private static function post_parents( \WP_Post $post ): array {
		$crumbs = array();
		if ( 'page' === $post->post_type ) {
			foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor ) {
				if ( 'publish' === get_post_status( $ancestor ) ) {
					$crumbs[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
				}
			}
			return $crumbs;
		}
		if ( 'post' === $post->post_type ) {
			$posts_page = (int) get_option( 'page_for_posts' );
			if ( $posts_page > 0 && 'page' === get_option( 'show_on_front' ) ) {
				$crumbs[] = array( get_the_title( $posts_page ), get_permalink( $posts_page ) );
			}
			$categories = get_the_category( $post->ID );
			if ( $categories ) {
				usort( $categories, static fn ( \WP_Term $a, \WP_Term $b ): int => $a->term_id <=> $b->term_id );
				$crumbs = array_merge( $crumbs, self::term_ancestors( $categories[0] ) );
				$link = get_term_link( $categories[0] );
				$crumbs[] = array( $categories[0]->name, is_string( $link ) ? $link : '' );
			}
			return $crumbs;
		}
		$type = get_post_type_object( $post->post_type );
		$archive = $type && $type->has_archive ? get_post_type_archive_link( $post->post_type ) : false;
		if ( $archive ) {
			$crumbs[] = array( $type->labels->name, $archive );
		}
		return $crumbs;
	}

	private static function term_ancestors( \WP_Term $term ): array {
		$crumbs = array();
		foreach ( array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) ) as $ancestor ) {
			$parent = get_term( $ancestor, $term->taxonomy );
			$link = $parent instanceof \WP_Term ? get_term_link( $parent ) : '';
			if ( $parent instanceof \WP_Term && is_string( $link ) ) {
				$crumbs[] = array( $parent->name, $link );
			}
		}
		return $crumbs;
	}
}
