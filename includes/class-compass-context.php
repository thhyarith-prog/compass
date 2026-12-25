<?php
/**
 * Works out what search engines should see for the current page (or any post): title,
 * description, canonical URL, robots rules and social card. Everything else reads from here.
 *
 * @package Compass
 */

defined( 'ABSPATH' ) || exit;

class Compass_Context {

	const META = array(
		'title'     => '_compass_title',
		'desc'      => '_compass_desc',
		'focus'     => '_compass_focus',
		'canonical' => '_compass_canonical',
		'noindex'   => '_compass_noindex',
		'nofollow'  => '_compass_nofollow',
		'og_title'  => '_compass_og_title',
		'og_desc'   => '_compass_og_desc',
		'og_image'  => '_compass_og_image',
		'score'     => '_compass_score',
	);

	/** @var array|null Resolved values for this request. */
	private static $cache;

	public static function post_meta( $post_id, $key ) {
		return (string) get_post_meta( $post_id, self::META[ $key ], true );
	}

	/* =========================================================== variables */

	/** Variables other SEO plugins use for the same thing (kept working after an import). */
	const ALIASES = array(
		'%currentyear%'      => '%year%',
		'%sitedesc%'         => '%tagline%',
		'%primary_category%' => '%category%',
		'%term_title%'       => '%term%',
		'%name%'             => '%author%',
		'%excerpt_only%'     => '%excerpt%',
	);

	/** Plain text, whitespace collapsed, cut at a word (or character, for Khmer) boundary. */
	public static function trim_text( $text, $max = 155 ) {
		return self::cut( self::plain( strip_shortcodes( (string) $text ) ), $max );
	}

	/** HTML → plain text. The result may contain "<" or "&": always escape it when printing. */
	private static function plain( $html ) {
		$text = html_entity_decode( wp_strip_all_tags( (string) $html, true ), ENT_QUOTES, 'UTF-8' );
		return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
	}

	/** Shorten plain text. */
	private static function cut( $text, $max ) {
		if ( mb_strlen( $text ) <= $max ) {
			return $text;
		}
		$cut   = mb_substr( $text, 0, $max );
		$space = mb_strrpos( $cut, ' ' );
		$cut   = false !== $space && $space > $max * 0.6 ? mb_substr( $cut, 0, $space ) : $cut;
		// Not rtrim(): it works on bytes, and the bytes of "–" also end some Khmer letters.
		return (string) preg_replace( '/[\s,.;:–-]+$/u', '', $cut ) . '…';
	}

	public static function excerpt( $post ) {
		$post = get_post( $post );
		if ( ! $post || '' !== (string) $post->post_password ) {
			return ''; // Never show what a password protects.
		}
		$text = '' !== trim( $post->post_excerpt ) ? $post->post_excerpt : $post->post_content;
		$text = preg_replace( '#<(script|style)\b.*?</\1>#is', '', (string) $text );
		return self::trim_text( excerpt_remove_blocks( (string) $text ) );
	}

