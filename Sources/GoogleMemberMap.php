<?php

/**
 * Google Member Map for SMF 2.1
 *
 * @package GoogleMemberMap
 * @version 1.2.11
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

function gmm_load_theme()
{
	loadCSSFile('GoogleMemberMap.css');
}

function gmm_menu_buttons(&$buttons)
{
	global $txt, $scripturl, $modSettings, $settings;

	loadLanguage('GoogleMemberMap');
	if (empty($modSettings['gmm_enabled']) || !allowedTo('googleMap_view'))
		return;

	$new = array(
		'googlemap' => array(
			'title' => $txt['gmm_menu_title'],
			'href' => $scripturl . '?action=googlemap',
			'show' => true,
			'icon' => 'googlemembermap.png',
			'sub_buttons' => array(),
		),
	);

	$after = !empty($modSettings['gmm_menu_after']) ? $modSettings['gmm_menu_after'] : 'members';
	$result = array();
	$inserted = false;
	foreach ($buttons as $key => $button)
	{
		$result[$key] = $button;
		if ($key === $after)
		{
			$result += $new;
			$inserted = true;
		}
	}
	if (!$inserted)
		$result += $new;
	$buttons = $result;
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

	$pin = gmm_get_member_pin((int) $memID);
	if (empty($pin['pindate']))
		return;

	$marker = gmm_load_member_marker((int) $memID);
	if ($marker === null)
		return;

	loadCSSFile('GoogleMemberMap.css');
	loadJavaScriptFile('GoogleMemberMap.js', array('defer' => true));

	$config = gmm_build_client_config(false);
	$config['profileMode'] = true;
	$config['profileZoom'] = 13;
	$config['profileMarker'] = $marker;

	$map_html = '<div class="gmm_profile_map"><div id="gmm_profile_map" class="gmm_profile_map_canvas"></div></div>'
		. '<script>window.GoogleMemberMapProfileConfig=' . json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';</script>'
		. '<script>if(typeof window.initGoogleMemberMap!=="function"){window.initGoogleMemberMap=function(){window.GoogleMemberMapPending=true;};}</script>'
		. '<script async src="https://maps.googleapis.com/maps/api/js?key=' . rawurlencode($modSettings['gmm_api_key']) . '&callback=initGoogleMemberMap"></script>';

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

	$area = isset($_REQUEST['area']) ? (string) $_REQUEST['area'] : '';
	if ($area !== 'forumprofile' || empty($modSettings['gmm_enabled']) || empty($modSettings['gmm_api_key']))
		return;

	loadLanguage('GoogleMemberMap');

	$show_map = allowedTo('googleMap_view');
	$show_place_link = !empty($context['user']['is_owner']) && allowedTo('googleMap_place');
	if (!$show_map && !$show_place_link)
		return;

	$map_html = '';

	if ($show_map)
	{
		$pin = gmm_get_member_pin((int) $context['id_member']);
		if (!empty($pin['pindate']))
		{
			$marker = gmm_load_member_marker((int) $context['id_member']);
			if ($marker !== null)
			{
				loadCSSFile('GoogleMemberMap.css');
				loadJavaScriptFile('GoogleMemberMap.js', array('defer' => true));

				$config = gmm_build_client_config(false);
				$config['profileMode'] = true;
				$config['profileZoom'] = 13;
				$config['profileMarker'] = $marker;

				$map_html .= '<div class="gmm_profile_map"><div id="gmm_profile_map" class="gmm_profile_map_canvas"></div></div>'
					. '<script>window.GoogleMemberMapProfileConfig=' . json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';</script>'
					. '<script>if(typeof window.initGoogleMemberMap!=="function"){window.initGoogleMemberMap=function(){window.GoogleMemberMapPending=true;};}</script>'
					. '<script async src="https://maps.googleapis.com/maps/api/js?key=' . rawurlencode($modSettings['gmm_api_key']) . '&callback=initGoogleMemberMap"></script>';
			}
		}
	}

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

	$context['profile_posthtml'] .= $html;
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
			array('int', 'gmm_pin_size'),
			array('int', 'gmm_cluster_pin_size'),
			array('select', 'gmm_gender_field', array()),
			array('check', 'gmm_cluster_enabled'),
		);
	}

	loadTemplate('GoogleMemberMap');
	loadCSSFile('GoogleMemberMap.css');

	$fields = gmm_get_custom_fields();
	$field_map = array();
	foreach ($fields as $field)
		$field_map[$field['col_name']] = $field;

	$selected_field = isset($_POST['gmm_gender_field']) ? trim((string) $_POST['gmm_gender_field']) : trim((string) ($modSettings['gmm_gender_field'] ?? ''));
	if ($selected_field !== '' && !isset($field_map[$selected_field]))
		$selected_field = '';

	$languages = gmm_get_installed_languages();
	$definitions = gmm_get_gender_definitions($selected_field, $field_map, $languages);

	if (isset($_POST['gmm_save']))
	{
		checkSession('post');
		validateToken('gmm-settings');

		$map_types = array('ROADMAP', 'SATELLITE', 'HYBRID', 'TERRAIN');
		$menu_after = array('home', 'search', 'members', 'calendar', 'profile');
		$map_type = isset($_POST['gmm_map_type']) && in_array($_POST['gmm_map_type'], $map_types, true) ? $_POST['gmm_map_type'] : 'ROADMAP';
		$menu = isset($_POST['gmm_menu_after']) && in_array($_POST['gmm_menu_after'], $menu_after, true) ? $_POST['gmm_menu_after'] : 'members';
		$field = isset($_POST['gmm_gender_field']) && isset($field_map[$_POST['gmm_gender_field']]) ? $_POST['gmm_gender_field'] : '';

		$saved_defs = gmm_get_saved_gender_definitions();
		$current_defs = gmm_get_gender_definitions($field, $field_map, $languages);
		foreach ($current_defs as $key => $def)
		{
			$color = isset($_POST['gmm_gender_color'][$key]) ? gmm_validate_color($_POST['gmm_gender_color'][$key], $def['color']) : $def['color'];
			$labels = array();
			foreach ($languages as $lang_id => $lang)
			{
				$label = isset($_POST['gmm_gender_label'][$key][$lang_id]) ? trim((string) $_POST['gmm_gender_label'][$key][$lang_id]) : '';
				$labels[$lang_id] = $label;
			}
			$saved_defs[$key] = array('value' => $def['value'], 'color' => $color, 'labels' => $labels);
		}

		$updates = array(
			'gmm_enabled' => empty($_POST['gmm_enabled']) ? '0' : '1',
			'gmm_api_key' => trim((string) ($_POST['gmm_api_key'] ?? '')),
			'gmm_search_enabled' => empty($_POST['gmm_search_enabled']) ? '0' : '1',
			'gmm_menu_after' => $menu,
			'gmm_default_lat' => (string) max(-90, min(90, (float) ($_POST['gmm_default_lat'] ?? 0))),
			'gmm_default_lng' => (string) max(-180, min(180, (float) ($_POST['gmm_default_lng'] ?? 0))),
			'gmm_default_zoom' => (string) max(1, min(20, (int) ($_POST['gmm_default_zoom'] ?? 4))),
			'gmm_map_type' => $map_type,
			'gmm_legend' => empty($_POST['gmm_legend']) ? '0' : '1',
			'gmm_pin_size' => (string) max(16, min(64, (int) ($_POST['gmm_pin_size'] ?? 28))),
			'gmm_cluster_pin_size' => (string) max(24, min(96, (int) ($_POST['gmm_cluster_pin_size'] ?? 48))),
			'gmm_gender_enabled' => empty($_POST['gmm_gender_enabled']) ? '0' : '1',
			'gmm_gender_field' => $field,
			'gmm_gender_definitions' => json_encode($saved_defs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
			'gmm_neutral_color' => gmm_validate_color($_POST['gmm_neutral_color'] ?? '', '#6b7280'),
			'gmm_cluster_enabled' => empty($_POST['gmm_cluster_enabled']) ? '0' : '1',
			'gmm_cluster_min' => (string) max(2, (int) ($_POST['gmm_cluster_min'] ?? 3)),
			'gmm_cluster_grid' => (string) max(20, min(200, (int) ($_POST['gmm_cluster_grid'] ?? 50))),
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
			AND field_type IN ({array_string:types})
		ORDER BY field_order, id_field', array('active' => 1, 'types' => array('select', 'radio')));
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
	$color = trim((string) $color);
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

	if (empty($modSettings['gmm_enabled']))
		fatal_lang_error('gmm_disabled', false);

	isAllowedTo('googleMap_view');
	loadLanguage('GoogleMemberMap');
	loadTemplate('GoogleMemberMap');
	loadCSSFile('GoogleMemberMap.css');
	loadJavaScriptFile('markerclusterer_compiled.js', array('defer' => true));
	loadJavaScriptFile('GoogleMemberMap.js', array('defer' => true));

	$sa = isset($_REQUEST['sa']) ? $_REQUEST['sa'] : 'map';

	// Extend SMF's native linktree. SMF already supplies the Home entry.
	$context['linktree'][] = array(
		'url' => $scripturl . '?action=googlemap',
		'name' => $txt['gmm_menu_title'],
	);

	if ($sa === 'place')
		return gmm_place_pin();
	if ($sa === 'kml')
		return gmm_kml();

	$context['page_title'] = $txt['gmm_title'];
	$context['sub_template'] = 'gmm_map';
	$context['gmm_markers'] = gmm_load_markers();
	$context['gmm_config'] = gmm_build_client_config(false);
}

function gmm_place_pin()
{
	global $context, $txt, $user_info, $smcFunc;
	isAllowedTo('googleMap_place');
	if ($user_info['is_guest'])
		fatal_lang_error('no_access', false);

	if (isset($_POST['gmm_save_pin']) || isset($_POST['gmm_remove']))
	{
		checkSession('post');
		validateToken('gmm-pin');
		$lat = isset($_POST['gmm_lat']) ? (float) $_POST['gmm_lat'] : 0.0;
		$lng = isset($_POST['gmm_lng']) ? (float) $_POST['gmm_lng'] : 0.0;
		$remove = !empty($_POST['gmm_remove']);
		if ($remove)
			$smcFunc['db_query']('', 'DELETE FROM {db_prefix}google_member_map WHERE id_member = {int:id}', array('id' => $user_info['id']));
		else
		{
			if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180)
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
		WHERE id_member = {int:id}
		LIMIT 1', array('id' => (int) $id_member));
	$row = $smcFunc['db_fetch_assoc']($request);
	$smcFunc['db_free_result']($request);
	return $row ?: array('latitude' => 0, 'longitude' => 0, 'pindate' => 0);
}

function gmm_add_member_context_to_markers(&$markers)
{
	global $modSettings;

	if (empty($markers))
		return;

	$ids = array();
	foreach ($markers as $marker)
		if (!empty($marker['id']))
			$ids[] = (int) $marker['id'];

	$ids = array_values(array_unique($ids));
	if (empty($ids))
		return;

	// Let SMF build group icons and avatar URLs exactly as it does elsewhere.
	loadMemberData($ids, false, 'normal');

	foreach ($markers as &$marker)
	{
		$id_member = (int) ($marker['id'] ?? 0);
		if ($id_member <= 0)
			continue;

		$member = loadMemberContext($id_member, false);
		if (empty($member) || !is_array($member))
			continue;

		$marker['name'] = isset($member['name']) ? (string) $member['name'] : (string) ($marker['name'] ?? '');
		$marker['profile'] = isset($member['href']) ? (string) $member['href'] : (string) ($marker['profile'] ?? '');
		$marker['group'] = !empty($member['group']) ? (string) $member['group'] : (!empty($member['post_group']) ? (string) $member['post_group'] : '');
		$marker['groupIcons'] = !empty($member['group_icons']) ? (string) $member['group_icons'] : '';
		$marker['avatar'] = !empty($member['avatar']['url']) ? (string) $member['avatar']['url'] : (!empty($modSettings['avatar_url']) ? $modSettings['avatar_url'] . '/default.png' : '');
		$marker['online'] = !empty($member['online']['is_online']);
	}
	unset($marker);
}

function gmm_load_member_marker($id_member)
{
	global $smcFunc, $modSettings, $scripturl;

	$gender_field = !empty($modSettings['gmm_gender_enabled']) ? trim((string) ($modSettings['gmm_gender_field'] ?? '')) : '';
	$params = array('id' => (int) $id_member, 'blank' => '');
	$join = '';
	$select_gender = ', {string:blank} AS gender_value';

	if ($gender_field !== '')
	{
		$join = ' LEFT JOIN {db_prefix}themes AS gt ON (gt.id_member = m.id_member AND gt.id_theme = {int:theme} AND gt.variable = {string:gender_field})';
		$select_gender = ', COALESCE(gt.value, {string:blank}) AS gender_value';
		$params['theme'] = 1;
		$params['gender_field'] = $gender_field;
	}

	$request = $smcFunc['db_query']('', '
		SELECT p.id_member, p.latitude, p.longitude, p.pindate, m.real_name' . $select_gender . '
		FROM {db_prefix}google_member_map AS p
			INNER JOIN {db_prefix}members AS m ON (m.id_member = p.id_member)' . $join . '
		WHERE p.id_member = {int:id}
		LIMIT 1', $params);
	$row = $smcFunc['db_fetch_assoc']($request);
	$smcFunc['db_free_result']($request);

	if (!$row)
		return null;

	$markers = array(array(
		'id' => (int) $row['id_member'],
		'name' => $row['real_name'],
		'profile' => $scripturl . '?action=profile;u=' . (int) $row['id_member'],
		'lat' => (float) $row['latitude'],
		'lng' => (float) $row['longitude'],
		'gender' => gmm_gender_type($row['gender_value']),
	));
	gmm_add_member_context_to_markers($markers);

	return $markers[0];
}

function gmm_load_markers()
{
	global $smcFunc, $modSettings, $scripturl;
	$gender_field = !empty($modSettings['gmm_gender_enabled']) ? trim((string) ($modSettings['gmm_gender_field'] ?? '')) : '';
	$params = array('blank' => '');
	$join = '';
	$select_gender = ', {string:blank} AS gender_value';
	if ($gender_field !== '')
	{
		$join = ' LEFT JOIN {db_prefix}themes AS gt ON (gt.id_member = m.id_member AND gt.id_theme = {int:theme} AND gt.variable = {string:gender_field})';
		$select_gender = ', COALESCE(gt.value, {string:blank}) AS gender_value';
		$params['theme'] = 1;
		$params['gender_field'] = $gender_field;
	}
	$request = $smcFunc['db_query']('', '
		SELECT p.id_member, p.latitude, p.longitude, p.pindate, m.real_name' . $select_gender . '
		FROM {db_prefix}google_member_map AS p
			INNER JOIN {db_prefix}members AS m ON (m.id_member = p.id_member)' . $join . '
		ORDER BY p.pindate DESC', $params);
	$markers = array();
	while ($row = $smcFunc['db_fetch_assoc']($request))
	{
		$markers[] = array(
			'id' => (int) $row['id_member'],
			'name' => $row['real_name'],
			'profile' => $scripturl . '?action=profile;u=' . (int) $row['id_member'],
			'lat' => (float) $row['latitude'],
			'lng' => (float) $row['longitude'],
			'gender' => gmm_gender_type($row['gender_value']),
		);
	}
	$smcFunc['db_free_result']($request);
	gmm_add_member_context_to_markers($markers);
	return $markers;
}

function gmm_get_active_gender_definitions()
{
	global $modSettings;
	static $cache = null;
	if ($cache !== null)
		return $cache;
	$field = trim((string) ($modSettings['gmm_gender_field'] ?? ''));
	$field_map = array();
	foreach (gmm_get_custom_fields() as $custom_field)
		$field_map[$custom_field['col_name']] = $custom_field;
	$cache = gmm_get_gender_definitions($field, $field_map, gmm_get_installed_languages());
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
	$legend = array();
	if (!empty($modSettings['gmm_gender_enabled']) && !empty($modSettings['gmm_gender_field']))
	{
		$active = gmm_get_active_gender_definitions();
		foreach ($active as $key => $def)
		{
			$icons[$key] = gmm_svg_data_uri($def['color']);
			$legend[] = array('key' => $key, 'label' => gmm_gender_label($def), 'icon' => $icons[$key]);
		}
	}
	$icons['cluster'] = gmm_svg_data_uri($modSettings['gmm_cluster_color'] ?? '#2f6fae', true);

	return array(
		'placeMode' => (bool) $place_mode,
		'defaultLat' => (float) ($modSettings['gmm_default_lat'] ?? 0),
		'defaultLng' => (float) ($modSettings['gmm_default_lng'] ?? 0),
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
		'legend' => $legend,
	);
}

function gmm_kml()
{
	global $context;
	$context['template_layers'] = array();
	ob_end_clean();
	header('Content-Type: application/vnd.google-earth.kml+xml; charset=UTF-8');
	header('Content-Disposition: inline; filename="google-member-map.kml"');
	$markers = gmm_load_markers();
	echo '<?xml version="1.0" encoding="UTF-8"?>\n<kml xmlns="http://www.opengis.net/kml/2.2"><Document>';
	foreach ($markers as $m)
		echo '<Placemark><name>', htmlspecialchars($m['name'], ENT_XML1, 'UTF-8'), '</name><Point><coordinates>', $m['lng'], ',', $m['lat'], ',0</coordinates></Point></Placemark>';
	echo '</Document></kml>';
	exit;
}
