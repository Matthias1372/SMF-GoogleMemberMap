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

global $modSettings, $smcFunc;
$legacy_menu = $modSettings['gmm_menu_after'] ?? null;
if ($legacy_menu === 'members')
	$legacy_menu = 'mlist';

$defaults = array(
	'gmm_menu_location' => 'main',
	'gmm_menu_position' => $legacy_menu === null ? 'default' : 'after:' . $legacy_menu,
	'gmm_gender_definitions' => '',
	'gmm_neutral_color' => '#6b7280',
	'gmm_cluster_color' => '#2f6fae',
	'gmm_search_enabled' => '1',
	'gmm_pin_size' => '28',
	'gmm_cluster_pin_size' => '48',
);
foreach ($defaults as $key => $value)
	if (!isset($modSettings[$key]))
		updateSettings(array($key => $value));

// Existing installations have already been eligible for migration. Never reimport.
updateSettings(array('gmm_legacy_migration_done' => '1'));

// Remove coordinates that belong to accounts already deleted before this release.
$smcFunc['db_query']('', 'DELETE FROM {db_prefix}google_member_map
	WHERE id_member NOT IN (SELECT id_member FROM {db_prefix}members)', array());

// Remove obsolete settings, but keep the earlier menu-position migration fallback.
$smcFunc['db_query']('', 'DELETE FROM {db_prefix}settings WHERE variable IN ({array_string:obsolete})',
	array('obsolete' => array('gmm_gender_male', 'gmm_gender_female')));

// Force SMF to rebuild the cached main menu so older broken icon markup
// from previous test versions cannot remain visible.
updateSettings(array('settings_updated' => time()));

