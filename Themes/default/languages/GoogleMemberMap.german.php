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

$txt['gmm_title'] = 'Google Mitgliederkarte';
$txt['gmm_settings'] = 'Google Mitgliederkarte';
$txt['gmm_settings_desc'] = 'Einstellungen für Mitgliederkarte, Geschlechts-Profilfeld und Pin-Gruppierung.';
$txt['gmm_enabled'] = 'Google Mitgliederkarte aktivieren';
$txt['gmm_api_key'] = 'Google Maps API-Schlüssel';
$txt['gmm_menu_location'] = 'Einbindung in das Menü';
$txt['gmm_menu_location_main'] = 'Eigener Hauptmenüpunkt';
$txt['gmm_menu_location_members'] = 'Untermenü von „Mitglieder“';
$txt['gmm_menu_position'] = 'Position im Hauptmenü';
$txt['gmm_menu_position_default'] = 'Standardposition';
$txt['gmm_menu_before_item'] = 'Vor %s';
$txt['gmm_menu_last'] = 'Am Ende';
$txt['gmm_menu_position_unavailable'] = 'Vor %s (derzeit nicht verfügbar)';
$txt['gmm_menu_position_desc'] = 'Die Liste enthält die für Sie sichtbaren Hauptmenüpunkte, auch die anderer Mods. Ist der gewählte Menüpunkt für einen Besucher ausgeblendet, erscheint Member Map an der Standardposition. Diese Einstellung gilt auch, wenn „Mitglieder“ ausgeblendet ist und die Karte als eigener Menüpunkt erscheint.';
$txt['gmm_map_settings_title'] = 'Karteneinstellungen';
$txt['gmm_default_lat'] = 'Standard-Breitengrad';
$txt['gmm_default_lng'] = 'Standard-Längengrad';
$txt['gmm_default_zoom'] = 'Standard-Zoom';
$txt['gmm_map_type'] = 'Kartentyp';
$txt['gmm_roadmap'] = 'Straßenkarte';
$txt['gmm_satellite'] = 'Satellit';
$txt['gmm_hybrid'] = 'Hybrid';
$txt['gmm_terrain'] = 'Gelände';
$txt['gmm_legend'] = 'Legende anzeigen';
$txt['gmm_gender_settings_title'] = 'Pins nach Geschlecht';
$txt['gmm_gender_enabled'] = 'Geschlechtsspezifische Pins verwenden';
$txt['gmm_gender_field'] = 'Benutzerdefiniertes Profilfeld für Geschlecht';
$txt['gmm_gender_field_none'] = '- Kein Feld ausgewählt -';
$txt['gmm_gender_field_desc'] = 'Wählen Sie das benutzerdefinierte SMF-2.1-Profilfeld aus, das das Geschlecht enthält. Es stehen nur aktive öffentliche Profilfelder zur Auswahl; nicht öffentliche oder deaktivierte Felder werden nicht für Pin-Farben verwendet.';
$txt['gmm_cluster_settings_title'] = 'Pin-Gruppierung';
$txt['gmm_cluster_enabled'] = 'Pin-Gruppierung aktivieren';
$txt['gmm_cluster_min'] = 'Mindestanzahl Pins pro Gruppe';
$txt['gmm_cluster_grid'] = 'Rastergröße für Gruppierung';
$txt['gmm_disabled'] = 'Die Google Mitgliederkarte ist deaktiviert.';
$txt['gmm_pin_count'] = '%d Mitglieder haben einen Pin gesetzt.';
$txt['gmm_my_pin'] = 'Mein Karten-Pin';
$txt['gmm_place_title'] = 'Mein Karten-Pin';
$txt['gmm_place_help'] = 'Suche einen Ort oder klicke auf die Karte, um deinen Pin zu setzen. Du kannst den Pin anschließend verschieben.';
$txt['gmm_search_placeholder'] = 'Ort suchen';
$txt['gmm_remove_pin'] = 'Pin entfernen';
$txt['gmm_remove_confirm'] = 'Deinen Karten-Pin entfernen?';
$txt['gmm_back_map'] = 'Zurück zur Karte';
$txt['gmm_saved'] = 'Dein Karten-Pin wurde gespeichert.';
$txt['gmm_invalid_coordinates'] = 'Die ausgewählten Koordinaten sind ungültig.';
$txt['gmm_member_pin'] = 'Mitglied';
$txt['gmm_neutral'] = 'Nicht zugeordnet';
$txt['gmm_group_pins'] = 'Gruppe von Pins';
$txt['gmm_neutral_color'] = 'Farbe für nicht zugeordnet';
$txt['gmm_cluster_color'] = 'Farbe für gruppierte Pins';
$txt['gmm_gender_color'] = 'Pin-Farbe';
$txt['gmm_gender_dynamic_desc'] = 'Alle aktuell im ausgewählten benutzerdefinierten SMF-Profilfeld vorhandenen Optionen werden unten automatisch aufgelistet. Für jede Option kann eine Pin-Farbe und für jede installierte Forumsprache ein eigener Anzeigename festgelegt werden. Neue Profilfeld-Optionen erscheinen beim nächsten Aufruf dieser Seite automatisch.';
$txt['gmm_gender_select_field_notice'] = 'Wähle zuerst ein benutzerdefiniertes Profilfeld aus und speichere die Einstellungen. Danach werden dessen Optionen hier automatisch angezeigt.';
$txt['gmm_gender_no_options'] = 'Das ausgewählte benutzerdefinierte Profilfeld enthält keine auswählbaren Optionen.';
$txt['gmm_profile_location'] = 'Ort auf der Karte';
$txt['gmm_profile_location_desc'] = 'Ein Kartenausschnitt mit dem von dir gesetzten Pin.';
$txt['gmm_search_enabled'] = 'Ortssuche aktivieren';
$txt['gmm_search_enabled_desc'] = 'Zeigt das Suchfeld für Orte auf der Seite „Pin setzen“ an. Dafür wird Places API (New) benötigt. Deaktiviere diese Option, wenn nur die Maps JavaScript API verwendet werden soll.';

