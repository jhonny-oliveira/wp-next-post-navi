<?php
/**
 * Plugin Name: WP Next Post Navigation
 * Description: This plugin adds a stylish next post button and previous post button on each post. Change the look of the buttons in the settings to your liking.
 * Version: 1.9.0
 * Requires at least: 5.2
 * Requires PHP: 7.0
 * Author: Kharim Tomlinson
 * Author URI: https://www.webmaster-success.com/author/kharim/
 * Plugin URI: https://www.webmaster-success.com/
 * License: GPL
 * License URI: https://www.gnu.org/licenses/gpl.html
 * Text Domain: wp-next-post-navi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if(!class_exists('WPNextPostNavi')):
	class WPNextPostNavi{
		private $settings_page = '';

		/**
		 * Default settings, used for anything that has not been saved.
		 */
		function get_defaults()
		{
			return array(
				'is_active'                  => '1',
				'post_types'                 => array( 'post' ),
				'position'                   => 'bottom',
				'nav_within_cat'             => '0',
				'excluded_cats'              => array(),
				'is_reversed'                => '0',
				'padding'                    => '1',
				'style'                      => 'text-decoration: none;font:bold 16px sans-serif, arial;color: #666;',
				'style_unslashed'            => '1',
				'is_button'                  => '1',
				'corner'                     => '0',
				'shadow'                     => 'yes',
				'is_custom'                  => 'yes',
				'custom_pre'                 => __( 'Previous Post', 'wp-next-post-navi' ),
				'custom_pre_color'           => '#4CAF50',
				'custom_pre_text_color'      => '',
				'custom_next'                => __( 'Next Post', 'wp-next-post-navi' ),
				'custom_next_color'          => '#008CBA',
				'custom_next_text_color'     => '',
				'is_custom_arrows'           => '0',
				'custom_pre_arrow'           => '◀',
				'custom_next_arrow'          => '▶',
				'comingsoon'                 => 'yes',
				'custom_next_sub'            => __( 'Next Post Coming Soon...', 'wp-next-post-navi' ),
				'custom_next_sub_color'      => '#008CBA',
				'custom_next_sub_text_color' => '',
				'navi_img'                   => '0',
				'pre_img_link'               => '',
				'next_img_link'              => '',
				'soon_img_link'              => '',
			);
		}

		/**
		 * The navigation for the current post.
		 */
		function get_navigation_html()
		{
			$options  = $this->get_wp_next_post_navi_options();
			// Post types without categories navigate through all their posts.
			$same_cat = '1' == $options['nav_within_cat'] && is_object_in_taxonomy( get_post_type(), 'category' );
			$excluded = (array) $options['excluded_cats'];
			$previous = get_previous_post( $same_cat, $excluded );
			$next     = get_next_post( $same_cat, $excluded );

			$left  = $previous ? $this->get_link_html( 'pre', $previous, $options ) : '';
			$right = '';
			if ( $next ) {
				$right = $this->get_link_html( 'next', $next, $options );
			} elseif ( 'no' !== $options['comingsoon'] && ! ( $same_cat && $this->has_only_excluded_categories( $excluded ) ) ) {
				$right = $this->get_coming_soon_html( $options );
			}
			if ( '1' == $options['is_reversed'] ) {
				list( $left, $right ) = array( $right, $left );
			}

			if ( '' === $left && '' === $right ) {
				return '';
			}

			$class  = 'wp-next-post-navi' . ( '1' == $options['padding'] ? '' : ' wp-next-post-navi-no-padding' );
			$suffix = '1' == $options['navi_img'] ? '-1' : '';
			return '<nav class="' . $class . '" aria-label="' . esc_attr__( 'Post navigation', 'wp-next-post-navi' ) . '">'
				. '<div class="wp-next-post-navi-pre' . $suffix . '">' . $left . '</div>'
				. '<div class="wp-next-post-navi-next' . $suffix . '">' . $right . '</div>'
				. '</nav>';
		}

		/**
		 * Whether all the categories of the current post are excluded, so no next post can ever come within them.
		 */
		function has_only_excluded_categories( $excluded )
		{
			$categories = wp_list_pluck( get_the_category(), 'term_id' );
			return $categories && ! array_diff( $categories, $excluded );
		}

		/**
		 * A link to the previous ('pre') or next ('next') post.
		 */
		function get_link_html( $direction, $post, $options )
		{
			$is_previous = 'pre' === $direction;
			$attributes  = '';
			$title       = $post->post_title;
			if ( '' === trim( $title ) ) {
				// Untitled posts still need link text.
				$title = $is_previous ? __( 'Previous Post', 'wp-next-post-navi' ) : __( 'Next Post', 'wp-next-post-navi' );
			}

			if ( '1' == $options['navi_img'] ) {
				$image   = $options[ $direction . '_img_link' ] ?: plugins_url( $is_previous ? 'img/prev.png' : 'img/next.png', __FILE__ );
				/* translators: %s: post title */
				$alt     = sprintf( $is_previous ? __( 'Previous post: %s', 'wp-next-post-navi' ) : __( 'Next post: %s', 'wp-next-post-navi' ), $title );
				$content = '<img src="' . esc_url( $image ) . '" alt="' . esc_attr( $alt ) . '" />';
			} else {
				$content = esc_html( 'yes' === $options['is_custom'] ? $options[ 'custom_' . $direction ] : $title );
				if ( '1' == $options['is_button'] ) {
					$attributes = ' ' . $this->button_attributes( $direction, $direction, $options );
				} else {
					$content = $this->add_arrow( $direction, $content, $options );
				}
			}
			$rel = $is_previous ? 'prev' : 'next';
			return '<a href="' . esc_url( get_permalink( $post->ID ) ) . '" rel="' . $rel . '" title="' . esc_attr( $title ) . '"' . $attributes . '>' . $content . '</a>';
		}

		/**
		 * The message shown when there is no next post yet.
		 */
		function get_coming_soon_html( $options )
		{
			$text = $options['custom_next_sub'];
			if ( '1' == $options['navi_img'] ) {
				$image = $options['soon_img_link'] ?: plugins_url( 'img/soon.png', __FILE__ );
				return '<img src="' . esc_url( $image ) . '" alt="' . esc_attr( $text ?: __( 'Next Post Coming Soon...', 'wp-next-post-navi' ) ) . '" />';
			}
			// A link without an address cannot be clicked, but gets the same styles as the other links.
			if ( '1' == $options['is_button'] ) {
				return '<a ' . $this->button_attributes( 'next', 'next_sub', $options ) . '>' . esc_html( $text ) . '</a>';
			}
			return '<a>' . $this->add_arrow( 'next', esc_html( $text ), $options ) . '</a>';
		}

		/**
		 * Add the arrow of a text link to its escaped text.
		 */
		function add_arrow( $direction, $text, $options )
		{
			$source = '1' == $options['is_custom_arrows'] ? $options : $this->get_defaults();
			$arrow  = esc_html( $source[ 'custom_' . $direction . '_arrow' ] );
			if ( '' === $arrow ) {
				return $text;
			}
			// The arrow is decoration, so hide it from screen readers.
			$arrow = '<span aria-hidden="true">' . $arrow . '</span>';
			return 'pre' === $direction ? $arrow . ' ' . $text : $text . ' ' . $arrow;
		}

		/**
		 * Style and class attributes of a fancy button.
		 */
		function button_attributes( $direction, $color_key, $options )
		{
			$style = $this->button_style( $options[ 'custom_' . $color_key . '_color' ], $options[ 'custom_' . $color_key . '_text_color' ], $options['corner'] );
			$class = 'button button' . ( 'pre' === $direction ? '1' : '2' ) . ( 'no' === $options['shadow'] ? 'x' : '' );
			return 'style="' . $style . '" class="' . $class . '"';
		}

		/**
		 * Post types that can show the navigation. Pages and attachments are not supported.
		 */
		function get_available_post_types()
		{
			$post_types = get_post_types( array( 'public' => true ), 'objects' );
			unset( $post_types['page'], $post_types['attachment'] );
			return $post_types;
		}

		/**
		 * Names of all categories by ID. Subcategories include their parents, like "Parent / Child".
		 */
		function get_category_names()
		{
			$names = array();
			foreach ( get_categories( array( 'hide_empty' => false ) ) as $category ) {
				$parents = '';
				foreach ( array_reverse( get_ancestors( $category->term_id, 'category', 'taxonomy' ) ) as $parent_id ) {
					$parents .= get_cat_name( $parent_id ) . ' / ';
				}
				$names[ $category->term_id ] = $parents . $category->name;
			}
			natcasesort( $names );
			return $names;
		}

		/**
		 * Whether the content being filtered is the main content of an enabled single post.
		 */
		function is_main_post_content()
		{
			if ( ! is_single() || ! in_the_loop() || ! is_main_query() ) {
				return false;
			}
			// Skip generated excerpts, and other posts rendered inside the main loop.
			if ( doing_filter( 'get_the_excerpt' ) || get_the_ID() !== get_queried_object_id() ) {
				return false;
			}
			$options    = $this->get_wp_next_post_navi_options();
			return in_array( get_post_type(), (array) $options['post_types'], true );
		}

		function WP_Pre_Next_Navigation($content)
		{
			if ( ! $this->is_main_post_content() ) {
				return $content;
			}
			$options = $this->get_wp_next_post_navi_options();
			if ( '1' != $options['is_active'] ) {
				return $content;
			}
			$navigation = $this->get_navigation_html();
			$before     = in_array( $options['position'], array( 'top', 'both' ), true ) ? $navigation : '';
			$after      = in_array( $options['position'], array( 'bottom', 'both' ), true ) ? $navigation : '';
			return $before . $content . $after;
		}

		function WP_Custom_Next_Post_Navi()
		{
			return is_single() ? $this->get_navigation_html() : '';
		}

		/**
		 * Inline button CSS. Blank colors are left out so the stylesheet defaults apply.
		 */
		function button_style( $background, $text, $corner )
		{
			$background = $this->sanitize_color( $background );
			$text       = $this->sanitize_color( $text );
			$style      = 'border-radius: ' . absint( $corner ) . 'px;';
			if ( '' !== $background ) {
				$style .= ' background-color: ' . $background . '; border: 2px solid ' . $background . ';';
			}
			if ( '' !== $text ) {
				$style .= ' color: ' . $text . ';';
			}
			return esc_attr( $style );
		}

		function sanitize_color( $color )
		{
			$color = trim( $color );
			if ( empty( $color ) ) {
				return '';
			}
			// Hex color: #fff, #ffffff, #ffffffff
			if ( preg_match( '/^#([A-Fa-f0-9]{3,4}|[A-Fa-f0-9]{6}|[A-Fa-f0-9]{8})$/', $color ) ) {
				return $color;
			}
			// Named color: only lowercase/uppercase letters
			if ( preg_match( '/^[a-zA-Z]+$/', $color ) ) {
				return strtolower( $color );
			}
			// rgb/rgba/hsl/hsla color
			if ( preg_match( '/^(rgba?|hsla?)\(\s*[\d.]+%?\s*,\s*[\d.]+%?\s*,\s*[\d.]+%?(?:\s*,\s*[\d.]+%?)?\s*\)$/i', $color ) ) {
				return $color;
			}
			return '';
		}

		function register_settings()
		{
			register_setting( 'wp_next_post_navi', 'wp_next_post_navi_options', array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_options' ),
			) );
		}

		/**
		 * Clean submitted settings.
		 *
		 * WordPress can call this twice for one save, so it has to accept its own output.
		 */
		function sanitize_options( $input )
		{
			$input    = is_array( $input ) ? $input : array();
			$settings = array_intersect_key( $this->get_wp_next_post_navi_options(), $this->get_defaults() );

			// The form sends one display choice, which is stored as separate settings.
			$display = $input['display'] ?? '';
			if ( in_array( $display, array( 'buttons', 'text', 'images' ), true ) ) {
				$input['is_button'] = 'buttons' === $display ? '1' : '0';
				$input['navi_img']  = 'images' === $display ? '1' : '0';
			}

			foreach ( array( 'is_active', 'nav_within_cat', 'is_reversed', 'padding', 'is_button', 'navi_img' ) as $field ) {
				$settings[ $field ] = '1' == ( $input[ $field ] ?? '0' ) ? '1' : '0';
			}
			$settings['comingsoon'] = 'yes' === ( $input['comingsoon'] ?? 'no' ) ? 'yes' : 'no';

			$post_types             = array_filter( (array) ( $input['post_types'] ?? array() ), 'is_string' );
			$settings['post_types'] = array_values( array_intersect( $post_types, array_keys( $this->get_available_post_types() ) ) );
			$excluded_cats          = array_map( 'absint', array_filter( (array) ( $input['excluded_cats'] ?? array() ), 'is_scalar' ) );
			$settings['excluded_cats'] = array_values( array_intersect( array_keys( $this->get_category_names() ), $excluded_cats ) );
			$position               = $input['position'] ?? '';
			$settings['position']   = in_array( $position, array( 'bottom', 'top', 'both' ), true ) ? $position : 'bottom';

			// An unchecked box only counts when the display choice allows it. Otherwise it was disabled.
			$display = $this->get_display( $settings );
			if ( isset( $input['shadow'] ) || 'buttons' === $display ) {
				$settings['shadow'] = 'yes' === ( $input['shadow'] ?? 'no' ) ? 'yes' : 'no';
			}
			if ( isset( $input['is_custom'] ) || 'images' !== $display ) {
				$settings['is_custom'] = 'yes' === ( $input['is_custom'] ?? 'no' ) ? 'yes' : 'no';
			}
			if ( isset( $input['is_custom_arrows'] ) || 'text' === $display ) {
				$settings['is_custom_arrows'] = '1' == ( $input['is_custom_arrows'] ?? '0' ) ? '1' : '0';
			}

			// Disabled fields are not submitted, so only update the ones that were sent.
			$fields = array_filter( $input, 'is_scalar' );
			if ( isset( $fields['corner'] ) ) {
				$settings['corner'] = (string) absint( $fields['corner'] );
			}
			if ( isset( $fields['style'] ) ) {
				$settings['style'] = str_replace( array( '<', '>' ), '', wp_strip_all_tags( $fields['style'] ) );
			}
			foreach ( array( 'custom_pre', 'custom_next', 'custom_pre_arrow', 'custom_next_arrow', 'custom_next_sub' ) as $field ) {
				if ( isset( $fields[ $field ] ) ) {
					$settings[ $field ] = sanitize_text_field( $fields[ $field ] );
				}
			}
			foreach ( array( 'custom_pre_color', 'custom_next_color', 'custom_next_sub_color', 'custom_pre_text_color', 'custom_next_text_color', 'custom_next_sub_text_color' ) as $field ) {
				if ( isset( $fields[ $field ] ) ) {
					$settings[ $field ] = $this->sanitize_color( $fields[ $field ] );
				}
			}
			foreach ( array( 'pre_img_link', 'next_img_link', 'soon_img_link' ) as $field ) {
				if ( isset( $fields[ $field ] ) ) {
					$settings[ $field ] = esc_url_raw( $fields[ $field ] );
				}
			}
			return $settings;
		}

		function handle_wp_next_post_navi_options()
		{
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'wp-next-post-navi' ) );
			}
			$settings = $this->get_wp_next_post_navi_options();
			include __DIR__ . '/wp-next-post-navi-admin-options.php';
		}

		function field_name( $key )
		{
			return 'wp_next_post_navi_options[' . $key . ']';
		}

		/**
		 * How links are shown: 'buttons', 'text' or 'images'.
		 */
		function get_display( $settings )
		{
			if ( '1' == $settings['navi_img'] ) {
				return 'images';
			}
			return '1' == $settings['is_button'] ? 'buttons' : 'text';
		}

		/**
		 * Print a radio button for one of the display choices.
		 */
		function display_radio( $id, $value, $current )
		{
			printf(
				'<input type="radio" id="%1$s" name="%2$s" value="%3$s"%4$s />',
				esc_attr( $id ),
				esc_attr( $this->field_name( 'display' ) ),
				esc_attr( $value ),
				checked( $current, $value, false )
			);
		}

		/**
		 * Print a settings checkbox that saves $value when checked.
		 */
		function checkbox( $settings, $key, $value, $enabled = true )
		{
			printf(
				'<input type="checkbox" id="%1$s" name="%2$s" value="%3$s"%4$s%5$s />',
				esc_attr( $key ),
				esc_attr( $this->field_name( $key ) ),
				esc_attr( $value ),
				checked( $settings[ $key ], $value, false ),
				disabled( $enabled, false, false )
			);
		}

		/**
		 * Print a settings text field.
		 */
		function text_field( $settings, $key, $size, $placeholder, $enabled )
		{
			printf(
				'<input type="text" id="%1$s" name="%2$s" size="%3$d" placeholder="%4$s" value="%5$s"%6$s />',
				esc_attr( $key ),
				esc_attr( $this->field_name( $key ) ),
				(int) $size,
				esc_attr( $placeholder ),
				esc_attr( $settings[ $key ] ),
				disabled( $enabled, false, false )
			);
		}

		function get_wp_next_post_navi_options()
		{
			$options = maybe_unserialize(get_option("wp_next_post_navi_options"));
			if ( ! is_array( $options ) ) {
				$options = array();
			}
			// Before 1.8.5 settings could be stored with extra slashes. Remove them once.
			if ( empty( $options['style_unslashed'] ) ) {
				$options = stripslashes_deep( $options );
				$options['style_unslashed'] = '1';
			}
			// Keep arrows saved before this setting existed. Otherwise use the defaults.
			if ( ! isset( $options['is_custom_arrows'] ) ) {
				$options['is_custom_arrows'] = isset( $options['custom_pre_arrow'] ) || isset( $options['custom_next_arrow'] ) ? '1' : '0';
			}
			return array_merge( $this->get_defaults(), $options );
		}

		function nc_settings_link( $links )
		{
			$url     = admin_url( 'options-general.php?page=' . basename( __FILE__ ) );
			$links[] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'wp-next-post-navi' ) . '</a>';
			return $links;
		}

		function wp_admin_menu()
		{
			$this->settings_page = add_options_page(
				__( 'WP Next Post Navigation', 'wp-next-post-navi' ),
				__( 'WP Next Post Navigation', 'wp-next-post-navi' ),
				'manage_options',
				basename( __FILE__ ),
				array( $this, 'handle_wp_next_post_navi_options' )
			);
		}

		/**
		 * Version for a CSS or JavaScript file, so browsers reload it when it changes.
		 */
		function asset_version( $file )
		{
			return (string) filemtime( __DIR__ . '/' . $file );
		}

		function admin_assets( $page )
		{
			if ( $page !== $this->settings_page ) {
				return;
			}
			wp_enqueue_style( 'wp-next-post-navi-admin', plugins_url( 'admin.css', __FILE__ ), array(), $this->asset_version( 'admin.css' ) );
			wp_enqueue_script( 'wp-next-post-navi-admin', plugins_url( 'admin.js', __FILE__ ), array( 'jquery' ), $this->asset_version( 'admin.js' ), true );
		}

		function wp_next_post_navi_stylesheet() {
			if ( ! is_single() ) {
				return;
			}
			wp_register_style( 'wp-next-post-navi-style', plugins_url('style.css', __FILE__), array(), $this->asset_version( 'style.css' ) );
			wp_enqueue_style( 'wp-next-post-navi-style' );
		}
		function wp_next_post_navi_HeadAction()
		{
			if ( ! is_single() ) {
				return;
			}
			$settings = $this->get_wp_next_post_navi_options();
			$style = $settings['style'];
			$style = wp_strip_all_tags( $style );
			$style = str_replace( array( '<', '>' ), '', $style );
			if ( ! empty( $style ) ) {
				echo '<style type="text/css">
					.wp-next-post-navi a{
					' . $style . '
					}
				 </style>';
			}
		}
	}

	$WPNextPostNavi = new WPNextPostNavi();
	add_action( 'wp_head', array( $WPNextPostNavi, 'wp_next_post_navi_HeadAction' ) );
	add_filter( 'the_content', array( $WPNextPostNavi, 'WP_Pre_Next_Navigation' ) );
	add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $WPNextPostNavi, 'nc_settings_link' ) );
	add_action( 'admin_menu', array( $WPNextPostNavi, 'wp_admin_menu' ) );
	add_action( 'admin_init', array( $WPNextPostNavi, 'register_settings' ) );
	add_action( 'admin_enqueue_scripts', array( $WPNextPostNavi, 'admin_assets' ) );
	add_action( 'wp_enqueue_scripts', array( $WPNextPostNavi, 'wp_next_post_navi_stylesheet' ) );
	add_shortcode( 'WPNextPrevious', array( $WPNextPostNavi, 'WP_Custom_Next_Post_Navi' ) );
endif;
