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

db_extend('packages');
global $smcFunc;
$smcFunc['db_query']('', 'DELETE FROM {db_prefix}settings WHERE variable IN ({array_string:variables})', array('variables' => array('gmm_enabled','gmm_api_key','gmm_menu_after','gmm_default_lat','gmm_default_lng','gmm_default_zoom','gmm_map_type','gmm_legend','gmm_gender_enabled','gmm_gender_field','gmm_gender_definitions','gmm_neutral_color','gmm_gender_male','gmm_gender_female','gmm_cluster_enabled','gmm_cluster_min','gmm_cluster_grid','gmm_cluster_color')));
$smcFunc['db_query']('', "DELETE FROM {db_prefix}permissions WHERE permission IN ({array_string:permissions})", array('permissions' => array('googleMap_view', 'googleMap_place')));
$smcFunc['db_drop_table']('{db_prefix}google_member_map');
