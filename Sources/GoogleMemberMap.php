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

if (!defined('SMF'))
	die('No direct access...');

function gmm_actions(&$actionArray)
{
	$actionArray['googlemap'] = array('GoogleMemberMap.php', 'gmm_main');
}

/**
 * Build the selectable positions from SMF's final, visible main menu.
 * The labels are plain text and are escaped by the settings template.
 */
function gmm_menu_position_options()
{
	global $context, $txt;

	$options = array('default' => $txt['gmm_menu_position_default']);
	foreach ($context['menu_buttons'] ?? array() as $key => $button)
	{
		if ((string) $key === 'googlemap' || empty($button['title']) || empty($button['href']))
			continue;
		if (isset($button['show']) && !$button['show'])
			continue;

		$title = trim(html_entity_decode(strip_tags((string) $button['title']), ENT_QUOTES, 'UTF-8'));
		$href = html_entity_decode((string) $button['href'], ENT_QUOTES, 'UTF-8');
		if (preg_match('/[?&;]action=([a-z0-9_.-]+)(?=[&;#]|$)/i', $href, $match))
			$title .= ' (action=' . $match[1] . ')';
		$options['before:' . rawurlencode((string) $key)] = sprintf($txt['gmm_menu_before_item'], $title);
	}
	$options['end'] = $txt['gmm_menu_last'];

	// Retain the selected anchor even if a mod is disabled or its menu item is hidden.
	$stored = gmm_get_menu_position();
	if (!isset($options[$stored]) && preg_match('/^before:(?:[a-z0-9._~-]|%[0-9A-F]{2})+$/iD', $stored))
	{
		$target = rawurldecode(substr($stored, 7));
		if ($target !== 'googlemap')
			$options[$stored] = sprintf($txt['gmm_menu_position_unavailable'], $target);
	}

	return $options;
}

function gmm_get_menu_position()
{
	global $modSettings;

	if (isset($modSettings['gmm_menu_position']))
		$position = (string) $modSettings['gmm_menu_position'];
	elseif (isset($modSettings['gmm_menu_after']))
		$position = 'after:' . $modSettings['gmm_menu_after'];
	else
		$position = 'default';

	if ($position === 'last')
		return 'end';
	if ($position === 'after:members')
		return 'after:mlist';

	return $position;
}

/**
 * Map the old first/after choices to the equivalent new dropdown option.
 * Old positions continue working until the administrator saves the new selection.
 */
function gmm_menu_selected_position(array $options)
{
	$stored = gmm_get_menu_position();
	if (isset($options[$stored]))
		return $stored;

	$keys = array_keys($options);
	if ($stored === 'first')
		return $keys[1] ?? 'end';

	if (strpos($stored, 'after:') === 0)
	{
		$target = 'before:' . rawurlencode(substr($stored, 6));
		if ($target === 'before:mlist' && !isset($options[$target]) && isset($options['before:members']))
			$target = 'before:members';
		$index = array_search($target, $keys, true);
		if ($index !== false)
			return $keys[$index + 1] ?? 'end';
	}

	return 'default';
}

function gmm_menu_buttons(&$buttons)
{
	global $txt, $scripturl, $modSettings;

	loadLanguage('GoogleMemberMap');
	if (empty($modSettings['gmm_enabled']) || !allowedTo('googleMap_view'))
		return;

	$item = array(
		'title' => $txt['gmm_menu_title'],
		'href' => $scripturl . '?action=googlemap',
		'show' => true,
		'sub_buttons' => array(),
	);

	// Do not make the native member list visible to users who cannot see it.
	$members_key = isset($buttons['mlist']) ? 'mlist' : 'members';
	if (($modSettings['gmm_menu_location'] ?? 'main') === 'members' && !empty($buttons[$members_key]['show']))
	{
		unset($buttons['googlemap']);
		$item['title'] = $txt['gmm_menu_subtitle'];
		$sub_buttons = $buttons[$members_key]['sub_buttons'] ?? array();
		unset($sub_buttons['googlemap']);

		// Native SMF's View the memberlist item is mlist_view. Preserve
		// all other submenu entries and insert immediately after it.
		$keys = array_keys($sub_buttons);
		$index = array_search('mlist_view', $keys, true);
		if ($index === false)
		{
			// Custom themes may use another key for the same member-list URL.
			foreach ($sub_buttons as $key => $sub_button)
				if (isset($sub_button['href']) && html_entity_decode($sub_button['href'], ENT_QUOTES, 'UTF-8') === $scripturl . '?action=mlist')
				{
					$index = array_search($key, $keys, true);
					break;
				}
		}

		$new = array('googlemap' => $item);
		if ($index === false)
			$sub_buttons += $new;
		else
			$sub_buttons = array_slice($sub_buttons, 0, $index + 1, true) + $new + array_slice($sub_buttons, $index + 1, null, true);
		$buttons[$members_key]['sub_buttons'] = $sub_buttons;
		return;
	}

	// Default placement immediately before Members. The final-menu hook handles
	// custom positions, including entries registered by other modifications.
	$item['icon'] = 'googlemembermap.png';
	$new = array('googlemap' => $item);
	unset($buttons['googlemap']);
	$index = array_search($members_key, array_keys($buttons), true);
	if ($index === false)
		$buttons += $new;
	else
		$buttons = array_slice($buttons, 0, $index, true) + $new + array_slice($buttons, $index, null, true);
}

