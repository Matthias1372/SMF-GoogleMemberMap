# Google Member Map 1.2.15 for SMF 2.1

Google Member Map adds a Google Maps based member map to Simple Machines Forum 2.1 without patching SMF core files.

## Highlights

- SMF 2.1 integration hooks; no edits to `Load.php`, `Profile-Modify.php`, or theme core templates.
- Members can place, move, and remove their own map pin.
- Coordinates from the legacy Google Member Map member columns are migrated during installation when available.
- Optional marker clustering.
- Local SVG markers are embedded as data URIs, so marker rendering has no dependency on Google Image Charts, QuickChart, or theme image paths.
- Administrators can set HEX colors for the neutral marker, every configured gender option, and the cluster marker.
- Gender options are read dynamically from a selected SMF 2.1 `select` or `radio` custom profile field.
- When a new option is added to that custom profile field, it automatically appears in Google Member Map settings on the next page load.
- Each gender option has one language-independent color and a separate display name for every installed SMF language.
- The map legend automatically uses the current member's language, with fallback to the forum default language, English, and finally the original profile-field value.
- English, German formal, and German informal mod language files are included.

## Installation

Upload the ZIP in **Administration Center → Main → Package Manager → Download Packages**, then install it. Configure it under **Administration Center → Configuration → Modification Settings → Google Member Map**.

A Google Maps JavaScript API key is required. For location search, enable Places API (New) for the same Google Cloud project. Google Maps Platform billing must be active.

## Gender configuration

1. Create or edit a SMF custom profile field of type **Select** or **Radio** and define its options.
2. Select that field in Google Member Map settings and save once.
3. Open the settings again. Every current option appears automatically.
4. Set a HEX pin color for each option.
5. Enter the legend/display name separately for each installed SMF language.
6. If you later add another option to the SMF profile field, it appears automatically the next time Google Member Map settings are opened.

The original SMF profile-field value is used only as the stable lookup value. It is not shown to users when a translated display name is configured.

## Uninstallation

Uninstallation removes the integration hooks, mod settings (except the non-personal one-time migration flag), permissions, and the `google_member_map` table created by the mod. Legacy member columns from older Google Member Map versions are not removed.

## License

BSD 3-Clause. See `LICENSE`.


Profile map: When a member has placed a pin, their public profile summary shows a compact map centered on that pin.


## 1.2.15

- Main menu: Member Map (English), Mitgliederkarte (German).
- Members submenu: View the membermap (English), Mitgliederkarte anschauen (German), immediately after the native View the memberlist entry.

## 1.2.14 — Security and cleanup

- Only active public SMF profile fields can supply marker categories; private or disabled fields use neutral pins. The setting is intentionally conservative (SMF privacy value 0).
- Removed the KML export. Invalid or absent coordinates are rejected server-side; valid (0, 0) pins work.
- Account deletion removes map coordinates via SMF hooks; upgrade purges already-orphaned rows.
- The one-time legacy migration flag survives uninstallation (no personal data). Older versions uninstalled before this flag was added cannot be detected retrospectively.
- Place search now respects the saved setting. Member popup details load only on demand; hidden online status is not exposed and image markup is not inserted as HTML.
- Only activated members with valid, explicitly saved pins are shown. Existing map-view and pin permissions remain unchanged.
- Common profile map and marker-query code consolidated; no global CSS hook. Removed unused translations, obsolete settings and duplicate license file.
- The legacy clusterer is now isolated under a mod-specific filename and namespace, with separate Apache-2.0 documentation. The former generic file is deliberately not deleted on upgrade in case another mod uses it. The exact upstream version is unknown; see THIRD-PARTY-NOTICES.txt.
- The main map still loads all lightweight marker positions for complete search and clustering; full member contexts are no longer loaded in bulk.

## 1.2.13

- Main menu positioning now uses the visible SMF main menu, including menu items from other mods.
- Select Default position, Before any available entry (with its action shown where applicable), or At the end.
- If the selected entry is unavailable to a visitor, Member Map uses its default position before Members. A saved but unavailable selection remains in the admin dropdown.
- The optional Members submenu remains supported. Previous first/after settings remain compatible until saved as an equivalent new selection.

## 1.2.12

- Choose a separate main-menu item or a submenu of the native Members menu.
- Choose the position before or after a native menu item, or at the beginning or end of the main menu.
- Retains the old position setting on upgrade. The native Members menu is not made visible to users without the corresponding SMF permission; authorized map viewers can still use the separate map menu item.
- Highlights Members while viewing the map in submenu mode.

## 1.2.11

- Fixed the general permissions page by loading the Google Member Map language file inside `integrate_load_permissions`.
- Added localized names and help texts for `googleMap_view` and `googleMap_place`.

