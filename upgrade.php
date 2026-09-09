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

global $modSettings;
$defaults = array(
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

// Force SMF to rebuild the cached main menu so older broken icon markup
// from previous versions cannot remain visible.
updateSettings(array('settings_updated' => time()));

