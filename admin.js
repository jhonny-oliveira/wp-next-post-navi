jQuery(function($){
	// Enable fields only while the checkbox they depend on is checked.
	function bindFields(checkbox, fields) {
		function toggle() {
			$(fields).prop('disabled', !$(checkbox).prop('checked'));
		}
		$(checkbox).on('change', toggle);
		toggle();
	}
	bindFields('#is_button', '#corner, #shadow');
	bindFields('#is_custom', '#custom_pre, #custom_pre_text_color, #custom_pre_color, #custom_next, #custom_next_text_color, #custom_next_color');
	bindFields('#is_custom_arrows', '#custom_pre_arrow, #custom_next_arrow');
	bindFields('#navi_img', '#pre_img_link, #next_img_link');
	bindFields('#comingsoon', '#custom_next_sub, #custom_next_sub_color, #custom_next_sub_text_color');
});
