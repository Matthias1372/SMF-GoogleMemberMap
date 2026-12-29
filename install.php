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
{
	if (file_exists(__DIR__ . '/SSI.php'))
		require_once __DIR__ . '/SSI.php';
	else
		die('Unable to load SMF.');
}

db_extend('packages');

global $smcFunc, $modSettings;

$columns = array(
	array('name' => 'id_member', 'type' => 'int', 'size' => 10, 'unsigned' => true, 'null' => false),
	array('name' => 'latitude', 'type' => 'decimal(18,15)', 'null' => false, 'default' => 0),
	array('name' => 'longitude', 'type' => 'decimal(18,15)', 'null' => false, 'default' => 0),
	array('name' => 'pindate', 'type' => 'int', 'size' => 10, 'unsigned' => true, 'null' => false, 'default' => 0),
);
$indexes = array(
	array('type' => 'primary', 'columns' => array('id_member')),
	array('type' => 'index', 'name' => 'pindate', 'columns' => array('pindate')),
);
$smcFunc['db_create_table']('{db_prefix}google_member_map', $columns, $indexes, array(), 'ignore');

$defaults = array(
	'gmm_enabled' => '1',
	'gmm_api_key' => isset($modSettings['googleMap_Key']) ? $modSettings['googleMap_Key'] : '',
	'gmm_search_enabled' => '0',
	'gmm_menu_location' => 'main',
	'gmm_menu_position' => 'default',
	'gmm_default_lat' => isset($modSettings['googleMap_DefaultLat']) ? $modSettings['googleMap_DefaultLat'] : '0',
	'gmm_default_lng' => isset($modSettings['googleMap_DefaultLong']) ? $modSettings['googleMap_DefaultLong'] : '0',
	'gmm_default_zoom' => isset($modSettings['googleMap_DefaultZoom']) ? $modSettings['googleMap_DefaultZoom'] : '4',
	'gmm_map_type' => isset($modSettings['googleMap_Type']) ? $modSettings['googleMap_Type'] : 'ROADMAP',
	'gmm_legend' => '1',
	'gmm_pin_size' => '28',
	'gmm_cluster_pin_size' => '48',
	'gmm_gender_enabled' => !empty($modSettings['googleMap_PinGender']) ? '1' : '0',
	'gmm_gender_field' => '',
	'gmm_gender_definitions' => '',
	'gmm_neutral_color' => '#6b7280',
	'gmm_cluster_enabled' => isset($modSettings['googleMap_EnableClusterer']) ? (string) (int) !empty($modSettings['googleMap_EnableClusterer']) : '1',
	'gmm_cluster_min' => '3',
	'gmm_cluster_grid' => isset($modSettings['googleMap_GridSize']) ? max(20, (int) $modSettings['googleMap_GridSize']) : '50',
	'gmm_cluster_color' => '#2f6fae',
);
foreach ($defaults as $key => $value)
	if (!isset($modSettings[$key]))
		updateSettings(array($key => $value));

// One-time import only. Keep the non-personal migration flag on uninstall so
// reinstalling cannot restore a location that a member previously deleted.
if (empty($modSettings['gmm_legacy_migration_done']))
{
	if (isset($smcFunc['db_list_columns']))
	{
		$member_columns = $smcFunc['db_list_columns']('{db_prefix}members', false);
		if (in_array('latitude', $member_columns, true) && in_array('longitude', $member_columns, true))
		{
			$has_pindate = in_array('pindate', $member_columns, true);
			$request = $smcFunc['db_query']('', '
				SELECT id_member, latitude, longitude' . ($has_pindate ? ', pindate' : '') . '
				FROM {db_prefix}members
				WHERE is_activated = {int:active} AND latitude BETWEEN -90 AND 90 AND longitude BETWEEN -180 AND 180
				AND ' . ($has_pindate ? 'pindate > 0' : '(latitude <> {float:zero} OR longitude <> {float:zero})'), array('active' => 1, 'zero' => 0));
			while ($row = $smcFunc['db_fetch_assoc']($request))
			{
				if (!is_numeric($row['latitude']) || !is_numeric($row['longitude']))
					continue;
				$lat = (float) $row['latitude'];
				$lng = (float) $row['longitude'];
				if (!is_finite($lat) || !is_finite($lng) || abs($lat) > 90 || abs($lng) > 180)
					continue;
				$smcFunc['db_insert']('ignore', '{db_prefix}google_member_map',
					array('id_member' => 'int', 'latitude' => 'float', 'longitude' => 'float', 'pindate' => 'int'),
					array((int) $row['id_member'], $lat, $lng, $has_pindate ? (int) $row['pindate'] : time()),
					array('id_member'));
			}
			$smcFunc['db_free_result']($request);
		}
	}
	updateSettings(array('gmm_legacy_migration_done' => '1'));
}

// Preserve the old mod's convenient defaults: all normal non-post groups may view/place pins.
$groups = array(0);
$request = $smcFunc['db_query']('', 'SELECT id_group FROM {db_prefix}membergroups WHERE min_posts = {int:not_post}', array('not_post' => -1));
while ($row = $smcFunc['db_fetch_assoc']($request))
	$groups[] = (int) $row['id_group'];
$smcFunc['db_free_result']($request);
foreach ($groups as $group)
{
	$smcFunc['db_insert']('ignore', '{db_prefix}permissions', array('id_group' => 'int', 'permission' => 'string', 'add_deny' => 'int'), array($group, 'googleMap_view', 1), array('id_group', 'permission'));
	$smcFunc['db_insert']('ignore', '{db_prefix}permissions', array('id_group' => 'int', 'permission' => 'string', 'add_deny' => 'int'), array($group, 'googleMap_place', 1), array('id_group', 'permission'));
}