function gmm_current_action(&$current_action)
{
	global $context;

	// SMF has filtered its menu by visibility and applied all menu-button hooks.
	// Reorder here so targets from other modifications are also available.
	if (isset($context['menu_buttons']['googlemap']))
	{
		$buttons = &$context['menu_buttons'];
		$position = gmm_get_menu_position();
		// Keep the default placement when an anchor is unavailable.
		$target = null;
		$after = false;
		if (strpos($position, 'before:') === 0)
			$target = rawurldecode(substr($position, 7));
		elseif (strpos($position, 'after:') === 0)
		{
			// Compatibility with the previously saved after-position.
			$target = substr($position, 6);
			$after = true;
		}

		if ($target === 'mlist' && !isset($buttons['mlist']) && isset($buttons['members']))
			$target = 'members';

		if ($position === 'first' || $position === 'end' || ($target !== null && $target !== 'googlemap' && isset($buttons[$target]) && (!isset($buttons[$target]['show']) || $buttons[$target]['show'])))
		{
			$map = array('googlemap' => $buttons['googlemap']);
			unset($buttons['googlemap']);
			if ($position === 'first')
				$index = 0;
			elseif ($position === 'end')
				$index = count($buttons);
			else
			{
				$index = array_search($target, array_map('strval', array_keys($buttons)), true);
				if ($index === false)
					$index = count($buttons);
				elseif ($after)
					$index++;
			}
			$buttons = array_slice($buttons, 0, $index, true) + $map + array_slice($buttons, $index, null, true);
		}
	}

	// Highlight the native parent when the map is displayed as its submenu.
	if ($current_action !== 'googlemap' && ($context['current_action'] ?? '') !== 'googlemap')
		return;
	foreach (array('mlist', 'members') as $key)
		if (isset($context['menu_buttons'][$key]['sub_buttons']['googlemap']))
		{
			$current_action = $key;
			return;
		}
}

function gmm_load_permissions(&$permissionGroups, &$permissionList, &$leftPermissionGroups, &$hiddenPermissions, &$relabelPermissions)
{
	loadLanguage('GoogleMemberMap');

	$permissionList['membergroup']['googleMap_view'] = array(false, 'general', 'view_basic_info');
	$permissionList['membergroup']['googleMap_place'] = array(false, 'general', 'view_basic_info');
}

function gmm_load_custom_profile_fields($memID, $area = 'summary')
{
	global $context, $txt, $modSettings;

	// Only add the map to the public Summary when another user views the profile.
	if ($area !== 'summary' || !empty($context['user']['is_owner']) || empty($modSettings['gmm_enabled']) || empty($modSettings['gmm_api_key']) || !allowedTo('googleMap_view'))
		return;

	loadLanguage('GoogleMemberMap');

	$map_html = gmm_profile_map_html((int) $memID);
	if ($map_html === '')
		return;

	// loadCustomFields() will later copy this into print_custom_fields['standard'].
	// Placement 0 is SMF's standard profile field placement.
	$context['custom_fields'][] = array(
		'name' => $txt['gmm_profile_location'],
		'desc' => '',
		'type' => 'text',
		'order' => 9999,
		'input_html' => '',
		'output_html' => $map_html,
		'placement' => 0,
		'colname' => 'gmm_profile_location',
		'value' => '',
		'show_reg' => 0,
	);
}

function gmm_setup_profile_context(&$fields)
{
	global $context, $txt, $modSettings, $scripturl;

	$area = is_string($_REQUEST['area'] ?? null) ? $_REQUEST['area'] : '';
	if ($area !== 'forumprofile' || empty($modSettings['gmm_enabled']) || empty($modSettings['gmm_api_key']))
		return;

	loadLanguage('GoogleMemberMap');

	$show_map = allowedTo('googleMap_view');
	$show_place_link = $show_map && !empty($context['user']['is_owner']) && allowedTo('googleMap_place');
	$map_html = $show_map ? gmm_profile_map_html((int) $context['id_member']) : '';

	if ($show_place_link)
	{
		loadCSSFile('GoogleMemberMap.css');
		$map_html .= '<div class="gmm_profile_pin_link"><a class="button" href="' . $scripturl . '?action=googlemap;sa=place">' . $txt['gmm_set_or_change_pin'] . '</a></div>';
	}

	if ($map_html === '')
		return;

	$html = '<dl class="settings gmm_profile_settings">'
		. '<dt><strong>' . $txt['gmm_profile_location'] . '</strong><br><span class="smalltext">' . $txt['gmm_profile_location_desc'] . '</span></dt>'
		. '<dd>' . $map_html . '</dd>'
		. '</dl>';

	$context['profile_posthtml'] = ($context['profile_posthtml'] ?? '') . $html;
}