## 1.2.10

- Fixed cluster-count alignment for the bundled legacy MarkerClusterer.
- Replaced the unsupported `anchorText` option with the library's actual `anchor: [0, 0]` option, which centers the number horizontally and vertically inside the cluster circle.

## 1.2.9

- Centered the member-count number exactly inside grouped/cluster pins.
- The number remains centered when the cluster pin size is changed in the Admin Center.

## 1.2.8

- Corrected the **Member Map** main-menu icon according to SMF 2.1's actual `setupMenuContext()` behavior.
- The menu definition now passes only `googlemembermap.png`; SMF itself resolves the file and creates the `<img>` tag.
- Forces SMF's cached main menu to rebuild during upgrade so broken icon markup from earlier test versions is removed.

## 1.2.7

- Fixed the **Member Map** main-menu icon again using SMF 2.1's actual menu contract: `$button['icon']` now contains the final `<img>` HTML that the default template outputs directly.
- Removed the previous `button_before` workaround that caused SMF to keep its blue question-mark fallback.

## 1.2.6

- Added an online/offline status symbol to the left of the display name in map info windows.
- Fixed the main-menu icon so SMF no longer renders its blue question-mark fallback above the Member Map PNG.

## 1.2.5

- Expanded member map info windows.
- The Google Maps close button remains in the upper-right corner.
- Info windows now show the clickable forum display name, member group with its SMF group icons/stars, and the member avatar.
- Members without a custom avatar use SMF's standard grey default avatar.

## 1.2.4

- Fixed the **Member Map** main-menu icon for SMF 2.1 by using a custom main-menu icon CSS class.
- Removed the stray `>` that appeared before **Member Map**.
- Changed the Forum Profile action to **Set or change pin** / **Pin setzen oder ändern**.
- The Forum Profile action now uses SMF's standard `button` class.

## 1.2.3

- Fixed the **Member Map** main-menu icon by supplying SMF with rendered image HTML instead of a plain image URL.
- Vertically centered member names between the separator lines in the live-search dropdown.

## 1.2.2

- Removed the unwanted vertical scrollbar from the main map panel when the member-search dropdown is open.
- The search dropdown can now extend outside the panel without making the complete grey map container scrollable.

## 1.2.1

- Added a live member search below the main-map legend.
- Typing any part of a member name lists all matching members that have a visible map pin.
- Clicking a member centers/zooms the map and opens that member's info window.
- Uses the supplied `googlemap.png` as the **Member Map** main-menu icon.

## 1.2.0

- Renamed the main menu item to **Member Map**.
- Added native SMF linktree/breadcrumb entries for the Member Map and Set pin pages.
- Added configurable sizes for member pins and grouped/cluster pins.
- Added the Google terms-of-use acknowledgement below the enable setting.
- Added privacy guidance and context-sensitive pin placement instructions above the Set pin buttons.
- Added a detailed Google Maps Platform setup guide in the Admin Center.

## 1.1.8

- Added an Admin Center option to enable or disable place search.
- When disabled, the place search field is hidden and Places API (New) is not loaded.
- Manual pin placement remains available with Maps JavaScript API only.
- New installations default to place search disabled; upgrades preserve the previous enabled behavior.

## 1.1.7

- Migrated the **Search for a place** field from legacy `google.maps.places.Autocomplete` to the current `PlaceAutocompleteElement`.
- Places is now loaded only on the **Set pin** page.
- Uses the recommended asynchronous Maps JavaScript API loader parameters.
- Location search now requires **Places API (New)** in the Google Cloud project.

## 1.1.6

- Fixed the Profile Summary integration.
- The public Summary now uses SMF's `integrate_load_custom_profile_fields` hook without replacing the native `summary()` callback or template.
- Keeps the owner's map and **Set pin** link in Forum Profile.

## 1.1.5

- Shows a member's map pin in the public Profile Summary when another user views the profile.
- Keeps the owner's map and **Set pin** link in Forum Profile.
- Uses only SMF integration hooks for both profile locations.

## 1.1.4

- Added a localized description below **Location on map** in Forum Profile.

## 1.1.3

- Added a localized **Location on map** label to the left of the map in Forum Profile.
- Aligned the profile map with SMF's native profile-field layout using `dl.settings`.

## 1.1.2

- Moved the member map from the public profile summary to `action=profile;area=forumprofile`.
- Profile integration now uses `integrate_setup_profile_context` only; no SMF core or theme template files are modified.
- Added a localized **Set pin** link below the profile map for the profile owner.

## 1.1.1

- Fixed the member-profile map not being displayed in SMF 2.1 by using the numeric custom-profile-field placement expected by SMF.
