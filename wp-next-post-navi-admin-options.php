<?php
/**
 * Settings page. Included by WPNextPostNavi::handle_wp_next_post_navi_options().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Fields are disabled while the option they depend on is off.
$display       = $this->get_display( $settings );
$use_buttons   = 'buttons' === $display;
$text_links    = 'text' === $display;
$custom_arrows = $text_links && '1' == $settings['is_custom_arrows'];
$coming_soon   = 'no' !== $settings['comingsoon'];
$use_images    = 'images' === $display;
$custom_text   = ! $use_images && 'yes' === $settings['is_custom'];
?>
<div class="wrap wp-next-post-navi-settings">
	<hr class="wp-header-end" />
	<form action="options.php" method="post">
		<?php settings_fields( 'wp_next_post_navi' ); ?>
		<div class="settings-box">
			<h1><?php esc_html_e( 'WP Next Post Navi Settings', 'wp-next-post-navi' ); ?></h1>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Enable Plugin', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Enable Plugin', 'wp-next-post-navi' ); ?></legend>
							<label for="is_active"><?php $this->checkbox( $settings, 'is_active', '1' ); ?> <?php esc_html_e( '(check box to activate)', 'wp-next-post-navi' ); ?></label>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Location', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Location', 'wp-next-post-navi' ); ?></legend>
							<label for="position">
							<select name="<?php echo esc_attr( $this->field_name( 'position' ) ); ?>" id="position">
								<option value="bottom" <?php selected( $settings['position'], 'bottom' ); ?>><?php esc_html_e( 'Below Post', 'wp-next-post-navi' ); ?></option>
								<option value="top" <?php selected( $settings['position'], 'top' ); ?>><?php esc_html_e( 'Above Post', 'wp-next-post-navi' ); ?></option>
								<option value="both" <?php selected( $settings['position'], 'both' ); ?>><?php esc_html_e( 'Above & Below', 'wp-next-post-navi' ); ?></option>
							</select>
							</label>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Show On', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Show On', 'wp-next-post-navi' ); ?></legend>
							<?php foreach ( $this->get_available_post_types() as $post_type ) : ?>
							<label for="post_type_<?php echo esc_attr( $post_type->name ); ?>"><input type="checkbox" id="post_type_<?php echo esc_attr( $post_type->name ); ?>" name="<?php echo esc_attr( $this->field_name( 'post_types' ) ); ?>[]" value="<?php echo esc_attr( $post_type->name ); ?>" <?php checked( in_array( $post_type->name, (array) $settings['post_types'], true ) ); ?> /> <?php echo esc_html( $post_type->labels->name ); ?></label><br />
							<?php endforeach; ?>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Navigate Within Category', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Navigate Within Category', 'wp-next-post-navi' ); ?></legend>
							<label for="nav_within_cat"><?php $this->checkbox( $settings, 'nav_within_cat', '1' ); ?> <?php esc_html_e( '(show the next post within the category)', 'wp-next-post-navi' ); ?></label>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Exclude Categories', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset aria-describedby="excluded_cats_hint">
							<legend class="screen-reader-text"><?php esc_html_e( 'Exclude Categories', 'wp-next-post-navi' ); ?></legend>
							<div class="category-list">
								<?php foreach ( $this->get_category_names() as $category_id => $category_name ) : ?>
								<label for="excluded_cat_<?php echo esc_attr( $category_id ); ?>"><input type="checkbox" id="excluded_cat_<?php echo esc_attr( $category_id ); ?>" name="<?php echo esc_attr( $this->field_name( 'excluded_cats' ) ); ?>[]" value="<?php echo esc_attr( $category_id ); ?>" <?php checked( in_array( $category_id, (array) $settings['excluded_cats'], true ) ); ?> /> <?php echo esc_html( $category_name ); ?></label><br />
								<?php endforeach; ?>
							</div>
							<i id="excluded_cats_hint"><?php esc_html_e( 'Never link to posts in the checked categories. Subcategories have to be checked separately.', 'wp-next-post-navi' ); ?></i>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Reverse Navigation', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Reverse Navigation', 'wp-next-post-navi' ); ?></legend>
							<label for="is_reversed"><?php $this->checkbox( $settings, 'is_reversed', '1' ); ?> <?php esc_html_e( '(Reverse Next/Previous Position)', 'wp-next-post-navi' ); ?></label>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Enable Padding', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Enable Padding', 'wp-next-post-navi' ); ?></legend>
							<label for="padding"><?php $this->checkbox( $settings, 'padding', '1' ); ?> <?php esc_html_e( '(add 20px of space below the navigation)', 'wp-next-post-navi' ); ?></label>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'CSS Code for Links', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'CSS Code for Links', 'wp-next-post-navi' ); ?></legend>
							<label for="style_css"><textarea id="style_css" aria-describedby="style_css_hint" name="<?php echo esc_attr( $this->field_name( 'style' ) ); ?>" placeholder="text-decoration: none;"><?php echo esc_textarea( $settings['style'] ); ?></textarea></label>
							<br /><i id="style_css_hint"><?php esc_html_e( 'Applies fully to text links. Fancy buttons mainly use the font and text size. Images are mostly unaffected.', 'wp-next-post-navi' ); ?></i>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Use Fancy Buttons', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Use Fancy Buttons', 'wp-next-post-navi' ); ?></legend>
							<label for="is_button"><?php $this->display_radio( 'is_button', 'buttons', $display ); ?> <?php esc_html_e( '(show links as buttons)', 'wp-next-post-navi' ); ?></label>
						</fieldset>
					</td>
				</tr>
				<tr class="sub-setting">
					<th scope="row"><?php esc_html_e( 'Button Corners', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Button Corners', 'wp-next-post-navi' ); ?></legend>
							<label for="corner">
							<select name="<?php echo esc_attr( $this->field_name( 'corner' ) ); ?>" id="corner" <?php disabled( ! $use_buttons ); ?>>
								<option value="0" <?php selected( $settings['corner'], '0' ); ?>><?php esc_html_e( 'Square', 'wp-next-post-navi' ); ?></option>
								<option value="10" <?php selected( $settings['corner'], '10' ); ?>><?php esc_html_e( 'Slightly Rounded', 'wp-next-post-navi' ); ?></option>
								<option value="20" <?php selected( $settings['corner'], '20' ); ?>><?php esc_html_e( 'More Rounded', 'wp-next-post-navi' ); ?></option>
								<option value="50" <?php selected( $settings['corner'], '50' ); ?>><?php esc_html_e( 'Fully Rounded', 'wp-next-post-navi' ); ?></option>
							</select>
							</label>
						</fieldset>
					</td>
				</tr>
				<tr class="sub-setting">
					<th scope="row"><?php esc_html_e( 'Enable Button Shadow?', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Enable Button Shadow?', 'wp-next-post-navi' ); ?></legend>
							<label for="shadow"><?php $this->checkbox( $settings, 'shadow', 'yes', $use_buttons ); ?> <?php esc_html_e( '(show a shadow when the mouse hovers over a button)', 'wp-next-post-navi' ); ?></label>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Use Text Links', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Use Text Links', 'wp-next-post-navi' ); ?></legend>
							<label for="is_text"><?php $this->display_radio( 'is_text', 'text', $display ); ?> <?php esc_html_e( '(show links as text with arrows)', 'wp-next-post-navi' ); ?></label>
						</fieldset>
					</td>
				</tr>
				<tr class="sub-setting">
					<th scope="row"><?php esc_html_e( 'Use Custom Arrows', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Use Custom Arrows', 'wp-next-post-navi' ); ?></legend>
							<label for="is_custom_arrows"><?php $this->checkbox( $settings, 'is_custom_arrows', '1', $text_links ); ?> <?php esc_html_e( '(uncheck to use the default ◀ and ▶ arrows)', 'wp-next-post-navi' ); ?></label>
						</fieldset>
					</td>
				</tr>
				<tr class="sub-setting nested">
					<th scope="row"><?php esc_html_e( 'Previous Arrow Text', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Previous Arrow Text', 'wp-next-post-navi' ); ?></legend>
							<label for="custom_pre_arrow"><?php $this->text_field( $settings, 'custom_pre_arrow', 5, '◀', $custom_arrows ); ?> <i><?php esc_html_e( '(replaces the default ◀ arrow)', 'wp-next-post-navi' ); ?></i></label>
						</fieldset>
					</td>
				</tr>
				<tr class="sub-setting nested">
					<th scope="row"><?php esc_html_e( 'Next Arrow Text', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Next Arrow Text', 'wp-next-post-navi' ); ?></legend>
							<label for="custom_next_arrow"><?php $this->text_field( $settings, 'custom_next_arrow', 5, '▶', $custom_arrows ); ?> <i><?php esc_html_e( '(replaces the default ▶ arrow)', 'wp-next-post-navi' ); ?></i></label>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Use Images', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Use Images', 'wp-next-post-navi' ); ?></legend>
							<label for="navi_img"><?php $this->display_radio( 'navi_img', 'images', $display ); ?> <?php esc_html_e( '(show links as images)', 'wp-next-post-navi' ); ?></label>
						</fieldset>
					</td>
				</tr>
				<tr class="sub-setting">
					<th scope="row"><?php esc_html_e( 'Previous Post Image', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Previous Post Image', 'wp-next-post-navi' ); ?></legend>
							<label for="pre_img_link"><?php $this->text_field( $settings, 'pre_img_link', 70, plugins_url( 'img/prev.png', __FILE__ ), $use_images ); ?></label>
							<br /><span class="example"><?php esc_html_e( 'i.e.', 'wp-next-post-navi' ); ?> <?php echo esc_url( plugins_url( 'img/prev.png', __FILE__ ) ); ?></span>
						</fieldset>
					</td>
				</tr>
				<tr class="sub-setting">
					<th scope="row"><?php esc_html_e( 'Next Post Image', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Next Post Image', 'wp-next-post-navi' ); ?></legend>
							<label for="next_img_link"><?php $this->text_field( $settings, 'next_img_link', 70, plugins_url( 'img/next.png', __FILE__ ), $use_images ); ?></label>
							<br /><span class="example"><?php esc_html_e( 'i.e.', 'wp-next-post-navi' ); ?> <?php echo esc_url( plugins_url( 'img/next.png', __FILE__ ) ); ?></span>
						</fieldset>
					</td>
				</tr>
				<tr class="sub-setting">
					<th scope="row"><?php esc_html_e( 'Coming Soon Image', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Coming Soon Image', 'wp-next-post-navi' ); ?></legend>
							<label for="soon_img_link"><?php $this->text_field( $settings, 'soon_img_link', 70, plugins_url( 'img/soon.png', __FILE__ ), $use_images && $coming_soon ); ?></label>
							<br /><span class="example"><?php esc_html_e( 'i.e.', 'wp-next-post-navi' ); ?> <?php echo esc_url( plugins_url( 'img/soon.png', __FILE__ ) ); ?></span>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Use Custom Text', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Use Custom Text', 'wp-next-post-navi' ); ?></legend>
							<label for="is_custom"><?php $this->checkbox( $settings, 'is_custom', 'yes', ! $use_images ); ?> <?php esc_html_e( '(uncheck to show the post title)', 'wp-next-post-navi' ); ?></label>
						</fieldset>
					</td>
				</tr>
				<tr class="sub-setting columns-row">
					<th scope="row"><label for="custom_pre"><?php esc_html_e( 'Previous Post Text', 'wp-next-post-navi' ); ?></label></th>
					<td>
						<div class="columns">
							<div class="column"><?php $this->text_field( $settings, 'custom_pre', 30, __( 'Previous Post', 'wp-next-post-navi' ), $custom_text ); ?></div>
							<div class="column"><label for="custom_pre_color"><strong><?php esc_html_e( 'Previous Button Color:', 'wp-next-post-navi' ); ?></strong></label> <?php $this->text_field( $settings, 'custom_pre_color', 8, '#4CAF50', $custom_text ); ?></div>
						</div>
					</td>
				</tr>
				<tr class="sub-setting columns-row">
					<th scope="row"><label for="custom_pre_text_color"><?php esc_html_e( 'Previous Post Text Color', 'wp-next-post-navi' ); ?></label></th>
					<td>
						<div class="columns">
							<div class="column"><?php $this->text_field( $settings, 'custom_pre_text_color', 30, 'black', $custom_text ); ?><br/><i><?php esc_html_e( 'Leave color blank for default black text', 'wp-next-post-navi' ); ?> <?php esc_html_e( 'and white when hovered', 'wp-next-post-navi' ); ?></i></div>
							<div class="column"><strong><?php esc_html_e( 'Default Color:', 'wp-next-post-navi' ); ?></strong> #4CAF50<br/><i><?php esc_html_e( 'Leave color blank for default button color', 'wp-next-post-navi' ); ?></i></div>
						</div>
					</td>
				</tr>
				<tr class="sub-setting columns-row">
					<th scope="row"><label for="custom_next"><?php esc_html_e( 'Next Post Text', 'wp-next-post-navi' ); ?></label></th>
					<td>
						<div class="columns">
							<div class="column"><?php $this->text_field( $settings, 'custom_next', 30, __( 'Next Post', 'wp-next-post-navi' ), $custom_text ); ?></div>
							<div class="column"><label for="custom_next_color"><strong><?php esc_html_e( 'Next Button Color:', 'wp-next-post-navi' ); ?></strong></label> <?php $this->text_field( $settings, 'custom_next_color', 8, '#008CBA', $custom_text ); ?></div>
						</div>
					</td>
				</tr>
				<tr class="sub-setting columns-row">
					<th scope="row"><label for="custom_next_text_color"><?php esc_html_e( 'Next Post Text Color', 'wp-next-post-navi' ); ?></label></th>
					<td>
						<div class="columns">
							<div class="column"><?php $this->text_field( $settings, 'custom_next_text_color', 30, 'black', $custom_text ); ?><br/><i><?php esc_html_e( 'Leave color blank for default black text', 'wp-next-post-navi' ); ?> <?php esc_html_e( 'and white when hovered', 'wp-next-post-navi' ); ?></i></div>
							<div class="column"><strong><?php esc_html_e( 'Default Color:', 'wp-next-post-navi' ); ?></strong> #008CBA<br/><i><?php esc_html_e( 'Leave color blank for default button color', 'wp-next-post-navi' ); ?></i></div>
						</div>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Show Next Post Coming Soon?', 'wp-next-post-navi' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Show Next Post Coming Soon?', 'wp-next-post-navi' ); ?></legend>
							<label for="comingsoon"><?php $this->checkbox( $settings, 'comingsoon', 'yes' ); ?> <?php esc_html_e( '(show a message when there is no next post yet)', 'wp-next-post-navi' ); ?></label>
						</fieldset>
					</td>
				</tr>
				<tr class="sub-setting columns-row">
					<th scope="row"><label for="custom_next_sub"><?php esc_html_e( 'Coming Soon Text', 'wp-next-post-navi' ); ?></label></th>
					<td>
						<div class="columns">
							<div class="column"><?php $this->text_field( $settings, 'custom_next_sub', 30, __( 'Next Post Coming Soon...', 'wp-next-post-navi' ), $coming_soon ); ?></div>
							<div class="column"><label for="custom_next_sub_color"><strong><?php esc_html_e( 'Coming Soon Button Color:', 'wp-next-post-navi' ); ?></strong></label> <?php $this->text_field( $settings, 'custom_next_sub_color', 8, '#008CBA', $coming_soon ); ?></div>
						</div>
					</td>
				</tr>
				<tr class="sub-setting columns-row">
					<th scope="row"><label for="custom_next_sub_text_color"><?php esc_html_e( 'Coming Soon Text Color', 'wp-next-post-navi' ); ?></label></th>
					<td>
						<div class="columns">
							<div class="column"><?php $this->text_field( $settings, 'custom_next_sub_text_color', 30, 'black', $coming_soon ); ?><br/><i><?php esc_html_e( 'Leave color blank for default black text', 'wp-next-post-navi' ); ?> <?php esc_html_e( 'and white when hovered', 'wp-next-post-navi' ); ?></i></div>
							<div class="column"><strong><?php esc_html_e( 'Default Color:', 'wp-next-post-navi' ); ?></strong> #008CBA<br/><i><?php esc_html_e( 'Leave color blank for default button color', 'wp-next-post-navi' ); ?></i></div>
						</div>
					</td>
				</tr>
			</table>
		</div>
		<?php submit_button( __( 'Save Settings', 'wp-next-post-navi' ) ); ?>
	</form>
</div>
