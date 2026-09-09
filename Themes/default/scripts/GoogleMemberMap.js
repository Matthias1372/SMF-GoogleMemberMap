/**
 * Google Member Map for SMF 2.1
 *
 * @package GoogleMemberMap
 * @version 1.2.11
 * @author Matthias
 * @copyright 2026 Matthias
 * @license BSD-3-Clause
 */

(function () {
	'use strict';

	var pending = !!window.GoogleMemberMapPending;

	function iconFor(c, kind) {
		var icons = c.icons || {};
		var width = Math.max(16, Math.min(64, Number(c.pinSize || 28)));
		var height = Math.round(width * 40 / 28);
		return {
			url: icons[kind] || icons.neutral,
			scaledSize: new google.maps.Size(width, height),
			anchor: new google.maps.Point(width / 2, height)
		};
	}

	function initMainMap() {
		var c = window.GoogleMemberMapConfig || {}, el = document.getElementById('gmm_map');
		if (!el || !window.google || !google.maps) return;

		var existing = c.existingPin && (c.existingPin.lat || c.existingPin.lng) ? c.existingPin : null;
		var center = existing || {lat: Number(c.defaultLat || 0), lng: Number(c.defaultLng || 0)};
		var map = new google.maps.Map(el, {
			center: center,
			zoom: existing ? 14 : Number(c.defaultZoom || 4),
			mapTypeId: String(c.mapType || 'ROADMAP').toLowerCase(),
			streetViewControl: false
		});
		var info = new google.maps.InfoWindow(), markers = [], markerByMember = {}, clusterer = null;

		function openMemberMarker(m, marker) {
			var box = document.createElement('div');
			box.className = 'gmm_info_window';

			var nameRow = document.createElement('div');
			nameRow.className = 'gmm_info_name_row';

			var status = document.createElement('span');
			status.className = 'gmm_info_status ' + (m.online ? 'gmm_info_status_online' : 'gmm_info_status_offline');
			status.setAttribute('aria-hidden', 'true');
			nameRow.appendChild(status);

			var name = document.createElement('a');
			name.className = 'gmm_info_name';
			name.href = m.profile;
			name.textContent = m.name;
			nameRow.appendChild(name);
			box.appendChild(nameRow);

			if (m.group || m.groupIcons) {
				var groupRow = document.createElement('div');
				groupRow.className = 'gmm_info_group';

				if (m.group) {
					var groupName = document.createElement('span');
					groupName.className = 'gmm_info_group_name';
					groupName.textContent = m.group;
					groupRow.appendChild(groupName);
				}

				if (m.groupIcons) {
					var stars = document.createElement('span');
					stars.className = 'gmm_info_group_stars';
					stars.innerHTML = m.groupIcons;
					groupRow.appendChild(stars);
				}

				box.appendChild(groupRow);
			}

			var avatar = document.createElement('img');
			avatar.className = 'gmm_info_avatar';
			avatar.src = m.avatar || '';
			avatar.alt = m.name || '';
			box.appendChild(avatar);

			// Google Maps supplies the close X in the upper-right corner.
			info.setContent(box);
			info.open(map, marker);
		}

		(c.markers || []).forEach(function (m) {
			var kind = c.genderEnabled ? (m.gender || 'neutral') : 'neutral';
			var marker = new google.maps.Marker({
				map: map,
				position: {lat: Number(m.lat), lng: Number(m.lng)},
				title: m.name,
				icon: iconFor(c, kind)
			});
			marker.addListener('click', function () {
				openMemberMarker(m, marker);
			});
			markers.push(marker);
			markerByMember[String(m.id)] = {data: m, marker: marker};
		});

		if (!c.placeMode && c.cluster && window.MarkerClusterer && markers.length >= Number(c.clusterMin || 3)) {
			clusterer = new MarkerClusterer(map, markers, {
				gridSize: Number(c.clusterGrid || 50),
				minimumClusterSize: Number(c.clusterMin || 3),
				styles: [{
					url: c.icons.cluster,
					width: Number(c.clusterPinSize || 48),
					height: Number(c.clusterPinSize || 48),
					textColor: '#ffffff',
					textSize: Math.max(10, Math.round(Number(c.clusterPinSize || 48) / 4)),
					anchor: [0, 0]
				}]
			});
		}

		if (!c.placeMode) {
			var memberSearch = document.getElementById('gmm_member_search_input');
			var memberResults = document.getElementById('gmm_member_search_results');

			if (memberSearch && memberResults) {
				var searchableMembers = (c.markers || []).slice().sort(function (a, b) {
					return String(a.name || '').localeCompare(String(b.name || ''));
				});

				function hideMemberResults() {
					memberResults.hidden = true;
					memberResults.innerHTML = '';
				}

				function showMemberResults(query) {
					var q = String(query || '').trim().toLocaleLowerCase();
					if (!q) {
						hideMemberResults();
						return;
					}

					var matches = searchableMembers.filter(function (m) {
						return String(m.name || '').toLocaleLowerCase().indexOf(q) !== -1;
					}).slice(0, 50);

					memberResults.innerHTML = '';

					if (!matches.length) {
						var empty = document.createElement('div');
						empty.className = 'gmm_member_search_empty';
						empty.textContent = c.memberSearchNoResults || 'No members found.';
						memberResults.appendChild(empty);
						memberResults.hidden = false;
						return;
					}

					matches.forEach(function (m) {
						var button = document.createElement('button');
						button.type = 'button';
						button.className = 'gmm_member_search_result';
						button.textContent = m.name;

						button.addEventListener('click', function () {
							var entry = markerByMember[String(m.id)];
							if (!entry) return;

							var position = entry.marker.getPosition();
							if (!position) return;

							memberSearch.value = m.name;
							hideMemberResults();

							// Zoom far enough in that a clustered marker is separated
							// before opening the member's info window.
							map.panTo(position);
							if (map.getZoom() < 15)
								map.setZoom(15);

							google.maps.event.addListenerOnce(map, 'idle', function () {
								openMemberMarker(entry.data, entry.marker);
							});
						});

						memberResults.appendChild(button);
					});

					memberResults.hidden = false;
				}

				memberSearch.addEventListener('input', function () {
					showMemberResults(memberSearch.value);
				});

				memberSearch.addEventListener('keydown', function (event) {
					if (event.key === 'Escape')
						hideMemberResults();
				});

				document.addEventListener('click', function (event) {
					if (event.target !== memberSearch && !memberResults.contains(event.target))
						hideMemberResults();
				});
			}
		}

		if (c.placeMode) {
			var current = null, lat = document.getElementById('gmm_lat'), lng = document.getElementById('gmm_lng');
			function setPin(pos) {
				if (current) current.setMap(null);
				current = new google.maps.Marker({map: map, position: pos, draggable: true, icon: iconFor(c, 'neutral')});
				lat.value = pos.lat();
				lng.value = pos.lng();
				current.addListener('dragend', function (e) { lat.value = e.latLng.lat(); lng.value = e.latLng.lng(); });
			}
			if (existing) setPin(new google.maps.LatLng(existing.lat, existing.lng));
			map.addListener('click', function (e) { setPin(e.latLng); });
			var searchHost = document.getElementById('gmm_search');
			if (c.searchEnabled && searchHost && google.maps.importLibrary) {
				google.maps.importLibrary('places').then(function (placesLibrary) {
					var PlaceAutocompleteElement = placesLibrary.PlaceAutocompleteElement;
					if (!PlaceAutocompleteElement) return;

					var autocomplete = new PlaceAutocompleteElement();
					autocomplete.placeholder = searchHost.getAttribute('data-placeholder') || '';
					searchHost.replaceChildren(autocomplete);

					function updateBias() {
						var bounds = map.getBounds();
						if (bounds) autocomplete.locationBias = bounds;
					}
					map.addListener('idle', updateBias);
					updateBias();

					autocomplete.addEventListener('gmp-select', async function (event) {
						try {
							if (!event.placePrediction) return;
							var place = event.placePrediction.toPlace();
							await place.fetchFields({fields: ['location', 'viewport']});
							if (!place.location) return;

							if (place.viewport) map.fitBounds(place.viewport);
							else {
								map.setCenter(place.location);
								map.setZoom(13);
							}

							setPin(place.location);
						} catch (e) {
							if (window.console && console.error)
								console.error('Google Member Map place search failed:', e);
						}
					});
				}).catch(function (e) {
					if (window.console && console.error)
						console.error('Google Member Map could not load Places library:', e);
				});
			}
		}
	}

	function initProfileMap() {
		var c = window.GoogleMemberMapProfileConfig || {}, el = document.getElementById('gmm_profile_map'), m = c.profileMarker;
		if (!el || !m || !window.google || !google.maps) return;

		var position = {lat: Number(m.lat), lng: Number(m.lng)};
		var map = new google.maps.Map(el, {
			center: position,
			zoom: Number(c.profileZoom || 13),
			mapTypeId: String(c.mapType || 'ROADMAP').toLowerCase(),
			streetViewControl: false,
			mapTypeControl: false,
			fullscreenControl: true
		});
		var kind = c.genderEnabled ? (m.gender || 'neutral') : 'neutral';
		new google.maps.Marker({map: map, position: position, title: m.name, icon: iconFor(c, kind)});
	}

	window.initGoogleMemberMap = function () {
		initMainMap();
		initProfileMap();
	};

	if (pending && window.google && google.maps) window.initGoogleMemberMap();
})();