function gmm_profile_map_html($id_member)
{
	global $modSettings;

	$marker = gmm_load_member_marker($id_member);
	if ($marker === null)
		return '';
	if (!headers_sent())
		header('Cache-Control: private, no-store');

	loadCSSFile('GoogleMemberMap.css');
	loadJavaScriptFile('GoogleMemberMap.js', array('defer' => true));

	$config = gmm_build_client_config(false);
	$config['profileMode'] = true;
	$config['profileZoom'] = 13;
	$config['profileMarker'] = $marker;

	return '<div class="gmm_profile_map"><div id="gmm_profile_map" class="gmm_profile_map_canvas"></div></div>'
		. '<script>window.GoogleMemberMapProfileConfig=' . gmm_json($config) . ';</script>'
		. '<script>if(typeof window.initGoogleMemberMap!=="function"){window.initGoogleMemberMap=function(){window.GoogleMemberMapPending=true;};}</script>'
		. '<script async src="https://maps.googleapis.com/maps/api/js?key=' . rawurlencode($modSettings['gmm_api_key']) . '&amp;loading=async&amp;v=weekly&amp;callback=initGoogleMemberMap"></script>';
}

function gmm_json($data)
{
	return json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE);
}

/** Return null for missing, malformed, non-finite or out-of-range coordinates. */
function gmm_parse_coordinate($value, $limit)
{
	if ((!is_string($value) && !is_int($value) && !is_float($value)) || !is_numeric($value))
		return null;

	$number = (float) $value;
	return is_finite($number) && $number >= -$limit && $number <= $limit ? $number : null;
}

function gmm_post_string($key, $default = '')
{
	return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : $default;
}

function gmm_post_int($key, $default, $min, $max)
{
	$value = gmm_post_string($key);
	return preg_match('/^-?[0-9]+$/D', $value) ? max($min, min($max, (int) $value)) : $default;
}

/** Remove personal location data when SMF permanently deletes accounts. */
function gmm_delete_members($users)
{
	global $smcFunc;
	$ids = array_values(array_unique(array_filter(array_map('intval', (array) $users), static function ($id) { return $id > 0; })));
	foreach (array_chunk($ids, 500) as $chunk)
		$smcFunc['db_query']('', 'DELETE FROM {db_prefix}google_member_map WHERE id_member IN ({array_int:ids})', array('ids' => $chunk));
}

function gmm_admin_areas(&$admin_areas)
{
	global $txt;
	loadLanguage('GoogleMemberMap');
	if (isset($admin_areas['config']['areas']['modsettings']['subsections']))
		$admin_areas['config']['areas']['modsettings']['subsections']['googlemembermap'] = array($txt['gmm_title']);
}

function gmm_modify_modifications(&$sub_actions)
{
	$sub_actions['googlemembermap'] = 'gmm_settings';
}

