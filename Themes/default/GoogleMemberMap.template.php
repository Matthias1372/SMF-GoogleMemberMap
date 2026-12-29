<?php

/**
 * Google Member Map for SMF 2.1
 *
 * @package GoogleMemberMap
 * @version 1.2.15
 * @author Matthias
 * @copyright 2026 Matthias
 * @license BSD-3-Clause
 */

function template_gmm_admin_settings()
{
	global $context, $txt, $modSettings;
	$a = $context['gmm_admin'];
	$h = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };

	echo '<form action="', $context['post_url'], '" method="post" accept-charset="UTF-8">
		<div class="cat_bar"><h3 class="catbg">', $txt['gmm_settings'], '</h3></div>
		<div class="windowbg gmm_admin_panel">
			<p class="description">', $txt['gmm_settings_desc'], '</p>
			<div class="gmm_setting"><label><input type="checkbox" name="gmm_enabled" value="1"', !empty($modSettings['gmm_enabled']) ? ' checked' : '', '> ', $txt['gmm_enabled'], '</label><br><span class="smalltext">', parse_bbc($txt['gmm_terms_notice']), '</span></div>
			<div class="gmm_setting"><label>', $txt['gmm_api_key'], '<input type="text" name="gmm_api_key" value="', $h($modSettings['gmm_api_key'] ?? ''), '" size="50"></label></div>
			<div class="gmm_setting"><label><input type="checkbox" name="gmm_search_enabled" value="1"', !empty($modSettings['gmm_search_enabled']) ? ' checked' : '', '> ', $txt['gmm_search_enabled'], '</label><br><span class="smalltext">', $txt['gmm_search_enabled_desc'], '</span></div>
			<div class="gmm_setting"><label>', $txt['gmm_menu_location'], '<select name="gmm_menu_location">
				<option value="main"', ($modSettings['gmm_menu_location'] ?? 'main') === 'main' ? ' selected' : '', '>', $txt['gmm_menu_location_main'], '</option>
				<option value="members"', ($modSettings['gmm_menu_location'] ?? 'main') === 'members' ? ' selected' : '', '>', $txt['gmm_menu_location_members'], '</option>
			</select></label></div>
			<div class="gmm_setting"><label>', $txt['gmm_menu_position'], '<select name="gmm_menu_position">';
	foreach ($a['menu_positions'] as $key => $label)
		echo '<option value="', $h($key), '"', $a['menu_position'] === $key ? ' selected' : '', '>', $h($label), '</option>';
	echo '</select><span class="smalltext">', $txt['gmm_menu_position_desc'], '</span></label></div>
		</div>

		<div class="cat_bar"><h3 class="catbg">', $txt['gmm_map_settings_title'], '</h3></div>
		<div class="windowbg gmm_admin_panel gmm_grid_settings">
			<label>', $txt['gmm_default_lat'], '<input type="number" step="any" min="-90" max="90" name="gmm_default_lat" value="', $h($modSettings['gmm_default_lat'] ?? 0), '"></label>
			<label>', $txt['gmm_default_lng'], '<input type="number" step="any" min="-180" max="180" name="gmm_default_lng" value="', $h($modSettings['gmm_default_lng'] ?? 0), '"></label>
			<label>', $txt['gmm_default_zoom'], '<input type="number" min="1" max="20" name="gmm_default_zoom" value="', (int) ($modSettings['gmm_default_zoom'] ?? 4), '"></label>
			<label>', $txt['gmm_map_type'], '<select name="gmm_map_type">';
	foreach (array('ROADMAP' => $txt['gmm_roadmap'], 'SATELLITE' => $txt['gmm_satellite'], 'HYBRID' => $txt['gmm_hybrid'], 'TERRAIN' => $txt['gmm_terrain']) as $key => $label)
		echo '<option value="', $key, '"', ($modSettings['gmm_map_type'] ?? 'ROADMAP') === $key ? ' selected' : '', '>', $label, '</option>';
	echo '</select></label>
			<label><input type="checkbox" name="gmm_legend" value="1"', !empty($modSettings['gmm_legend']) ? ' checked' : '', '> ', $txt['gmm_legend'], '</label>
			<label>', $txt['gmm_pin_size'], '<input type="number" min="16" max="64" name="gmm_pin_size" value="', max(16, min(64, (int) ($modSettings['gmm_pin_size'] ?? 28))), '"><span class="smalltext">', $txt['gmm_pin_size_desc'], '</span></label>
			<label>', $txt['gmm_cluster_pin_size'], '<input type="number" min="24" max="96" name="gmm_cluster_pin_size" value="', max(24, min(96, (int) ($modSettings['gmm_cluster_pin_size'] ?? 48))), '"><span class="smalltext">', $txt['gmm_cluster_pin_size_desc'], '</span></label>
		</div>

		<div class="cat_bar"><h3 class="catbg">', $txt['gmm_gender_settings_title'], '</h3></div>
		<div class="windowbg gmm_admin_panel">
			<div class="gmm_setting"><label><input type="checkbox" name="gmm_gender_enabled" value="1"', !empty($modSettings['gmm_gender_enabled']) ? ' checked' : '', '> ', $txt['gmm_gender_enabled'], '</label></div>
			<div class="gmm_setting"><label>', $txt['gmm_gender_field'], '<select name="gmm_gender_field">
				<option value="">', $txt['gmm_gender_field_none'], '</option>';
	foreach ($a['fields'] as $field)
		echo '<option value="', $h($field['col_name']), '"', $a['selected_field'] === $field['col_name'] ? ' selected' : '', '>', $h($field['field_name']), ' (', $h($field['col_name']), ')</option>';
	echo '</select><span class="smalltext">', $txt['gmm_gender_field_desc'], '</span></label></div>
			<div class="gmm_setting gmm_color_setting"><label>', $txt['gmm_neutral_color'], '<span class="gmm_color_controls"><input type="color" value="', $h($a['neutral_color']), '" data-gmm-color-picker><input type="text" name="gmm_neutral_color" value="', $h($a['neutral_color']), '" maxlength="7" pattern="#[0-9A-Fa-f]{6}" data-gmm-color-text></span></label></div>';

	if ($a['selected_field'] === '')
		echo '<div class="noticebox">', $txt['gmm_gender_select_field_notice'], '</div>';
	elseif (empty($a['definitions']))
		echo '<div class="noticebox">', $txt['gmm_gender_no_options'], '</div>';
	else
	{
		echo '<p class="smalltext">', $txt['gmm_gender_dynamic_desc'], '</p><div class="gmm_gender_defs">';
		foreach ($a['definitions'] as $key => $def)
		{
			echo '<fieldset class="gmm_gender_def"><legend>', $h($def['value']), '</legend>
				<div class="gmm_gender_color"><label>', $txt['gmm_gender_color'], '<span class="gmm_color_controls"><input type="color" value="', $h($def['color']), '" data-gmm-color-picker><input type="text" name="gmm_gender_color[', $h($key), ']" value="', $h($def['color']), '" maxlength="7" pattern="#[0-9A-Fa-f]{6}" data-gmm-color-text></span></label></div>
				<div class="gmm_language_labels">';
			foreach ($a['languages'] as $lang_id => $lang)
				echo '<label><span>', $h($lang['name']), '</span><input type="text" name="gmm_gender_label[', $h($key), '][', $h($lang_id), ']" value="', $h($def['labels'][$lang_id] ?? $def['value']), '" maxlength="80"></label>';
			echo '</div></fieldset>';
		}
		echo '</div>';
	}

	echo '</div>
		<div class="cat_bar"><h3 class="catbg">', $txt['gmm_cluster_settings_title'], '</h3></div>
		<div class="windowbg gmm_admin_panel gmm_grid_settings">
			<label><input type="checkbox" name="gmm_cluster_enabled" value="1"', !empty($modSettings['gmm_cluster_enabled']) ? ' checked' : '', '> ', $txt['gmm_cluster_enabled'], '</label>
			<label>', $txt['gmm_cluster_min'], '<input type="number" min="2" name="gmm_cluster_min" value="', (int) ($modSettings['gmm_cluster_min'] ?? 3), '"></label>
			<label>', $txt['gmm_cluster_grid'], '<input type="number" min="20" max="200" name="gmm_cluster_grid" value="', (int) ($modSettings['gmm_cluster_grid'] ?? 50), '"></label>
			<label>', $txt['gmm_cluster_color'], '<span class="gmm_color_controls"><input type="color" value="', $h($a['cluster_color']), '" data-gmm-color-picker><input type="text" name="gmm_cluster_color" value="', $h($a['cluster_color']), '" maxlength="7" pattern="#[0-9A-Fa-f]{6}" data-gmm-color-text></span></label>
		</div>
		<div class="cat_bar"><h3 class="catbg">', $txt['gmm_google_setup_title'], '</h3></div>
		<div class="windowbg gmm_admin_panel gmm_google_setup">
			', parse_bbc($txt['gmm_google_setup_guide']), '
		</div>
		<div class="righttext gmm_admin_save"><button type="submit" class="button" name="gmm_save" value="1">', $txt['save'], '</button></div>
		<input type="hidden" name="', $context['session_var'], '" value="', $context['session_id'], '">
		<input type="hidden" name="', $context['gmm-settings_token_var'], '" value="', $context['gmm-settings_token'], '">
	</form>
	<script>
	document.querySelectorAll("[data-gmm-color-picker]").forEach(function(picker){
		var text=picker.parentNode.querySelector("[data-gmm-color-text]");
		picker.addEventListener("input",function(){text.value=picker.value;});
		text.addEventListener("input",function(){if(/^#[0-9a-fA-F]{6}$/.test(text.value))picker.value=text.value;});
	});
	</script>';
}

function template_gmm_map()
{
	global $context, $txt, $scripturl, $modSettings;

	echo '<div class="cat_bar"><h3 class="catbg">', $txt['gmm_title'], '</h3></div><div class="windowbg gmm_panel"><div id="gmm_map" class="gmm_map"></div><div class="gmm_footer">', sprintf($txt['gmm_pin_count'], count($context['gmm_markers']));
	if (empty($context['user']['is_guest']) && allowedTo('googleMap_place'))
		echo ' &nbsp; <a class="button" href="', $scripturl, '?action=googlemap;sa=place">', $txt['gmm_my_pin'], '</a>';
	echo '</div>';

	if (!empty($modSettings['gmm_legend']))
	{
		echo '<div class="gmm_legend"><span><img src="', $context['gmm_config']['icons']['neutral'], '" alt="">', !empty($modSettings['gmm_gender_enabled']) ? $txt['gmm_neutral'] : $txt['gmm_member_pin'], '</span>';
		if (!empty($modSettings['gmm_gender_enabled']))
			foreach ($context['gmm_legend'] as $item)
				echo '<span><img src="', $item['icon'], '" alt="">', htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'), '</span>';
		if (!empty($modSettings['gmm_cluster_enabled']))
			echo '<span><img class="gmm_cluster_icon" src="', $context['gmm_config']['icons']['cluster'], '" alt="">', $txt['gmm_group_pins'], '</span>';
		echo '</div>';
	}

	echo '<div class="gmm_member_search">
		<label for="gmm_member_search_input" class="gmm_member_search_label">', $txt['gmm_member_search'], '</label>
		<input type="search" id="gmm_member_search_input" class="input_text" placeholder="', htmlspecialchars($txt['gmm_member_search_placeholder'], ENT_QUOTES, 'UTF-8'), '" autocomplete="off">
		<div id="gmm_member_search_results" class="gmm_member_search_results" hidden></div>
	</div>';

	echo '</div>';
	gmm_template_bootstrap($context['gmm_markers']);
}

function template_gmm_place()
{
	global $context, $txt, $scripturl;

	echo '<div class="cat_bar"><h3 class="catbg">', $txt['gmm_place_title'], '</h3></div><div class="windowbg gmm_panel">';
	if (!empty($context['gmm_saved']))
		echo '<div class="infobox">', $txt['gmm_saved'], '</div>';
	if (!empty($context['gmm_config']['searchEnabled']))
		echo '<div class="gmm_search_row"><div id="gmm_search" data-placeholder="', htmlspecialchars($txt['gmm_search_placeholder'], ENT_QUOTES, 'UTF-8'), '"></div></div>';
	echo '<div id="gmm_map" class="gmm_map"></div><form action="', $scripturl, '?action=googlemap;sa=place" method="post" class="gmm_pin_form">
		<input type="hidden" name="gmm_lat" id="gmm_lat" value="', htmlspecialchars(!empty($context['gmm_pin']['pindate']) ? (string) $context['gmm_pin']['latitude'] : '', ENT_QUOTES, 'UTF-8'), '">
		<input type="hidden" name="gmm_lng" id="gmm_lng" value="', htmlspecialchars(!empty($context['gmm_pin']['pindate']) ? (string) $context['gmm_pin']['longitude'] : '', ENT_QUOTES, 'UTF-8'), '">
		<input type="hidden" name="', $context['session_var'], '" value="', $context['session_id'], '">
		<input type="hidden" name="', $context['gmm-pin_token_var'], '" value="', $context['gmm-pin_token'], '">
		<div class="gmm_pin_instructions"><p>', $txt['gmm_pin_privacy_help'], '</p><p>', !empty($context['gmm_config']['searchEnabled']) ? $txt['gmm_place_help'] : $txt['gmm_place_help_no_search'], '</p></div>
		<button class="button" type="submit" name="gmm_save_pin" value="1"', empty($context['gmm_pin']['pindate']) ? ' disabled' : '', '>', $txt['save'], '</button>
		<button class="button" type="submit" name="gmm_remove" value="1" data-confirm="', htmlspecialchars($txt['gmm_remove_confirm'], ENT_QUOTES, 'UTF-8'), '" onclick="return confirm(this.dataset.confirm);">', $txt['gmm_remove_pin'], '</button>
		<a class="button" href="', $scripturl, '?action=googlemap">', $txt['gmm_back_map'], '</a></form></div>';
	gmm_template_bootstrap(array());
}

function gmm_template_bootstrap($markers)
{
	global $context, $modSettings, $txt;
	$config = $context['gmm_config'];
	$config['markers'] = $markers;
	$config['existingPin'] = !empty($context['gmm_pin']['pindate']) ? array('lat' => (float) $context['gmm_pin']['latitude'], 'lng' => (float) $context['gmm_pin']['longitude']) : null;
	echo '<script>window.GoogleMemberMapConfig=', gmm_json($config), ';</script>';
	if (empty($modSettings['gmm_api_key']))
		echo '<div class="errorbox">', $txt['gmm_api_key_missing'], '</div>';
	else
	{
		$places = !empty($config['placeMode']) && !empty($config['searchEnabled']) ? '&amp;libraries=places' : '';
		echo '<script>if(typeof window.initGoogleMemberMap!=="function"){window.initGoogleMemberMap=function(){window.GoogleMemberMapPending=true;};}</script><script async src="https://maps.googleapis.com/maps/api/js?key=', rawurlencode($modSettings['gmm_api_key']), '&amp;loading=async&amp;v=weekly', $places, '&amp;callback=initGoogleMemberMap"></script>';
	}
}