$txt['gmm_menu_title'] = 'Mitgliederkarte';
$txt['gmm_menu_subtitle'] = 'Mitgliederkarte anschauen';
$txt['gmm_pin_size'] = 'Größe der Mitglieder-Pins';
$txt['gmm_pin_size_desc'] = 'Breite einzelner Mitglieder-Pins in Pixeln (16–64).';
$txt['gmm_cluster_pin_size'] = 'Größe gruppierter Pins';
$txt['gmm_cluster_pin_size_desc'] = 'Größe der Gruppen-/Cluster-Pins in Pixeln (24–96).';
$txt['gmm_terms_notice'] = 'By enabling and using this SMF modification you are acknowledging and agreeing to the [url=https://developers.google.com/maps/terms?csw=1]Google terms of use[/url].';
$txt['gmm_pin_privacy_help'] = 'Setzen Sie Ihren Pin so nah an Ihren Standort, wie Sie sich damit wohlfühlen. Ihr Pin und sein Standort sind für alle sichtbar, die die Mitgliederkarte ansehen dürfen.';
$txt['gmm_place_help_no_search'] = 'Klicke auf die Karte, um deinen Pin zu setzen. Ziehe den Pin, um seine Position genauer festzulegen.';
$txt['gmm_google_setup_title'] = 'Google Maps Platform einrichten';
$txt['gmm_google_setup_guide'] = '[b]Für die Karte erforderlich[/b]
[list type=decimal]
[li]Erstelle oder wähle ein Projekt in der [url=https://console.cloud.google.com/]Google Cloud Console[/url].[/li]
[li]Richte Google Maps Platform für den produktiven Betrieb ein und stelle sicher, dass die von Google verlangte Konto-/Abrechnungskonfiguration für das Projekt vorhanden ist.[/li]
[li]Aktiviere die [b]Maps JavaScript API[/b]. Sie wird für die Hauptkarte, die Profilkarten und das manuelle Setzen von Pins benötigt.[/li]
[li]Erstelle einen API-Schlüssel. Wähle bei den Anwendungseinschränkungen [b]Websites (HTTP-Verweis-URLs)[/b] und trage die Forum-Domain ein, zum Beispiel [tt]https://example.com/*[/tt].[/li]
[li]Beschränke den Schlüssel bei den API-Einschränkungen auf die [b]Maps JavaScript API[/b]. Wenn die Ortssuche aktiviert wird, erlaube zusätzlich [b]Places API (New)[/b].[/li]
[li]Trage den API-Schlüssel oben in das Feld Google Maps API-Schlüssel ein und speichere die Einstellungen.[/li]
[/list]
[b]Optionale Ortssuche[/b]
[list]
[li]Ist [b]Ortssuche aktivieren[/b] ausgeschaltet, wird Places API (New) nicht benötigt. Mitglieder können ihren Pin direkt auf der Karte setzen und verschieben.[/li]
[li]Ist [b]Ortssuche aktivieren[/b] eingeschaltet, aktiviere im selben Google-Cloud-Projekt zusätzlich [b]Places API (New)[/b] und erlaube diese API für den Schlüssel.[/li]
[/list]
Zeigt Google eine abgedunkelte Karte oder die Meldung, dass die Karte nicht richtig geladen werden kann, prüfe die Browser-Konsole sowie API-Schlüssel, HTTP-Referrer-Einschränkungen, aktivierte APIs und die Google-Maps-Platform-Konto-/Abrechnungskonfiguration.';

$txt['gmm_member_search'] = 'Mitglied suchen';
$txt['gmm_member_search_placeholder'] = 'Mitgliedsname eingeben…';
$txt['gmm_member_search_no_results'] = 'Keine Mitglieder gefunden.';
$txt['gmm_set_or_change_pin'] = 'Pin setzen oder ändern';
$txt['permissionname_googleMap_view'] = 'Member Map ansehen';
$txt['permissionname_googleMap_place'] = 'Eigenen Karten-Pin setzen oder ändern';
$txt['permissionhelp_googleMap_view'] = 'Erlaubt Mitgliedern dieser Gruppe, die Member Map und Kartenausschnitte in Benutzerprofilen anzusehen.';
$txt['permissionhelp_googleMap_place'] = 'Erlaubt Mitgliedern dieser Gruppe, den eigenen Pin auf der Member Map zu setzen, zu ändern oder zu entfernen.';

$txt['gmm_api_key_missing'] = 'Der Google Maps API-Schlüssel ist nicht konfiguriert.';
