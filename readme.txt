[center][size=18pt][b]Google Member Map 1.2.15 for SMF 2.1[/b][/size][/center]

Google Member Map adds a Google Maps based member map to Simple Machines Forum 2.1 without modifying SMF core files.

[size=14pt][b]Features[/b][/size]
[list]
[li]Hook-based SMF 2.1 integration[/li]
[li]Members can place, move and remove their own map pin[/li]
[li]Legacy coordinates are migrated when available[/li]
[li]Optional marker clustering[/li]
[li]SVG pins are embedded as data URIs; no Google Image Charts, QuickChart or theme image paths are required[/li]
[li]HEX colors for the neutral pin, every gender option and the cluster pin[/li]
[li]Gender values are read dynamically from a selected SMF custom profile field of type Select or Radio[/li]
[li]New options added to that profile field automatically appear in the mod settings[/li]
[li]Every gender option can have a separate display name for every installed SMF language[/li]
[li]The map legend automatically uses the current member language with fallback to forum default, English and the original profile-field value[/li]
[/list]

[size=14pt][b]Installation[/b][/size]
Upload the ZIP in Administration Center -> Main -> Package Manager -> Download Packages and install it. Configure the mod under Administration Center -> Configuration -> Modification Settings -> Google Member Map.

A Google Maps JavaScript API key is required.

[size=14pt][b]Gender configuration[/b][/size]
[list type=decimal]
[li]Create or edit an SMF custom profile field of type Select or Radio.[/li]
[li]Select that field in Google Member Map settings and save.[/li]
[li]Open the settings again. Every current field option is listed automatically.[/li]
[li]Choose a HEX pin color for each option.[/li]
[li]Enter its display name separately for every installed forum language.[/li]
[li]If another option is added later, it appears automatically the next time the settings are opened.[/li]
[/list]

[size=14pt][b]Uninstallation[/b][/size]
Uninstallation removes the mod hooks, settings (except the non-personal migration flag), permissions and its own google_member_map table. Legacy member columns from older versions are left untouched.

[size=14pt][b]License[/b][/size]
BSD 3-Clause. See LICENSE.


Profile map: When a member has placed a pin, their public profile summary shows a compact map centered on that pin.


[b]1.2.15[/b]
[list]
[li]Localized main-menu and Members submenu labels; the map submenu now follows View the memberlist directly.[/li]
[/list]

[b]1.2.14 — Security and cleanup[/b]
[list]
[li]Only active public profile fields are used for marker colors. Removed KML export and added strict coordinate validation.[/li]
[li]Deleted accounts' pins are removed automatically. Legacy migration is performed only once; a non-personal flag is retained after uninstallation.[/li]
[li]Place search and popup data corrected; popup details load on demand, respecting hidden online status.[/li]
[li]Removed unused code and settings; isolated the legacy clusterer under a unique name. See THIRD-PARTY-NOTICES.txt for upstream licensing.[/li]
[/list]

[b]1.2.13[/b]
[list]
[li]The menu position selector now lists the visible main menu items dynamically, including items from other mods.[/li]
[li]Choose Default position, Before any available menu item, or At the end.[/li]
[li]An unavailable target falls back to the default position. The Members submenu option is retained.[/li]
[/list]

[b]1.2.12[/b]
[list]
[li]Choose a separate main menu item or a submenu of the native Members menu.[/li]
[li]Choose the position before or after a native menu item, or at the beginning or end of the main menu.[/li]
[li]Keeps the previous setting on upgrade and respects existing permissions.[/li]
[/list]

[b]1.2.11[/b]
[list]
[li]Fixed the general permissions page by loading the Google Member Map language file in the permissions hook.[/li]
[li]Added localized permission names and help texts for googleMap_view and googleMap_place.[/li]
[/list]

[b]1.2.10[/b]
[list]
[li]Fixed cluster-count alignment for the bundled MarkerClusterer.[/li]
[li]Uses anchor [0, 0] so the count is centered horizontally and vertically in the cluster circle.[/li]
[/list]

[b]1.2.9[/b]
[list]
[li]Centered the member-count number exactly inside grouped/cluster pins.[/li]
[li]The number remains centered when the cluster pin size is changed in the Admin Center.[/li]
[/list]

[b]1.2.8[/b]
[list]
[li]Corrected the Member Map main-menu icon using SMF 2.1's native filename handling.[/li]
[li]Forces the cached main menu to rebuild during upgrade so old broken icon markup is removed.[/li]
[/list]

