<?php
/**
 * Plugin Name: WP Next Post Navigation
 * Description: This plugin adds a stylish next post button and previous post button on each post. Change the look of the buttons in the settings to your liking.
 * Version: 1.8.5
 * Author: Kharim Tomlinson
 * Author URI: https://www.webmaster-success.com/author/kharim/
 * Plugin URI: https://www.webmaster-success.com/
 * License: GPL
 * License URI: https://www.gnu.org/licenses/gpl.html
 * Text Domain: WP-Next-Post-Navi
 */

/*Check Version*/
global $wp_version;
$exit_msg="WP Requires Latest version, Your version is old";
if(version_compare($wp_version, "3.0", "<"))
{
	exit($exit_msg);
}


if(!class_exists('WPNextPostNavi')):
	class WPNextPostNavi{
		const VERSION = '1.8.5';

		private $config = array('hasImage'=>'','prePost'=>'','nextPost'=>'','is_reversed'=>false,'is_active'=>false);
		function load_settings()
		{
			$options = $this->get_wp_next_post_navi_options();
			$navi = ( isset( $options['nav_within_cat'] ) && $options['nav_within_cat'] == "1" ) ? true : false;
			$next_post = get_next_post( $navi );
			$pre_post = get_previous_post( $navi );
			$pre_has_post = ! empty( $pre_post ) && is_object( $pre_post ) && ! empty( $pre_post->ID );
			$next_has_post = ! empty( $next_post ) && is_object( $next_post ) && ! empty( $next_post->ID );

			// Untitled posts still need link text.
			$pre_title  = $pre_has_post && '' !== trim( $pre_post->post_title ) ? $pre_post->post_title : 'Previous Post';
			$next_title = $next_has_post && '' !== trim( $next_post->post_title ) ? $next_post->post_title : 'Next Post';

			$pre_navigation = '';
			$next_navigation = '';

			if ( ! isset( $options['navi_img'] ) || $options['navi_img'] != "1" )
			{
				$btn_class_pre  = ( ! isset( $options['shadow'] ) || $options['shadow'] != "no" ) ? 'button1' : 'button1x';
				$btn_class_next = ( ! isset( $options['shadow'] ) || $options['shadow'] != "no" ) ? 'button2' : 'button2x';
				$corner         = isset( $options['corner'] ) ? absint( $options['corner'] ) : 0;
				$is_button      = isset( $options['is_button'] ) && $options['is_button'] == "1";
				$is_custom      = isset( $options['is_custom'] ) && $options['is_custom'] == "yes";
				$is_custom_arrows = $options['is_custom_arrows'] == "1";
				$comingsoon     = ! isset( $options['comingsoon'] ) || $options['comingsoon'] != "no";

				$custom_pre_color           = isset( $options['custom_pre_color'] ) ? esc_attr( $options['custom_pre_color'] ) : '';
				$custom_pre_text_color      = isset( $options['custom_pre_text_color'] ) ? esc_attr( $options['custom_pre_text_color'] ) : '';
				$custom_next_color          = isset( $options['custom_next_color'] ) ? esc_attr( $options['custom_next_color'] ) : '';
				$custom_next_text_color     = isset( $options['custom_next_text_color'] ) ? esc_attr( $options['custom_next_text_color'] ) : '';
				$custom_next_sub_color      = isset( $options['custom_next_sub_color'] ) ? esc_attr( $options['custom_next_sub_color'] ) : '';
				$custom_next_sub_text_color = isset( $options['custom_next_sub_text_color'] ) ? esc_attr( $options['custom_next_sub_text_color'] ) : '';
				$custom_next_sub            = isset( $options['custom_next_sub'] ) ? esc_html( $options['custom_next_sub'] ) : '';
				$pre_arrow                  = $is_custom_arrows && isset( $options['custom_pre_arrow'] ) ? esc_html( $options['custom_pre_arrow'] ) : '&#9664;';
				$next_arrow                 = $is_custom_arrows && isset( $options['custom_next_arrow'] ) ? esc_html( $options['custom_next_arrow'] ) : '&#9654;';
				if ( '' !== $pre_arrow ) {
					$pre_arrow .= ' ';
				}
				if ( '' !== $next_arrow ) {
					$next_arrow = ' ' . $next_arrow;
				}

				if ( ! $is_custom ) {
					if ( ! $is_button ) {
						$pre_navigation = $pre_has_post ? '<a href="' . esc_url( get_permalink( $pre_post->ID ) ) . '" title="' . esc_attr( $pre_title ) . '">' . $pre_arrow . esc_html( $pre_title ) . '</a>' : '';
						if ( $next_has_post ) {
							$next_navigation = '<a href="' . esc_url( get_permalink( $next_post->ID ) ) . '" title="' . esc_attr( $next_title ) . '">' . esc_html( $next_title ) . $next_arrow . '</a>';
						} elseif ( $comingsoon ) {
							$next_navigation = $custom_next_sub . $next_arrow;
						}
					} else {
						$pre_navigation = $pre_has_post ? '<a href="' . esc_url( get_permalink( $pre_post->ID ) ) . '" title="' . esc_attr( $pre_title ) . '"><button style="' . $this->button_style( $custom_pre_color, $custom_pre_text_color, $corner ) . '" class="button ' . $btn_class_pre . '">' . esc_html( $pre_title ) . '</button></a>' : '';
						if ( $next_has_post ) {
							$next_navigation = '<a href="' . esc_url( get_permalink( $next_post->ID ) ) . '" title="' . esc_attr( $next_title ) . '"><button style="' . $this->button_style( $custom_next_color, $custom_next_text_color, $corner ) . '" class="button ' . $btn_class_next . '">' . esc_html( $next_title ) . '</button></a>';
						} elseif ( $comingsoon ) {
							$next_navigation = '<button style="font-size: 20px; ' . $this->button_style( $custom_next_sub_color, $custom_next_sub_text_color, $corner ) . '" class="button ' . $btn_class_next . '">' . $custom_next_sub . '</button>';
						}
					}
				} else {
					$custom_pre  = isset( $options['custom_pre'] ) ? esc_html( $options['custom_pre'] ) : '';
					$custom_next = isset( $options['custom_next'] ) ? esc_html( $options['custom_next'] ) : '';

					if ( ! $is_button ) {
						$pre_navigation = $pre_has_post ? '<a href="' . esc_url( get_permalink( $pre_post->ID ) ) . '" title="' . esc_attr( $pre_title ) . '">' . $pre_arrow . $custom_pre . '</a>' : '';
						if ( $next_has_post ) {
							$next_navigation = '<a href="' . esc_url( get_permalink( $next_post->ID ) ) . '" title="' . esc_attr( $next_title ) . '">' . $custom_next . $next_arrow . '</a>';
						} elseif ( $comingsoon ) {
							$next_navigation = $custom_next_sub . $next_arrow;
						}
					} else {
						$pre_navigation = $pre_has_post ? '<a href="' . esc_url( get_permalink( $pre_post->ID ) ) . '" title="' . esc_attr( $pre_title ) . '"><button style="' . $this->button_style( $custom_pre_color, $custom_pre_text_color, $corner ) . '" class="button ' . $btn_class_pre . '">' . $custom_pre . '</button></a>' : '';
						if ( $next_has_post ) {
							$next_navigation = '<a href="' . esc_url( get_permalink( $next_post->ID ) ) . '" title="' . esc_attr( $next_title ) . '"><button style="' . $this->button_style( $custom_next_color, $custom_next_text_color, $corner ) . '" class="button ' . $btn_class_next . '">' . $custom_next . '</button></a>';
						} elseif ( $comingsoon ) {
							$next_navigation = '<button style="font-size: 20px; ' . $this->button_style( $custom_next_sub_color, $custom_next_sub_text_color, $corner ) . '" class="button ' . $btn_class_next . '">' . $custom_next_sub . '</button>';
						}
					}
				}
			} else {
				$pre_img  = esc_url( ! empty( $options['pre_img_link'] ) ? $options['pre_img_link'] : plugins_url( 'img/prev.png', __FILE__ ) );
				$next_img = esc_url( ! empty( $options['next_img_link'] ) ? $options['next_img_link'] : plugins_url( 'img/next.png', __FILE__ ) );

				$pre_navigation = $pre_has_post ? '<a href="' . esc_url( get_permalink( $pre_post->ID ) ) . '" title="' . esc_attr( $pre_title ) . '"><img src="' . $pre_img . '" alt="' . esc_attr( 'Previous post: ' . $pre_title ) . '" /></a>' : '';
				if ( $next_has_post ) {
					$next_navigation = '<a href="' . esc_url( get_permalink( $next_post->ID ) ) . '" title="' . esc_attr( $next_title ) . '"><img src="' . $next_img . '" alt="' . esc_attr( 'Next post: ' . $next_title ) . '" /></a>';
				} else {
					if ( isset( $options['comingsoon'] ) && $options['comingsoon'] != "no" ) {
						$next_navigation = '<img src="' . esc_url( plugins_url( 'img/soon.png', __FILE__ ) ) . '" alt="' . esc_attr( ! empty( $options['custom_next_sub'] ) ? $options['custom_next_sub'] : 'Next Post Coming Soon...' ) . '" />';
					}
				}
			}
			$img = ( isset( $options['navi_img'] ) && $options['navi_img'] == "1" ) ? "-1" : '';
			$this->config["is_reversed"] = $options['is_reversed'] ?? '0';
			$this->config["hasImage"] = $img;
			$nex = ( $this->config["is_reversed"] == "1" ) ? $pre_navigation : $next_navigation;
			$pre = ( $this->config["is_reversed"] == "1" ) ? $next_navigation : $pre_navigation;
			$this->config["prePost"] = $pre;
			$this->config["nextPost"] = $nex;
			$this->config["is_active"] = $options['is_active'] ?? '1';
			$this->config["position"] = $options['position'] ?? 'bottom';
			$this->config["comingsoon"] = $options['comingsoon'] ?? 'yes';
			$this->config["related"] = $options['related'] ?? 'yes';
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
			$post_types = $options['post_types'] ?? array( 'post' );
			return in_array( get_post_type(), (array) $post_types, true );
		}

		function WP_Pre_Next_Navigation($content)
		{
			if ( ! $this->is_main_post_content() ) {
				return $content;
			}
			$this->load_settings();
			if($this->config["is_active"] == "1"){
				if(is_single()){
					switch($this->config["position"]){
							case "both":
								return '<div class="wp-next-post-navi">
									   <div class="wp-next-post-navi-pre'.$this->config["hasImage"].'">
									   '.$this->config["prePost"].'
									   </div>
									   <div class="wp-next-post-navi-next'.$this->config["hasImage"].'">
									   '.$this->config["nextPost"].'
									   </div>
									</div>'.$content.'<div class="wp-next-post-navi">
									   <div class="wp-next-post-navi-pre'.$this->config["hasImage"].'">
									   '.$this->config["prePost"].'
									   </div>
									   <div class="wp-next-post-navi-next'.$this->config["hasImage"].'">
									   '.$this->config["nextPost"].'
									   </div>
									</div>';
								break;
							case "top":
									return '<div class="wp-next-post-navi">
									   <div class="wp-next-post-navi-pre'.$this->config["hasImage"].'">
									   '.$this->config["prePost"].'
									   </div>
									   <div class="wp-next-post-navi-next'.$this->config["hasImage"].'">
									   '.$this->config["nextPost"].'
									   </div>
									</div>'.$content;
								break;
							case "bottom":
								return $content.'<div class="wp-next-post-navi">
									   <div class="wp-next-post-navi-pre'.$this->config["hasImage"].'">
									   '.$this->config["prePost"].'
									   </div>
									   <div class="wp-next-post-navi-next'.$this->config["hasImage"].'">
									   '.$this->config["nextPost"].'
									   </div>
									</div>';
								break;
							default:
								return $content;
								break;
					}
				}
			}
			return $content;
		}
		
		
		function WP_Pre_Next_Navigation_Related($content)
		{
			global $post;
			$this->load_settings();
			if($this->config["is_active"] == "1"){
				if(is_single()){
					switch($this->config["related"]){
							case "no":
									return ''.$content;
								break;
							case "yes":
								return $content.'
								
								
								
								    ';
								break;
							default:
								return $content;
								break;
					}
				}
			}
			return $content;
		}

		
		function WP_Custom_Next_Post_Navi()
		{
			if(is_single())
			{
				$this->load_settings();
				return '<div class="wp-next-post-navi">
						   <div class="wp-next-post-navi-pre'.$this->config["hasImage"].'" >
						   '.$this->config["prePost"].'
						   </div>
						   <div class="wp-next-post-navi-next'.$this->config["hasImage"].'">
						   '.$this->config["nextPost"].'
						   </div>
						</div>';
			}
			return '';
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

		function handle_wp_next_post_navi_options()
		{
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( esc_html__( 'You do not have sufficient permissions to access this page.' ) );
			}
			$settings = $this->get_wp_next_post_navi_options();
			if ( ! is_array( $settings ) ) {
				$settings = array();
			}
			if (isset($_POST['submitted']))
			{
				//check security
				check_admin_referer('wp-next-post-navi-by-kharim');
				$settings['nav_within_cat'] = isset($_POST['nav_within_cat'])   ? "1" : "0" ;
				$settings['is_active']      = isset($_POST['is_active'])        ? "1" : "0" ;
				$post_types                 = isset( $_POST['post_types'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['post_types'] ) ) : array();
				$settings['post_types']     = array_values( array_intersect( $post_types, array_keys( $this->get_available_post_types() ) ) );
				$settings['is_reversed']    = isset($_POST['is_reversed'])      ? "1" : "0" ;
				$position                   = sanitize_key( $_POST['position'] ?? 'bottom' );
				$settings['position']       = in_array( $position, array( 'bottom', 'top', 'both' ), true ) ? $position : 'bottom';
				$comingsoon                 = sanitize_key( $_POST['comingsoon'] ?? 'yes' );
				$settings['comingsoon']     = in_array( $comingsoon, array( 'yes', 'no' ), true ) ? $comingsoon : 'yes';
				$is_custom                  = sanitize_key( $_POST['is_custom'] ?? 'yes' );
				$settings['is_custom']      = in_array( $is_custom, array( 'yes', 'no' ), true ) ? $is_custom : 'yes';
				$settings['corner']         = (string) absint( $_POST['corner'] ?? 0 );
				$shadow                     = sanitize_key( $_POST['shadow'] ?? 'yes' );
				$settings['shadow']         = in_array( $shadow, array( 'yes', 'no' ), true ) ? $shadow : 'yes';
				$related                    = sanitize_key( $_POST['related'] ?? 'yes' );
				$settings['related']        = in_array( $related, array( 'yes', 'no' ), true ) ? $related : 'yes';
				$style                      = isset( $_POST['style_css'] ) ? wp_strip_all_tags( wp_unslash( $_POST['style_css'] ) ) : '';
				$settings['style']          = str_replace( array( '<', '>' ), '', $style );
				$settings['is_button']      = isset($_POST['is_button'])        ? "1" : "0" ;
				$settings['custom_pre']     = isset($_POST['custom_pre']) ? sanitize_text_field( wp_unslash( $_POST['custom_pre'] ) ) : "";
				$settings['custom_next']    = isset($_POST['custom_next']) ? sanitize_text_field( wp_unslash( $_POST['custom_next'] ) ) : "";
				$settings['is_custom_arrows']   = isset($_POST['is_custom_arrows']) ? "1" : "0" ;
				// Disabled fields are not submitted, so keep the saved arrow text.
				foreach ( array( 'custom_pre_arrow', 'custom_next_arrow' ) as $arrow ) {
					if ( isset( $_POST[ $arrow ] ) ) {
						$settings[ $arrow ] = sanitize_text_field( wp_unslash( $_POST[ $arrow ] ) );
					}
				}
				$settings['custom_next_sub']        = isset($_POST['custom_next_sub']) ? sanitize_text_field( wp_unslash( $_POST['custom_next_sub'] ) ) : "";
				$settings['custom_pre_color']       = isset($_POST['custom_pre_color']) ? $this->sanitize_color( wp_unslash( $_POST['custom_pre_color'] ) ) : "";
				$settings['custom_next_color']      = isset($_POST['custom_next_color']) ? $this->sanitize_color( wp_unslash( $_POST['custom_next_color'] ) ) : "";
				$settings['custom_next_sub_color']  = isset($_POST['custom_next_sub_color']) ? $this->sanitize_color( wp_unslash( $_POST['custom_next_sub_color'] ) ) : "";
				$settings['custom_pre_text_color']  = isset($_POST['custom_pre_text_color']) ? $this->sanitize_color( wp_unslash( $_POST['custom_pre_text_color'] ) ) : "";
				$settings['custom_next_text_color'] = isset($_POST['custom_next_text_color']) ? $this->sanitize_color( wp_unslash( $_POST['custom_next_text_color'] ) ) : "";
				$settings['custom_next_sub_text_color'] = isset($_POST['custom_next_sub_text_color']) ? $this->sanitize_color( wp_unslash( $_POST['custom_next_sub_text_color'] ) ) : "";
				$settings['navi_img']       = isset($_POST['navi_img']) ? "1" : "0" ;
				// Disabled fields are not submitted, so keep the saved image links.
				foreach ( array( 'pre_img_link', 'next_img_link' ) as $img_link ) {
					if ( isset( $_POST[ $img_link ] ) ) {
						$settings[ $img_link ] = esc_url_raw( wp_unslash( $_POST[ $img_link ] ) );
					}
				}
				
				update_option("wp_next_post_navi_options", serialize($settings));
				echo '<div class="updated fade"><p>' . esc_html__( 'Setting Updated!' ) . '</p></div>';
			}
			$action_url = admin_url( 'options-general.php?page=' . basename( __FILE__ ) );
			include 'wp-next-post-navi-admin-options.php';
		}

		function get_wp_next_post_navi_options()
		{
			$options = maybe_unserialize(get_option("wp_next_post_navi_options"));
			if ( ! is_array( $options ) ) {
				$options = array();
			}
			// Before 1.8.5 the CSS could be stored with extra slashes. Remove them once.
			if ( empty( $options['style_unslashed'] ) ) {
				if ( isset( $options['style'] ) ) {
					$options['style'] = stripslashes( $options['style'] );
				}
				$options['style_unslashed'] = '1';
			}
			// Keep arrows saved before this setting existed. Otherwise use the defaults.
			if ( ! isset( $options['is_custom_arrows'] ) ) {
				$options['is_custom_arrows'] = isset( $options['custom_pre_arrow'] ) || isset( $options['custom_next_arrow'] ) ? '1' : '0';
			}
			return $options;
		}
		


function nc_settings_link( $links ) {
	// Build and escape the URL.
	$url = esc_url( add_query_arg(
		'page',
		'wp-next-post-navi.php',
		admin_url( 'options-general.php' )
	) );
	// Create the link.
	$settings_link = "<a href='$url'>" . __( 'Settings' ) . '</a>';
	// Adds the link to the end of the array.
	array_push(
		$links,
		$settings_link
	);
	return $links;
}//end nc_settings_link()


		function WP_Next_Post_Navi_install()
		{
			$options = $this->get_wp_next_post_navi_options();
			$options = array(
				'is_active'         => $options["is_active"]        ?? '1',
				'is_reversed'       => $options["is_reversed"]      ?? '0',
				'post_types'        => $options["post_types"]       ?? array( 'post' ),
				'position'          => $options["position"]         ?? 'bottom',
				'comingsoon'        => $options["comingsoon"]       ?? 'yes',
				'is_custom'         => $options["is_custom"]        ?? 'yes',
				'corner'            => $options["corner"]           ?? '0',
				'shadow'            => $options["shadow"]           ?? 'yes',
				'related'           => $options["related"]          ?? 'yes',
				'nav_within_cat'    => $options["nav_within_cat"]   ?? '0',
				'style'             => $options["style"]            ?? 'text-decoration: none;font:bold 16px sans-serif, arial;color: #666;',
				'style_unslashed'   => $options["style_unslashed"],
				'is_button'         => $options["is_button"]        ?? '1',
				'custom_pre'        => $options["custom_pre"]       ?? 'Previous Post',
				'custom_next'       => $options["custom_next"]      ?? 'Next Post',
				'is_custom_arrows'  => $options["is_custom_arrows"],
				'custom_pre_arrow'  => $options["custom_pre_arrow"] ?? '&#9664;',
				'custom_next_arrow' => $options["custom_next_arrow"]?? '&#9654;',
				'custom_next_sub'   => $options["custom_next_sub"]  ?? 'Next Post Coming Soon...',
				'custom_pre_color'  => $options["custom_pre_color"] ??  '#4CAF50',
				'custom_next_color' => $options["custom_next_color"]??  '#008CBA',
				'custom_next_sub_color'         => $options["custom_next_sub_color"]        ??  '#008CBA',
				'custom_pre_text_color'         => $options["custom_pre_text_color"]        ??  '',
				'custom_next_text_color'        => $options["custom_next_text_color"]       ??  '',
				'custom_next_sub_text_color'    => $options["custom_next_sub_text_color"]   ??  '',
				'navi_img'          => $options["navi_img"]         ??  '0',
				'pre_img_link'      => $options["pre_img_link"]     ??  '',
				'next_img_link'     => $options["next_img_link"]    ??  '',
				
			);
			update_option("wp_next_post_navi_options", serialize($options));
		}
		function wp_admin_menu()
		{
			add_options_page('WP Next Post Navigation', 'WP Next Post Navigation', 'manage_options', basename(__FILE__), array(&$this, 'handle_wp_next_post_navi_options'));
		}

		function wp_next_post_navi_stylesheet() {
			if ( ! is_single() ) {
				return;
			}
			wp_register_style( 'wp-next-post-navi-style', plugins_url('style.css', __FILE__), array(), self::VERSION );
			wp_enqueue_style( 'wp-next-post-navi-style' );
		}
		function wp_next_post_navi_HeadAction()
		{
			$settings = $this->get_wp_next_post_navi_options();
			$style = $settings['style'] ?? '';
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
else:
	exit('WPNextPostNavi Already Exists');
endif;

$WPNextPostNavi = new WPNextPostNavi();
if(isset($WPNextPostNavi)){
	register_activation_hook(__FILE__, array(&$WPNextPostNavi, 'WP_Next_Post_Navi_install'));
	add_filter('wp_head', array(&$WPNextPostNavi, 'wp_next_post_navi_HeadAction'));
	add_filter('the_content', array(&$WPNextPostNavi, 'WP_Pre_Next_Navigation'));
	add_filter('the_content', array(&$WPNextPostNavi, 'WP_Pre_Next_Navigation_Related'));
	add_filter('plugin_action_links_' . plugin_basename(__FILE__), array(&$WPNextPostNavi, 'nc_settings_link'));
	add_action('admin_menu', array(&$WPNextPostNavi, 'wp_admin_menu'));
	add_action('wp_enqueue_scripts', array(&$WPNextPostNavi, 'wp_next_post_navi_stylesheet'));
	add_shortcode('WPNextPrevious', array(&$WPNextPostNavi, 'WP_Custom_Next_Post_Navi'));
}
?>
