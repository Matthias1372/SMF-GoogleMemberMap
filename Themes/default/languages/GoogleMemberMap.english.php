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

$txt['gmm_title'] = 'Google Member Map';
$txt['gmm_settings'] = 'Google Member Map';
$txt['gmm_settings_desc'] = 'Configure the member map, custom gender field and clustering.';
$txt['gmm_enabled'] = 'Enable Google Member Map';
$txt['gmm_api_key'] = 'Google Maps API key';
$txt['gmm_menu_after'] = 'Place menu item after';
$txt['gmm_map_settings_title'] = 'Map settings';
$txt['gmm_default_lat'] = 'Default latitude';
$txt['gmm_default_lng'] = 'Default longitude';
$txt['gmm_default_zoom'] = 'Default zoom';
$txt['gmm_map_type'] = 'Map type';
$txt['gmm_roadmap'] = 'Road map';
$txt['gmm_satellite'] = 'Satellite';
$txt['gmm_hybrid'] = 'Hybrid';
$txt['gmm_terrain'] = 'Terrain';
$txt['gmm_legend'] = 'Show legend';
$txt['gmm_gender_settings_title'] = 'Gender pins';
$txt['gmm_gender_enabled'] = 'Use gender-specific pins';
$txt['gmm_gender_field'] = 'Gender custom profile field';
$txt['gmm_gender_field_none'] = '- No field selected -';
$txt['gmm_gender_field_desc'] = 'Select the SMF 2.1 custom profile field that contains the member gender.';
$txt['gmm_cluster_settings_title'] = 'Clustering';
$txt['gmm_cluster_enabled'] = 'Enable pin clustering';
$txt['gmm_cluster_min'] = 'Minimum pins per cluster';
$txt['gmm_cluster_grid'] = 'Cluster grid size';
$txt['gmm_disabled'] = 'The Google Member Map is disabled.';
$txt['gmm_pin_count'] = '%d members have placed a pin.';
$txt['gmm_my_pin'] = 'My map pin';
$txt['gmm_place_title'] = 'My map pin';
$txt['gmm_place_help'] = 'Search for a place or click the map to set your pin. Drag the pin to fine-tune its position.';
$txt['gmm_search_placeholder'] = 'Search for a place';
$txt['gmm_remove_pin'] = 'Remove pin';
$txt['gmm_remove_confirm'] = 'Remove your map pin?';
$txt['gmm_back_map'] = 'Back to map';
$txt['gmm_saved'] = 'Your map pin has been saved.';
$txt['gmm_invalid_coordinates'] = 'The selected coordinates are invalid.';
$txt['gmm_member_pin'] = 'Member';
$txt['gmm_neutral'] = 'Not assigned';
$txt['gmm_male'] = 'Male';
$txt['gmm_female'] = 'Female';
$txt['gmm_group_pins'] = 'Group of pins';
$txt['gmm_neutral_color'] = 'Color for not assigned';
$txt['gmm_cluster_color'] = 'Color for grouped pins';
$txt['gmm_gender_color'] = 'Pin color';
$txt['gmm_gender_dynamic_desc'] = 'Every option currently defined in the selected SMF custom profile field is listed below automatically. Set one pin color and a display name for each installed forum language. New profile-field options will appear here automatically the next time this page is opened.';
$txt['gmm_gender_select_field_notice'] = 'Select and save a custom profile field first. Its options will then be shown here automatically.';
$txt['gmm_gender_no_options'] = 'The selected custom profile field does not contain any selectable options.';
$txt['gmm_profile_location'] = 'Location on map';
$txt['gmm_profile_location_desc'] = 'A map section with the pin you placed on the map.';
$txt['gmm_profile_map'] = 'Map';
$txt['gmm_set_pin'] = 'Set pin';
$txt['gmm_search_enabled'] = 'Enable place search';
$txt['gmm_search_enabled_desc'] = 'Shows the place search field on the Set pin page. Requires Places API (New). Disable this option if you only want to use the Maps JavaScript API.';

$txt['gmm_menu_title'] = 'Member Map';
$txt['gmm_pin_size'] = 'Member pin size';
$txt['gmm_pin_size_desc'] = 'Width of individual member pins in pixels (16–64).';
$txt['gmm_cluster_pin_size'] = 'Grouped pin size';
$txt['gmm_cluster_pin_size_desc'] = 'Size of grouped/cluster pins in pixels (24–96).';
$txt['gmm_terms_notice'] = 'By enabling and using this SMF modification you are acknowledging and agreeing to the [url=https://developers.google.com/maps/terms?csw=1]Google terms of use[/url].';
$txt['gmm_pin_privacy_help'] = 'Place your pin as close to your location as you feel comfortable.';
$txt['gmm_place_help_no_search'] = 'Click the map to set your pin. Drag the pin to fine-tune its position.';
$txt['gmm_google_setup_title'] = 'Google Maps Platform setup';
$txt['gmm_google_setup_guide'] = '[b]Required for the map[/b]
[list type=decimal]
[li]Create or select a project in the [url=https://console.cloud.google.com/]Google Cloud Console[/url].[/li]
[li]Configure Google Maps Platform for production use and make sure the project has the billing/account setup required by Google.[/li]
[li]Enable [b]Maps JavaScript API[/b]. This is required for the main member map, profile maps and manual pin placement.[/li]
[li]Create an API key. Under Application restrictions, select [b]Websites (HTTP referrers)[/b] and add the forum domain, for example [tt]https://example.com/*[/tt].[/li]
[li]Under API restrictions, restrict the key to [b]Maps JavaScript API[/b]. If place search is enabled below, also allow [b]Places API (New)[/b].[/li]
[li]Paste the API key into the Google Maps API key field above and save the settings.[/li]
[/list]
[b]Optional place search[/b]
[list]
[li]If [b]Enable place search[/b] is disabled, Places API (New) is not needed. Members can set and drag their pin directly on the map.[/li]
[li]If [b]Enable place search[/b] is enabled, also enable [b]Places API (New)[/b] in the same Google Cloud project and allow it for the API key.[/li]
[/list]
If Google displays a darkened map or a message that the map cannot be loaded correctly, check the browser console and verify the API key, HTTP referrer restrictions, enabled APIs and the Google Maps Platform account/billing configuration.';

$txt['gmm_member_search'] = 'Search member';
$txt['gmm_member_search_placeholder'] = 'Enter a member name…';
$txt['gmm_member_search_no_results'] = 'No members found.';
$txt['gmm_set_or_change_pin'] = 'Set or change pin';
$txt['permissionname_googleMap_view'] = 'View Member Map';
$txt['permissionname_googleMap_place'] = 'Set or change own map pin';
$txt['permissionhelp_googleMap_view'] = 'Allows members of this group to view the Member Map and map sections in member profiles.';
$txt['permissionhelp_googleMap_place'] = 'Allows members of this group to set, change, or remove their own pin on the Member Map.';
