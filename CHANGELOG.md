# TOIK Matches Proxy - Changelog

## Version 1.2.0

### New Features

#### Winning Team Highlighting for Completed Matches

- Winning teams are now highlighted in green color for completed matches
- Automatically parses the match result score to determine the winner
- No highlighting applied for draws (equal scores)
- Visual weight increased (bolder font) for winning team names
- Removed arena highlighting to keep focus on match outcomes

### Technical Changes

**Frontend (JavaScript):**

- `toik-matches.js`:
  - Added score parsing logic to extract home and away scores from `matchResult.matchEndResult`
  - Added winner detection algorithm comparing scores
  - Applies `.toik-matches__team--winner` class to winning team names
  - Removed home game highlighting from completed matches

**Styling (CSS):**

- `toik-matches.css`:
  - Added `.toik-matches__team--winner` styling (green color `#16a34a`, increased font weight)
  - Removed `.toik-matches__item--home` background from completed matches

## Version 1.1.1

### New Features

#### Arena Display with Home Game Highlighting

- Added arena name (`activityAreaName`) to all match displays
- Home games at "Tønsberg Ishall" are visually highlighted with light blue background
- Home games have enhanced arena text styling
- Arena name appears between teams and date/time information

## Version 1.1.0

### New Features

#### Task 1: New Completed Matches Shortcode

- Added new shortcode `[toik_completed_matches]` to display past matches with results
- New REST endpoint: `/wp-json/toik/v1/completed-matches`
- Shows match results (score) for completed games
- Default limit of 10 matches (configurable)
- Sorted by date descending (most recent first)

**Usage Example:**

```
[toik_completed_matches tournament_id="441244" team_id="1011200" limit="10"]
```

#### Task 2: Improved Team Name Display

- Changed from `hometeam` and `awayteam` to `hometeamOrgName` and `awayteamOrgName`
- More readable team names (e.g., "Tønsberg og Omegn Ishockeyklubb" instead of "Tønsberg og Omegn Ishockeyklubb - MEN 1")
- Fallback to original field if org name is not available

#### Task 3: Norwegian Date Format

- Changed date format from locale-based to Norwegian standard: `dd.mm.yyyy`
- Example: `15.11.2025` instead of `Nov 15, 2025`

#### Task 4: Display Match Start Time

- Added start time display for upcoming matches
- Format: `dd.mm.yyyy kl. HH:MM`
- Example: `15.11.2025 kl. 18:00`
- Controlled by `show_time` attribute (default: enabled)
- Properly formats `matchStartTime` field (e.g., 1800 → 18:00)

### Technical Changes

**Backend (PHP):**

- `class-toik-rest.php`: Added `get_completed_matches()` and `filter_completed_matches()` methods
- `class-toik-render.php`: Added `completed_shortcode()` method
- `toik-matches-proxy.php`: Registered new shortcode and updated version

**Frontend (JavaScript):**

- `toik-matches.js`:
  - Added `formatDate()` function for Norwegian date format
  - Added `formatTime()` function for match start time formatting
  - Added support for `data-type` attribute (upcoming/completed)
  - Different rendering logic for completed vs upcoming matches
  - Uses organization names with fallback to full team names

**Styling (CSS):**

- `toik-matches.css`:
  - Added `.toik-matches__result` styling (bold, blue color)
  - Improved flexbox layout with gaps
  - Added `white-space: nowrap` to prevent date wrapping

### Files Modified

1. `toik-matches-proxy.php` - Version bump and new shortcode registration
2. `includes/class-toik-rest.php` - New endpoint and filtering logic
3. `includes/class-toik-render.php` - New shortcode method
4. `assets/js/toik-matches.js` - Complete rewrite of formatting logic
5. `assets/css/toik-matches.css` - Enhanced styling
6. `readme.txt` - Updated documentation

### Upgrade Notes

- Plugin is backward compatible
- Existing `[toik_matches]` shortcodes will continue to work
- Cache is shared between both endpoints (same tournament data)
- No database changes required

### Example Usage

**Upcoming Matches (with time):**

```
[toik_matches tournament_id="441244" team_id="1011200" show_time="1"]
```

Output: "**Rosenborg Ishockeyklubb 1** vs **Hasle-Løren Elite** | 27.09.2025 kl. 18:00"

**Completed Matches (with results):**

```
[toik_completed_matches tournament_id="441244" team_id="1011200" limit="5"]
```

Output: "**Rosenborg Ishockeyklubb 1** vs **Hasle-Løren Elite** | **7-2** | 27.09.2025"
