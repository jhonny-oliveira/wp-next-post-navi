jQuery(function($){
	// Enable fields only while all the checkboxes and radio buttons they depend on are checked,
	// and none of the optional blockers are.
	function bindFields(controls, fields, blockers) {
		function toggle() {
			$(fields).prop('disabled', $(controls).not(':checked').length > 0 || $(blockers).filter(':checked').length > 0);
		}
		$(controls).add(blockers).each(function() {
			// Selecting one radio button clears the others, so listen to the whole group.
			$('input[name="' + this.name + '"]').on('change', toggle);
		});
		toggle();
	}
	bindFields('#is_button', '#corner, #shadow');
	bindFields('#is_text', '#is_custom_arrows');
	bindFields('#is_text, #is_custom_arrows', '#custom_pre_arrow, #custom_next_arrow');
	bindFields('#navi_img', '#pre_img_link, #next_img_link');
	bindFields('#navi_img, #comingsoon', '#soon_img_link');
	// Images do not show any text.
	bindFields('', '#is_custom', '#navi_img');
	bindFields('#is_custom', '#custom_pre, #custom_pre_text_color, #custom_pre_color, #custom_next, #custom_next_text_color, #custom_next_color', '#navi_img');
	bindFields('#comingsoon', '#custom_next_sub, #custom_next_sub_color, #custom_next_sub_text_color');
});
