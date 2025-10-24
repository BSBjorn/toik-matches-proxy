=== TOIK Matches Proxy ===
Contributors: bjorn, chatgpt
Tags: matches, hockey, proxy, shortcode, rest api
Requires at least: 5.8
Tested up to: 6.6
Stable tag: 1.2.0
License: GPLv2 or later

Server-side proxy + shortcodes for displaying upcoming and completed hockey matches. Avoids CORS by fetching upstream on the server.

== Description ==

This plugin provides two shortcodes for displaying hockey match information:

1. **[toik_matches]** - Display upcoming matches
2. **[toik_completed_matches]** - Display completed matches with results

== Usage ==

**Upcoming Matches:**

[toik_matches tournament_id="441244" team_id="1011200" limit="5" show_time="1"]

- tournament_id (required): Upstream Tournament ID
- team_id (required): Your team ID to filter
- limit (optional): Max number of matches to render (0 = no limit, default: 0)
- show_time (optional): "1" to show start time (default), "0" to hide time
- class (optional): Custom CSS class

**Completed Matches:**

[toik_completed_matches tournament_id="441244" team_id="1011200" limit="10"]

- tournament_id (required): Upstream Tournament ID
- team_id (required): Your team ID to filter
- limit (optional): Max number of matches to render (default: 10)
- class (optional): Custom CSS class

== REST Endpoints ==

The plugin exposes two REST endpoints:
- /wp-json/toik/v1/matches?tournamentId=441244&teamId=1011200
- /wp-json/toik/v1/completed-matches?tournamentId=441244&teamId=1011200

Caching: Upstream responses are cached for 120 seconds.

== Changelog ==

= 1.2.0 =
* Changed completed matches to highlight winning team in green instead of arena highlighting
* Winning team is automatically determined by parsing the match result score
* Draws (equal scores) are not highlighted
* Improved visual feedback for match outcomes

= 1.1.1 =
* Added arena name (activityAreaName) display to all matches
* Home games at "Tønsberg Ishall" are now visually highlighted with light blue background
* Improved layout with better spacing for arena information

= 1.1.0 =
* Added new shortcode for completed matches with results
* Changed to use hometeamOrgName and awayteamOrgName for better readability
* Updated date format to Norwegian standard (dd.mm.yyyy)
* Added match start time display for upcoming matches
* Improved CSS styling with better spacing and result highlighting
* Added dedicated REST endpoint for completed matches

= 1.0.0 =
* Initial release