function gmm_settings($return_config = false)
{
	global $context, $txt, $scripturl, $modSettings;

	isAllowedTo('admin_forum');
	loadLanguage('GoogleMemberMap');

	if ($return_config)
	{
		return array(
			array('check', 'gmm_enabled'),
			array('text', 'gmm_api_key'),
			array('check', 'gmm_search_enabled'),
			array('select', 'gmm_menu_location', array('main' => $txt['gmm_menu_location_main'], 'members' => $txt['gmm_menu_location_members'])),
			array('select', 'gmm_menu_position', gmm_menu_position_options()),
			array('int', 'gmm_pin_size'),
			array('int', 'gmm_cluster_pin_size'),
			array('select', 'gmm_gender_field', array()),
			array('check', 'gmm_cluster_enabled'),
		);
	}

	loadTemplate('GoogleMemberMap');
	loadCSSFile('GoogleMemberMap.css');

	// Like the gallery settings, use the completed SMF menu, not a hardcoded list.
	if (!isset($context['menu_buttons']))
		setupThemeContext();
	$menu_positions = gmm_menu_position_options();
	$selected_menu_position = gmm_menu_selected_position($menu_positions);

	$fields = gmm_get_custom_fields();
	$field_map = array();
	foreach ($fields as $field)
		$field_map[$field['col_name']] = $field;

	$selected_field = gmm_post_string('gmm_gender_field', trim((string) ($modSettings['gmm_gender_field'] ?? '')));
	if ($selected_field !== '' && !isset($field_map[$selected_field]))
		$selected_field = '';

	$languages = gmm_get_installed_languages();
	$definitions = gmm_get_gender_definitions($selected_field, $field_map, $languages);

	if (isset($_POST['gmm_save']))
	{
		checkSession('post');
		validateToken('gmm-settings');

		$map_types = array('ROADMAP', 'SATELLITE', 'HYBRID', 'TERRAIN');
		$map_type = isset($_POST['gmm_map_type']) && in_array($_POST['gmm_map_type'], $map_types, true) ? $_POST['gmm_map_type'] : 'ROADMAP';
		$posted_position = $_POST['gmm_menu_position'] ?? $selected_menu_position;
		$menu_position = is_string($posted_position) && isset($menu_positions[$posted_position]) ? $posted_position : 'default';
		$menu_location = ($_POST['gmm_menu_location'] ?? '') === 'members' ? 'members' : 'main';
		$field = $selected_field;
		$default_lat = gmm_parse_coordinate($_POST['gmm_default_lat'] ?? null, 90);
		$default_lng = gmm_parse_coordinate($_POST['gmm_default_lng'] ?? null, 180);
		if ($default_lat === null || $default_lng === null)
			fatal_lang_error('gmm_invalid_coordinates', false);

		$saved_defs = gmm_get_saved_gender_definitions();
		$current_defs = gmm_get_gender_definitions($field, $field_map, $languages);
		foreach ($current_defs as $key => $def)
		{
			$colors = is_array($_POST['gmm_gender_color'] ?? null) ? $_POST['gmm_gender_color'] : array();
			$color = gmm_validate_color($colors[$key] ?? '', $def['color']);
			$labels = array();
			foreach ($languages as $lang_id => $lang)
			{
				$posted_labels = $_POST['gmm_gender_label'] ?? array();
				$label = is_array($posted_labels) && is_array($posted_labels[$key] ?? null) && is_string($posted_labels[$key][$lang_id] ?? null) ? trim($posted_labels[$key][$lang_id]) : ($def['labels'][$lang_id] ?? '');
				$label = function_exists('mb_substr') ? mb_substr($label, 0, 80, 'UTF-8') : (preg_match('/^.{0,80}/us', $label, $part) ? $part[0] : '');
				$labels[$lang_id] = $label;
			}
			$saved_defs[$key] = array('value' => $def['value'], 'color' => $color, 'labels' => $labels);
		}

		$updates = array(
			'gmm_enabled' => empty($_POST['gmm_enabled']) ? '0' : '1',
			'gmm_api_key' => gmm_post_string('gmm_api_key', $modSettings['gmm_api_key'] ?? ''),
			'gmm_search_enabled' => empty($_POST['gmm_search_enabled']) ? '0' : '1',
			'gmm_menu_position' => $menu_position,
			'gmm_menu_location' => $menu_location,
			'settings_updated' => time(),
			'gmm_default_lat' => (string) $default_lat,
			'gmm_default_lng' => (string) $default_lng,
			'gmm_default_zoom' => (string) gmm_post_int('gmm_default_zoom', 4, 1, 20),
			'gmm_map_type' => $map_type,
			'gmm_legend' => empty($_POST['gmm_legend']) ? '0' : '1',
			'gmm_pin_size' => (string) gmm_post_int('gmm_pin_size', 28, 16, 64),
			'gmm_cluster_pin_size' => (string) gmm_post_int('gmm_cluster_pin_size', 48, 24, 96),
			'gmm_gender_enabled' => empty($_POST['gmm_gender_enabled']) ? '0' : '1',
			'gmm_gender_field' => $field,
			'gmm_gender_definitions' => json_encode($saved_defs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE),
			'gmm_neutral_color' => gmm_validate_color($_POST['gmm_neutral_color'] ?? '', '#6b7280'),
			'gmm_cluster_enabled' => empty($_POST['gmm_cluster_enabled']) ? '0' : '1',
			'gmm_cluster_min' => (string) gmm_post_int('gmm_cluster_min', 3, 2, 100000),
			'gmm_cluster_grid' => (string) gmm_post_int('gmm_cluster_grid', 50, 20, 200),
			'gmm_cluster_color' => gmm_validate_color($_POST['gmm_cluster_color'] ?? '', '#2f6fae'),
		);
		updateSettings($updates);
		$_SESSION['adm-save'] = true;
		redirectexit('action=admin;area=modsettings;sa=googlemembermap');
	}

	createToken('gmm-settings');
	$context['page_title'] = $txt['gmm_settings'];
	$context['sub_template'] = 'gmm_admin_settings';
	$context['post_url'] = $scripturl . '?action=admin;area=modsettings;sa=googlemembermap';
	$context['settings_title'] = $txt['gmm_settings'];
	$context['gmm_admin'] = array(
		'menu_positions' => $menu_positions,
		'menu_position' => $selected_menu_position,
		'fields' => $fields,
		'selected_field' => $selected_field,
		'languages' => $languages,
		'definitions' => $definitions,
		'neutral_color' => gmm_validate_color($modSettings['gmm_neutral_color'] ?? '', '#6b7280'),
		'cluster_color' => gmm_validate_color($modSettings['gmm_cluster_color'] ?? '', '#2f6fae'),
	);
}