[b]1.2.7[/b]
[list]
[li]Fixed the Member Map main-menu icon using the native SMF 2.1 icon field output.[/li]
[li]Removed the workaround that left SMF's blue question-mark fallback visible.[/li]
[/list]

[b]1.2.6[/b]
[list]
[li]Added an online/offline status symbol left of the display name in map info windows.[/li]
[li]Removed SMF's blue question-mark fallback from the Member Map main-menu icon.[/li]
[/list]

[b]1.2.5[/b]
[list]
[li]Expanded member map info windows.[/li]
[li]Shows the clickable display name, member group with group stars/icons, and avatar.[/li]
[li]Members without an avatar use SMF's standard default avatar.[/li]
[/list]

[b]1.2.4[/b]
[list]
[li]Fixed the Member Map main-menu icon and removed the stray > character.[/li]
[li]Changed the Forum Profile action to Set or change pin / Pin setzen oder ändern.[/li]
[li]The Forum Profile action now uses SMF's standard button class.[/li]
[/list]

[b]1.2.3[/b]
[list]
[li]Fixed the Member Map main-menu icon.[/li]
[li]Vertically centered member names between the separator lines in the live-search dropdown.[/li]
[/list]

[b]1.2.2[/b]
[list]
[li]Removed the unwanted vertical scrollbar from the main map panel when the member-search dropdown is open.[/li]
[li]The dropdown can extend outside the panel without making the complete map container scrollable.[/li]
[/list]

[b]1.2.1[/b]
[list]
[li]Added a live member search below the main-map legend.[/li]
[li]Typing any part of a member name lists all matching members that have a visible map pin.[/li]
[li]Clicking a member centers/zooms the map and opens that member's info window.[/li]
[li]Uses the supplied googlemap.png as the Member Map main-menu icon.[/li]
[/list]

[b]1.2.0[/b]
[list]
[li]Renamed the main menu item to Member Map.[/li]
[li]Added native SMF linktree entries for the Member Map and Set pin pages.[/li]
[li]Added configurable sizes for member and grouped pins.[/li]
[li]Added the Google terms-of-use acknowledgement below the enable setting.[/li]
[li]Added privacy and pin placement guidance to the Set pin page.[/li]
[li]Added a detailed Google Maps Platform setup guide in the Admin Center.[/li]
[/list]

[b]1.1.8[/b]
[list]
[li]Added an Admin Center option to enable or disable place search.[/li]
[li]When disabled, the place search field is hidden and Places API (New) is not loaded.[/li]
[li]Manual pin placement remains available with Maps JavaScript API only.[/li]
[li]New installations default to place search disabled; upgrades preserve the previous enabled behavior.[/li]
[/list]

[b]1.1.7[/b]
[list]
[li]Migrated Search for a place from legacy Google Places Autocomplete to PlaceAutocompleteElement.[/li]
[li]Places is now loaded only on the Set pin page.[/li]
[li]Location search requires Places API (New) in the Google Cloud project.[/li]
[/list]

[b]1.1.6[/b]
[list]
[li]Fixed the Profile Summary integration.[/li]
[li]The public Summary now uses SMF's integrate_load_custom_profile_fields hook without replacing the native summary callback or template.[/li]
[li]Keeps the owner's map and Set pin link in Forum Profile.[/li]
[/list]

[b]1.1.5[/b]
[list]
[li]Shows a member's map pin in the public Profile Summary when another user views the profile.[/li]
[li]Keeps the owner's map and Set pin link in Forum Profile.[/li]
[li]Uses only SMF integration hooks for both profile locations.[/li]
[/list]

[b]1.1.4[/b]
[list]
[li]Added a localized description below Location on map in Forum Profile.[/li]
[/list]

[b]1.1.3[/b]
[list]
[li]Added a localized Location on map label to the left of the map in Forum Profile.[/li]
[li]Aligned the profile map with SMF's native profile-field layout.[/li]
[/list]

[b]1.1.2[/b]
[list]
[li]Moved the member map to action=profile;area=forumprofile.[/li]
[li]Profile integration now uses hooks only, without SMF core or theme template changes.[/li]
[li]Added a localized Set pin link below the profile map for the profile owner.[/li]
[/list]

[b]1.1.1[/b]
[list][li]Fixed the member-profile map not being displayed in SMF 2.1.[/li][/list]