	/** Replace %variables% in a template. Returns plain text: escape it when printing. */
	public static function replace( $template, array $ctx = array() ) {
		$post     = isset( $ctx['post'] ) ? get_post( $ctx['post'] ) : null;
		$term     = isset( $ctx['term'] ) ? $ctx['term'] : null;
		$paged    = max( (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
		$template = strtr( self::plain( $template ), self::ALIASES );
		$vars     = array(
			'%sitename%' => get_bloginfo( 'name' ),
			'%tagline%'  => get_bloginfo( 'description' ),
			'%sep%'      => Compass_Settings::get( 'sep' ),
			'%year%'     => wp_date( 'Y' ),
			'%title%'    => $post ? get_the_title( $post ) : ( isset( $ctx['title'] ) ? $ctx['title'] : '' ),
			'%posttype%' => $post ? (string) get_post_type_object( $post->post_type )->labels->singular_name : '',
			'%category%' => '',
			'%term%'     => $term ? $term->name : '',
			'%author%'   => isset( $ctx['author'] ) ? $ctx['author'] : ( $post ? get_the_author_meta( 'display_name', $post->post_author ) : '' ),
			'%search%'   => isset( $ctx['search'] ) ? $ctx['search'] : '',
			'%page%'     => $paged > 1 ? sprintf( /* translators: %d: page number */ __( 'Page %d', 'compass' ), $paged ) : '',
		);
		if ( $post && false !== strpos( $template, '%category%' ) ) {
			$cats = get_the_category( $post->ID );
			$vars['%category%'] = $cats ? $cats[0]->name : '';
		}
		$vars = array_map( array( __CLASS__, 'plain' ), $vars );
		// Already plain text: cleaning them again would cut "Children <5 years" at the "<".
		$vars['%excerpt%']          = $post ? self::excerpt( $post ) : '';
		$vars['%term_description%'] = $term ? self::trim_text( term_description( $term ) ) : '';
		$template                   = preg_replace_callback(
			'/%[a-z_]+%/',
			function ( $m ) use ( $vars ) {
				return isset( $vars[ $m[0] ] ) ? $m[0] : ''; // An unknown variable is never printed as is.
			},
			$template
		);
		$out = strtr( $template, $vars );
		// Tidy: drop separators left dangling by empty variables ("Title – " or " –  – ").
		$sep = preg_quote( Compass_Settings::get( 'sep' ), '/' );
		$out = preg_replace( '/(\s*' . $sep . '\s*){2,}/u', ' ' . Compass_Settings::get( 'sep' ) . ' ', $out );
		$out = preg_replace( '/^\s*' . $sep . '\s*|\s*' . $sep . '\s*$/u', '', $out );
		$out = trim( preg_replace( '/\s+/u', ' ', $out ) );
		// A page named like the site ("Acme – Acme"), or a tagline equal to the name: say it once.
		if ( '' !== $sep ) {
			$parts = preg_split( '/\s+' . $sep . '\s+/u', $out );
			if ( count( $parts ) > 1 ) {
				$seen = array();
				foreach ( $parts as $i => $part ) {
					$key = mb_strtolower( trim( $part ) );
					if ( isset( $seen[ $key ] ) ) {
						unset( $parts[ $i ] );
					}
					$seen[ $key ] = true;
				}
				$out = implode( ' ' . Compass_Settings::get( 'sep' ) . ' ', $parts );
			}
		}
		return $out;
	}

	/* ========================================================== for a post */

	public static function post_title( $post ) {
		$post   = get_post( $post );
		$custom = self::post_meta( $post->ID, 'title' );
		$tpl    = '' !== $custom ? $custom : Compass_Settings::title_for_pt( $post->post_type );
		if ( (int) get_option( 'page_on_front' ) === $post->ID && 'page' === get_option( 'show_on_front' ) && '' === $custom ) {
			$tpl = Compass_Settings::get( 'title_home' );
		}
		return self::replace( $tpl, array( 'post' => $post ) );
	}

	public static function post_desc( $post ) {
		$post   = get_post( $post );
		$custom = self::post_meta( $post->ID, 'desc' );
		if ( '' === $custom && (int) get_option( 'page_on_front' ) === $post->ID && Compass_Settings::get( 'desc_home' ) ) {
			$custom = Compass_Settings::get( 'desc_home' );
		}
		return self::cut( self::replace( '' !== $custom ? $custom : Compass_Settings::desc_for_pt( $post->post_type ), array( 'post' => $post ) ), 300 );
	}

	public static function post_noindex( $post ) {
		$post = get_post( $post );
		return '1' === self::post_meta( $post->ID, 'noindex' ) || Compass_Settings::noindex_pt( $post->post_type );
	}

	public static function post_image( $post ) {
		$post = get_post( $post );
		$own  = self::post_meta( $post->ID, 'og_image' );
		if ( $own ) {
			return array( 'url' => $own );
		}
		$thumb = get_post_thumbnail_id( $post );
		if ( $thumb ) {
			$src = wp_get_attachment_image_src( $thumb, 'large' );
			if ( $src ) {
				return array( 'url' => $src[0], 'width' => $src[1], 'height' => $src[2], 'alt' => get_post_meta( $thumb, '_wp_attachment_image_alt', true ) );
			}
		}
		if ( '' === (string) $post->post_password && preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $post->post_content, $m ) ) {
			return array( 'url' => $m[1] );
		}
		return self::default_image();
	}

	public static function default_image() {
		$u = Compass_Settings::get( 'og_image' );
		if ( ! $u && has_site_icon() ) {
			$u = get_site_icon_url( 512 );
		}
		return $u ? array( 'url' => $u ) : array();
	}

	/* ======================================================= this request */

	/** Address of page N of a listing, without the visitor's own ?utm_… parameters. */
	private static function paged_url( $base, $paged ) {
		global $wp_rewrite;
		if ( ! $base || $paged < 2 ) {
			return $base;
		}
		if ( ! $wp_rewrite->using_permalinks() || false !== strpos( $base, '?' ) ) {
			return add_query_arg( 'paged', $paged, $base );
		}
		$index = $wp_rewrite->using_index_permalinks() && false === strpos( $base, '/index.php' ) ? 'index.php/' : '';
		return trailingslashit( $base ) . $index . user_trailingslashit( $wp_rewrite->pagination_base . '/' . $paged, 'paged' );
	}

	/** Fill the values a listing takes from the page that stands for it (Blog page, Shop page). */
	private static function from_page( array $c, $page_id, $paged ) {
		$page = get_post( $page_id );
		if ( ! $page ) {
			return $c;
		}
		$custom         = self::post_meta( $page->ID, 'canonical' );
		$c['title']     = self::post_title( $page );
		$c['desc']      = self::post_desc( $page );
		$c['canonical'] = $custom && $paged < 2 ? $custom : self::paged_url( get_permalink( $page ), $paged );
		$c['noindex']   = self::post_noindex( $page );
		$c['nofollow']  = '1' === self::post_meta( $page->ID, 'nofollow' );
		$c['image']     = self::post_image( $page );
		$c['page']      = $page;
		return $c;
	}

	/** title, desc, canonical, robots[], og{} for the page being viewed. */
	public static function current() {
		if ( null !== self::$cache ) {
			return self::$cache;
		}
		$s     = Compass_Settings::all();
		$paged = max( 1, (int) get_query_var( 'paged' ) );
		$c     = array( 'title' => '', 'desc' => '', 'canonical' => '', 'noindex' => false, 'nofollow' => false, 'type' => 'website', 'image' => array(), 'post' => null, 'term' => null, 'page' => null );

		if ( is_front_page() && is_home() || ( is_front_page() && ! is_singular() ) ) {
			$c['title']     = self::replace( $s['title_home'] );
			$c['desc']      = self::cut( self::replace( $s['desc_home'] ? $s['desc_home'] : '%tagline%' ), 300 );
			$c['canonical'] = self::paged_url( home_url( '/' ), $paged );
			$c['image']     = self::default_image();
		} elseif ( is_singular() ) {
			$post             = get_queried_object();
			$c['post']        = $post;
			$c['title']       = self::post_title( $post );
			$c['desc']        = self::post_desc( $post );
			$custom           = self::post_meta( $post->ID, 'canonical' );
			$c['canonical']   = $custom ? $custom : wp_get_canonical_url( $post );
			$c['noindex']     = self::post_noindex( $post );
			$c['nofollow']    = '1' === self::post_meta( $post->ID, 'nofollow' );
			$c['type']        = is_front_page() ? 'website' : ( 'page' === $post->post_type ? 'website' : ( 'product' === $post->post_type ? 'product' : 'article' ) );
			$c['image']       = self::post_image( $post );
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$term         = get_queried_object();
			$c['term']    = $term;
			$own_title    = (string) get_term_meta( $term->term_id, 'compass_title', true );
			$own_desc     = (string) get_term_meta( $term->term_id, 'compass_desc', true );
			$c['title']   = self::replace( $own_title ? $own_title : Compass_Settings::title_for_tax( $term->taxonomy ), array( 'term' => $term ) );
			$c['desc']    = self::cut( self::replace( $own_desc ? $own_desc : Compass_Settings::desc_for_tax( $term->taxonomy ), array( 'term' => $term ) ), $own_desc ? 300 : 155 );
			$link         = get_term_link( $term );
			$c['canonical'] = is_wp_error( $link ) ? '' : self::paged_url( $link, $paged );
			$c['noindex'] = '1' === (string) get_term_meta( $term->term_id, 'compass_noindex', true ) || Compass_Settings::noindex_tax( $term->taxonomy );
			$c['image']   = self::default_image();
		} elseif ( is_home() ) { // Blog page when the front page is static.
			$c['title']     = self::replace( $s['title_home'] );
			$c['canonical'] = self::paged_url( home_url( '/' ), $paged );
			$c['image']     = self::default_image();
			$c              = self::from_page( $c, (int) get_option( 'page_for_posts' ), $paged );
		} elseif ( is_post_type_archive() ) {
			$pto            = get_queried_object();
			$c['title']     = self::replace( '%title% %sep% %sitename%', array( 'title' => $pto ? $pto->labels->name : '' ) );
			$type           = $pto && isset( $pto->name ) ? $pto->name : (string) current( (array) get_query_var( 'post_type' ) );
			$c['canonical'] = self::paged_url( (string) get_post_type_archive_link( $type ), $paged );
			$c['image']     = self::default_image();
			$c['noindex']   = Compass_Settings::noindex_pt( $type );
			if ( function_exists( 'is_shop' ) && function_exists( 'wc_get_page_id' ) && is_shop() && wc_get_page_id( 'shop' ) > 0 ) {
				$c = self::from_page( $c, wc_get_page_id( 'shop' ), $paged );
			}
		} elseif ( is_author() ) {
			$author         = get_queried_object();
			$c['title']     = self::replace( $s['title_author'], array( 'author' => $author ? $author->display_name : '' ) );
			$c['desc']      = $author ? self::trim_text( get_the_author_meta( 'description', $author->ID ) ) : '';
			$c['canonical'] = $author ? self::paged_url( get_author_posts_url( $author->ID ), $paged ) : '';
			$c['noindex']   = (bool) $s['noindex_author'];
		} elseif ( is_date() ) {
			$c['title']   = self::replace( '%title% %sep% %sitename%', array( 'title' => wp_strip_all_tags( get_the_archive_title() ) ) );
			$c['noindex'] = (bool) $s['noindex_date'];
		} elseif ( is_search() ) {
			$c['title']   = self::replace( $s['title_search'], array( 'search' => sprintf( /* translators: %s: search terms */ __( 'Search results for "%s"', 'compass' ), get_search_query( false ) ) ) );
			$c['noindex'] = true;
		} elseif ( is_404() ) {
			$c['title']   = self::replace( $s['title_404'], array( 'title' => __( 'Page not found', 'compass' ) ) );
			$c['noindex'] = true;
		}
		$suffix = sprintf( /* translators: %d: page number */ __( 'Page %d', 'compass' ), $paged );
		if ( $paged > 1 && $c['title'] && false === strpos( $c['title'], $suffix ) ) {
			$c['title'] .= ' ' . Compass_Settings::get( 'sep' ) . ' ' . $suffix;
		}
		self::$cache = apply_filters( 'compass_context', $c );
		return self::$cache;
	}
}
