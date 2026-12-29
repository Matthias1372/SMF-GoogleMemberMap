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
global $smcFunc;
// Retain only the non-personal legacy migration flag to prevent pin resurrection.
updateSettings(array('gmm_legacy_migration_done' => '1'));
$smcFunc['db_query']('', 'DELETE FROM {db_prefix}settings WHERE variable IN ({array_string:variables})', array('variables' => array('gmm_enabled','gmm_api_key','gmm_search_enabled','gmm_pin_size','gmm_cluster_pin_size','gmm_menu_after','gmm_menu_location','gmm_menu_position','gmm_default_lat','gmm_default_lng','gmm_default_zoom','gmm_map_type','gmm_legend','gmm_gender_enabled','gmm_gender_field','gmm_gender_definitions','gmm_neutral_color','gmm_gender_male','gmm_gender_female','gmm_cluster_enabled','gmm_cluster_min','gmm_cluster_grid','gmm_cluster_color')));
$smcFunc['db_query']('', "DELETE FROM {db_prefix}permissions WHERE permission IN ({array_string:permissions})", array('permissions' => array('googleMap_view', 'googleMap_place')));
$smcFunc['db_drop_table']('{db_prefix}google_member_map');

updateSettings(array('settings_updated' => time()));