function gmm_get_custom_fields()
{
	global $smcFunc;
	$fields = array();
	$request = $smcFunc['db_query']('', '
		SELECT id_field, col_name, field_name, field_type, field_options
		FROM {db_prefix}custom_fields
		WHERE active = {int:active}
			AND private = {int:public}
			AND field_type IN ({array_string:types})
		ORDER BY field_order, id_field', array('active' => 1, 'public' => 0, 'types' => array('select', 'radio')));
	while ($row = $smcFunc['db_fetch_assoc']($request))
	{
		$row['options'] = $row['field_options'] === '' ? array() : explode(',', $row['field_options']);
		$fields[] = $row;
	}
	$smcFunc['db_free_result']($request);
	return $fields;
}

function gmm_get_installed_languages()
{
	global $context;
	$old_languages = isset($context['languages']) ? $context['languages'] : null;
	getLanguages(false);
	$languages = array();
	foreach ($context['languages'] as $lang)
		$languages[$lang['filename']] = array('id' => $lang['filename'], 'name' => $lang['name']);
	if ($old_languages !== null)
		$context['languages'] = $old_languages;
	else
		unset($context['languages']);
	return $languages;
}

function gmm_gender_key($value)
{
	return 'g_' . hash('sha256', (string) $value);
}

function gmm_get_saved_gender_definitions()
{
	global $modSettings;
	if (empty($modSettings['gmm_gender_definitions']))
		return array();
	$data = json_decode($modSettings['gmm_gender_definitions'], true);
	return is_array($data) ? $data : array();
}

function gmm_default_gender_color($index)
{
	$palette = array('#2563eb', '#db2777', '#7c3aed', '#059669', '#d97706', '#0891b2', '#dc2626', '#4f46e5', '#65a30d', '#9333ea');
	return $palette[$index % count($palette)];
}

function gmm_get_gender_definitions($selected_field, $field_map = null, $languages = null)
{
	if ($field_map === null)
	{
		$field_map = array();
		foreach (gmm_get_custom_fields() as $field)
			$field_map[$field['col_name']] = $field;
	}
	if ($languages === null)
		$languages = gmm_get_installed_languages();
	if ($selected_field === '' || !isset($field_map[$selected_field]))
		return array();

	$saved = gmm_get_saved_gender_definitions();
	$result = array();
	foreach ($field_map[$selected_field]['options'] as $index => $value)
	{
		$value = trim((string) $value);
		if ($value === '')
			continue;
		$key = gmm_gender_key($value);
		$stored = isset($saved[$key]) && is_array($saved[$key]) ? $saved[$key] : array();
		$labels = array();
		foreach ($languages as $lang_id => $lang)
			$labels[$lang_id] = isset($stored['labels'][$lang_id]) ? (string) $stored['labels'][$lang_id] : $value;
		$result[$key] = array(
			'key' => $key,
			'value' => $value,
			'color' => gmm_validate_color($stored['color'] ?? '', gmm_default_gender_color($index)),
			'labels' => $labels,
		);
	}
	return $result;
}

function gmm_validate_color($color, $fallback)
{
	$color = is_string($color) ? trim($color) : '';
	if (preg_match('~^#[0-9a-fA-F]{6}$~', $color))
		return strtolower($color);
	return strtolower($fallback);
}

function gmm_current_language()
{
	global $user_info, $language;
	if (!empty($user_info['language']))
		return $user_info['language'];
	return !empty($language) ? $language : 'english';
}

function gmm_gender_label($definition, $lang_id = null)
{
	global $language;
	if ($lang_id === null)
		$lang_id = gmm_current_language();
	$labels = isset($definition['labels']) && is_array($definition['labels']) ? $definition['labels'] : array();
	foreach (array_unique(array($lang_id, $language ?? '', 'english')) as $candidate)
		if ($candidate !== '' && !empty($labels[$candidate]))
			return $labels[$candidate];
	return (string) ($definition['value'] ?? '');
}

function gmm_main()
{
	global $context, $txt, $modSettings, $scripturl;

	loadLanguage('GoogleMemberMap');
	if (empty($modSettings['gmm_enabled']))
		fatal_lang_error('gmm_disabled', false);
	isAllowedTo('googleMap_view');

	$sa = is_string($_REQUEST['sa'] ?? null) ? $_REQUEST['sa'] : 'map';
	if ($sa === 'member')
		return gmm_member_details();
	if ($sa !== 'map' && $sa !== 'place')
		fatal_lang_error('no_access', false);

	header('Cache-Control: private, no-store');
	loadTemplate('GoogleMemberMap');
	loadCSSFile('GoogleMemberMap.css');
	loadJavaScriptFile('GoogleMemberMap.js', array('defer' => true));
	if ($sa === 'map' && !empty($modSettings['gmm_cluster_enabled']))
		loadJavaScriptFile('GoogleMemberMap.clusterer.js', array('defer' => true, 'order_pos' => 2990));

	$context['linktree'][] = array('url' => $scripturl . '?action=googlemap', 'name' => $txt['gmm_menu_title']);
	if ($sa === 'place')
		return gmm_place_pin();

	$context['page_title'] = $txt['gmm_title'];
	$context['sub_template'] = 'gmm_map';
	$context['gmm_markers'] = gmm_load_markers();
	$context['gmm_config'] = gmm_build_client_config(false);
	$context['gmm_config']['memberDetailsUrl'] = $scripturl . '?action=googlemap;sa=member;u=';
	$context['gmm_legend'] = gmm_build_legend();
}

function gmm_place_pin()
{
	global $context, $txt, $user_info, $smcFunc, $modSettings;
	isAllowedTo('googleMap_place');
	if ($user_info['is_guest'])
		fatal_lang_error('no_access', false);

	if (isset($_POST['gmm_save_pin']) || isset($_POST['gmm_remove']))
	{
		checkSession('post');
		validateToken('gmm-pin');
		$lat = gmm_parse_coordinate($_POST['gmm_lat'] ?? null, 90);
		$lng = gmm_parse_coordinate($_POST['gmm_lng'] ?? null, 180);
		$remove = ($_POST['gmm_remove'] ?? null) === '1';
		if ($remove)
			$smcFunc['db_query']('', 'DELETE FROM {db_prefix}google_member_map WHERE id_member = {int:id}', array('id' => $user_info['id']));
		else
		{
			if ($lat === null || $lng === null || ($_POST['gmm_save_pin'] ?? null) !== '1')
				fatal_lang_error('gmm_invalid_coordinates', false);
			$smcFunc['db_insert']('replace', '{db_prefix}google_member_map',
				array('id_member' => 'int', 'latitude' => 'float', 'longitude' => 'float', 'pindate' => 'int'),
				array($user_info['id'], $lat, $lng, time()), array('id_member'));
		}
		redirectexit('action=googlemap;sa=place;saved=1');
	}

	createToken('gmm-pin');
	$context['linktree'][] = array('name' => $txt['gmm_place_title']);
	$context['page_title'] = $txt['gmm_place_title'];
	$context['sub_template'] = 'gmm_place';
	$context['gmm_pin'] = gmm_get_member_pin($user_info['id']);
	$context['gmm_config'] = gmm_build_client_config(true);
	$context['gmm_config']['searchEnabled'] = !empty($modSettings['gmm_search_enabled']);
	$context['gmm_saved'] = isset($_GET['saved']);
}

function gmm_get_member_pin($id_member)
{
	global $smcFunc;
	$request = $smcFunc['db_query']('', '
		SELECT latitude, longitude, pindate
		FROM {db_prefix}google_member_map
		WHERE id_member = {int:id} AND pindate > 0
		LIMIT 1', array('id' => (int) $id_member));
	$row = $smcFunc['db_fetch_assoc']($request);
	$smcFunc['db_free_result']($request);
	if ($row && gmm_parse_coordinate($row['latitude'], 90) !== null && gmm_parse_coordinate($row['longitude'], 180) !== null)
		return $row;
	return array('latitude' => 0, 'longitude' => 0, 'pindate' => 0);
}

/** Only public, active select/radio fields are ever queried for marker categories. */
function gmm_load_markers($id_member = null)
{
	global $smcFunc, $modSettings;

	$params = array('blank' => '', 'active' => 1);
	$join = '';
	$select_gender = ', {string:blank} AS gender_value';
	$gender_field = !empty($modSettings['gmm_gender_enabled']) && gmm_get_active_gender_definitions() ? trim((string) ($modSettings['gmm_gender_field'] ?? '')) : '';
	if ($gender_field !== '')
	{
		$join = ' LEFT JOIN {db_prefix}custom_fields AS cf ON (cf.col_name = {string:gender_field} AND cf.active = {int:active} AND cf.private = {int:public} AND cf.field_type IN ({array_string:types}))
			LEFT JOIN {db_prefix}themes AS gt ON (cf.id_field IS NOT NULL AND gt.id_member = m.id_member AND gt.id_theme = {int:theme} AND gt.variable = {string:gender_field})';
		$select_gender = ', COALESCE(gt.value, {string:blank}) AS gender_value';
		$params['theme'] = 1;
		$params['public'] = 0;
		$params['types'] = array('select', 'radio');
		$params['gender_field'] = $gender_field;
	}
	$where = ' WHERE p.pindate > 0 AND m.is_activated = {int:active}';
	if ($id_member !== null)
	{
		$where .= ' AND p.id_member = {int:id}';
		$params['id'] = (int) $id_member;
	}
	$request = $smcFunc['db_query']('', '
		SELECT p.id_member, p.latitude, p.longitude, m.real_name' . $select_gender . '
		FROM {db_prefix}google_member_map AS p
			INNER JOIN {db_prefix}members AS m ON (m.id_member = p.id_member)' . $join . $where . '
		ORDER BY p.pindate DESC' . ($id_member !== null ? ' LIMIT 1' : ''), $params);

	$markers = array();
	while ($row = $smcFunc['db_fetch_assoc']($request))
	{
		$lat = gmm_parse_coordinate($row['latitude'], 90);
		$lng = gmm_parse_coordinate($row['longitude'], 180);
		if ($lat === null || $lng === null)
			continue;
		$markers[] = array(
			'id' => (int) $row['id_member'],
			'name' => html_entity_decode((string) $row['real_name'], ENT_QUOTES, 'UTF-8'),
			'lat' => $lat,
			'lng' => $lng,
			'gender' => gmm_gender_type($row['gender_value']),
		);
	}
	$smcFunc['db_free_result']($request);
	return $markers;
}

function gmm_load_member_marker($id_member)
{
	$markers = gmm_load_markers($id_member);
	return $markers[0] ?? null;
}

/** Only URLs suitable for image elements are returned, never raw group HTML. */
function gmm_image_url($url)
{
	if (!is_string($url))
		return '';
	$url = trim(html_entity_decode($url, ENT_QUOTES, 'UTF-8'));
	if ($url === '' || preg_match('/[\x00-\x20\x7f]/', $url) || strpos($url, '\\') !== false)
		return '';
	if (preg_match('~^https?://~i', $url) || (strpos($url, '/') === 0 && strpos($url, '//') !== 0))
		return $url;
	return '';
}

function gmm_group_icon_urls($html)
{
	$urls = array();
	if (!is_string($html))
		return $urls;
	// Extract only the src attribute from image elements. Do not copy any markup,
	// event handlers, style attributes or other user-controlled HTML into the DOM.
	if (preg_match_all('~<img\b[^>]*?\s+src\s*=\s*(["\'])(.*?)\1[^>]*>~is', $html, $matches))
		foreach (array_slice($matches[2], 0, 30) as $url)
		{
			$url = gmm_image_url($url);
			if ($url !== '')
				$urls[] = $url;
		}
	return $urls;
}

function gmm_member_details()
{
	global $smcFunc, $memberContext, $settings, $scripturl, $user_info, $modSettings, $options;

	// This separate read-only endpoint inherits the map permission and rechecks it.
	isAllowedTo('googleMap_view');
	$id = $_GET['u'] ?? null;
	if ((!is_string($id) && !is_int($id)) || !ctype_digit((string) $id) || (int) $id <= 0)
		return gmm_send_json(array(), 404);

	$id = (int) $id;
	$request = $smcFunc['db_query']('', '
		SELECT m.show_online FROM {db_prefix}google_member_map AS p
			INNER JOIN {db_prefix}members AS m ON (m.id_member = p.id_member)
		WHERE p.id_member = {int:id} AND p.pindate > 0 AND m.is_activated = {int:active}
			AND p.latitude BETWEEN -90 AND 90 AND p.longitude BETWEEN -180 AND 180
		LIMIT 1', array('id' => $id, 'active' => 1));
	$row = $smcFunc['db_fetch_assoc']($request);
	$smcFunc['db_free_result']($request);
	if (!$row)
		return gmm_send_json(array(), 404);

	$can_view_profile = allowedTo('profile_view') || (int) $user_info['id'] === $id;
	$default_avatar = gmm_image_url(rtrim($settings['default_images_url'] ?? $settings['images_url'] ?? '', '/') . '/default_avatar.png');
	if (!$can_view_profile)
		return gmm_send_json(array('profile' => '', 'group' => '', 'groupIcons' => array(), 'avatar' => $default_avatar, 'defaultAvatar' => $default_avatar, 'online' => null));

	// Use SMF's member context, accepting both its array result and global context.
	loadMemberData(array($id), false, 'normal');
	$loaded = loadMemberContext($id, false);
	$member = is_array($loaded) ? $loaded : ($memberContext[$id] ?? array());
	if (!is_array($member) || !$member)
		return gmm_send_json(array(), 404);

	$avatar = '';
	if ((!isset($modSettings['show_user_images']) || !empty($modSettings['show_user_images'])) && empty($options['show_no_avatars']))
	{
		$avatar = gmm_image_url($member['avatar']['url'] ?? '');
		if ($avatar === '')
			$avatar = gmm_image_url($member['avatar']['href'] ?? '');
	}
	$result = array(
		'profile' => $scripturl . '?action=profile;u=' . $id,
		'group' => html_entity_decode((string) (!empty($member['group']) ? $member['group'] : ($member['post_group'] ?? '')), ENT_QUOTES, 'UTF-8'),
		'groupIcons' => gmm_group_icon_urls($member['group_icons'] ?? ''),
		'avatar' => $avatar !== '' ? $avatar : $default_avatar,
		'defaultAvatar' => $default_avatar,
		'online' => !empty($row['show_online']) ? !empty($member['online']['is_online']) : null,
	);
	return gmm_send_json($result);
}

function gmm_send_json($data, $status = 200)
{
	http_response_code($status);
	header('Content-Type: application/json; charset=UTF-8');
	header('Cache-Control: private, no-store');
	header('X-Content-Type-Options: nosniff');
	if (ob_get_level() > 0 && (ob_get_status()['flags'] & PHP_OUTPUT_HANDLER_CLEANABLE))
		ob_clean();
	echo gmm_json($data);
	exit;
}

function gmm_get_active_gender_definitions()
{
	global $modSettings;
	static $cache = null;
	if ($cache !== null)
		return $cache;
	$field = trim((string) ($modSettings['gmm_gender_field'] ?? ''));
	if (empty($modSettings['gmm_gender_enabled']) || $field === '')
		return $cache = array();
	$field_map = array();
	foreach (gmm_get_custom_fields() as $custom_field)
		$field_map[$custom_field['col_name']] = $custom_field;
	$cache = isset($field_map[$field]) ? gmm_get_gender_definitions($field, $field_map, gmm_get_installed_languages()) : array();
	return $cache;
}

function gmm_gender_type($value)
{
	global $modSettings;
	$value = trim((string) $value);
	if ($value === '' || empty($modSettings['gmm_gender_enabled']))
		return 'neutral';
	$definitions = gmm_get_active_gender_definitions();
	$key = gmm_gender_key($value);
	return isset($definitions[$key]) ? $key : 'neutral';
}

function gmm_svg_data_uri($color, $cluster = false)
{
	$color = gmm_validate_color($color, $cluster ? '#2f6fae' : '#6b7280');
	if ($cluster)
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48"><circle cx="24" cy="24" r="22" fill="' . $color . '" fill-opacity=".88" stroke="#fff" stroke-width="3"/></svg>';
	else
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="40" viewBox="0 0 28 40"><path fill="' . $color . '" stroke="#fff" stroke-width="2" d="M14 1C6.8 1 1 6.8 1 14c0 10 13 25 13 25s13-15 13-25C27 6.8 21.2 1 14 1z"/><circle cx="14" cy="14" r="5" fill="#fff"/></svg>';
	return 'data:image/svg+xml;base64,' . base64_encode($svg);
}

function gmm_build_client_config($place_mode)
{
	global $modSettings, $txt;
	$icons = array('neutral' => gmm_svg_data_uri($modSettings['gmm_neutral_color'] ?? '#6b7280'));
	if (!empty($modSettings['gmm_gender_enabled']) && !empty($modSettings['gmm_gender_field']))
	{
		$active = gmm_get_active_gender_definitions();
		foreach ($active as $key => $def)
		{
			$icons[$key] = gmm_svg_data_uri($def['color']);
		}
	}
	$icons['cluster'] = gmm_svg_data_uri($modSettings['gmm_cluster_color'] ?? '#2f6fae', true);

	return array(
		'placeMode' => (bool) $place_mode,
		'defaultLat' => gmm_parse_coordinate($modSettings['gmm_default_lat'] ?? 0, 90) ?? 0,
		'defaultLng' => gmm_parse_coordinate($modSettings['gmm_default_lng'] ?? 0, 180) ?? 0,
		'defaultZoom' => max(1, min(20, (int) ($modSettings['gmm_default_zoom'] ?? 4))),
		'mapType' => (string) ($modSettings['gmm_map_type'] ?? 'ROADMAP'),
		'cluster' => !empty($modSettings['gmm_cluster_enabled']),
		'clusterMin' => max(2, (int) ($modSettings['gmm_cluster_min'] ?? 3)),
		'clusterGrid' => max(20, (int) ($modSettings['gmm_cluster_grid'] ?? 50)),
		'genderEnabled' => !empty($modSettings['gmm_gender_enabled']),
		'pinSize' => max(16, min(64, (int) ($modSettings['gmm_pin_size'] ?? 28))),
		'clusterPinSize' => max(24, min(96, (int) ($modSettings['gmm_cluster_pin_size'] ?? 48))),
		'memberSearchNoResults' => isset($txt['gmm_member_search_no_results']) ? $txt['gmm_member_search_no_results'] : 'No members found.',
		'icons' => $icons,
	);
}

function gmm_build_legend()
{
	global $modSettings;
	$legend = array();
	if (!empty($modSettings['gmm_gender_enabled']))
		foreach (gmm_get_active_gender_definitions() as $key => $def)
			$legend[] = array('label' => gmm_gender_label($def), 'icon' => gmm_svg_data_uri($def['color']));
	return $legend;
}
