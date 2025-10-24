<?php
if (!defined('ABSPATH')) { exit; }

class TOIK_Matches_Rest {

  private $namespace = 'toik/v1';

  public function register_routes() {
    // Upcoming matches endpoint
    register_rest_route($this->namespace, '/matches', array(
      'methods'  => WP_REST_Server::READABLE,
      'callback' => array($this, 'get_matches'),
      'permission_callback' => '__return_true',
      'args'     => array(
        'tournamentId' => array(
          'required' => true,
          'validate_callback' => function($v){ return is_numeric($v); }
        ),
        'teamId' => array(
          'required' => true,
          'validate_callback' => function($v){ return is_numeric($v); }
        ),
      ),
    ));

    // Completed matches endpoint
    register_rest_route($this->namespace, '/completed-matches', array(
      'methods'  => WP_REST_Server::READABLE,
      'callback' => array($this, 'get_completed_matches'),
      'permission_callback' => '__return_true',
      'args'     => array(
        'tournamentId' => array(
          'required' => true,
          'validate_callback' => function($v){ return is_numeric($v); }
        ),
        'teamId' => array(
          'required' => true,
          'validate_callback' => function($v){ return is_numeric($v); }
        ),
      ),
    ));
  }

  public function get_matches(WP_REST_Request $request) {
    $tournament_id = intval($request->get_param('tournamentId'));
    $team_id = intval($request->get_param('teamId'));

    $upstream = sprintf(
      'https://sf34-terminlister-prod-app.azurewebsites.net/ta/TournamentMatches/?tournamentId=%d',
      $tournament_id
    );

    $cache_key = 'toik_matches_' . md5($upstream);
    $cached = get_transient($cache_key);
    if ($cached !== false) {
      $filtered = $this->filter_matches($cached, $team_id);
      return new WP_REST_Response($filtered, 200);
    }

    $res = wp_remote_get($upstream, array('timeout' => 10));
    if (is_wp_error($res)) {
      return new WP_REST_Response(array('error' => $res->get_error_message()), 502);
    }

    $code = wp_remote_retrieve_response_code($res);
    $body = wp_remote_retrieve_body($res);
    if ($code !== 200) {
      return new WP_REST_Response(array('error' => 'Upstream returned ' . $code), 502);
    }

    $data = json_decode($body, true);
    if (!is_array($data)) {
      return new WP_REST_Response(array('error' => 'Invalid JSON from upstream'), 502);
    }

    // Cache raw data for 120 seconds
    set_transient($cache_key, $data, 120);

    $filtered = $this->filter_matches($data, $team_id);
    return new WP_REST_Response($filtered, 200);
  }

  private function filter_matches(array $data, int $team_id) : array {
    if (!isset($data['matches']) || !is_array($data['matches'])) {
      return array('matches' => array());
    }
    $today = new DateTime('today', wp_timezone());
    $today->setTime(0, 0, 0);

    $matches = array_values(array_filter($data['matches'], function ($m) use ($team_id, $today) {
      if (!isset($m['matchDate'])) return false;
      $ts = strtotime($m['matchDate']);
      if ($ts === false) return false;
      $is_team = (intval($m['hometeamId'] ?? 0) === $team_id) || (intval($m['awayteamId'] ?? 0) === $team_id);
      return $is_team && ($ts >= $today->getTimestamp());
    }));

    usort($matches, function($a, $b) {
      return strtotime($a['matchDate']) <=> strtotime($b['matchDate']);
    });

    return array('matches' => $matches);
  }

  public function get_completed_matches(WP_REST_Request $request) {
    $tournament_id = intval($request->get_param('tournamentId'));
    $team_id = intval($request->get_param('teamId'));

    $upstream = sprintf(
      'https://sf34-terminlister-prod-app.azurewebsites.net/ta/TournamentMatches/?tournamentId=%d',
      $tournament_id
    );

    $cache_key = 'toik_matches_' . md5($upstream);
    $cached = get_transient($cache_key);
    if ($cached !== false) {
      $filtered = $this->filter_completed_matches($cached, $team_id);
      return new WP_REST_Response($filtered, 200);
    }

    $res = wp_remote_get($upstream, array('timeout' => 10));
    if (is_wp_error($res)) {
      return new WP_REST_Response(array('error' => $res->get_error_message()), 502);
    }

    $code = wp_remote_retrieve_response_code($res);
    $body = wp_remote_retrieve_body($res);
    if ($code !== 200) {
      return new WP_REST_Response(array('error' => 'Upstream returned ' . $code), 502);
    }

    $data = json_decode($body, true);
    if (!is_array($data)) {
      return new WP_REST_Response(array('error' => 'Invalid JSON from upstream'), 502);
    }

    // Cache raw data for 120 seconds
    set_transient($cache_key, $data, 120);

    $filtered = $this->filter_completed_matches($data, $team_id);
    return new WP_REST_Response($filtered, 200);
  }

  private function filter_completed_matches(array $data, int $team_id) : array {
    if (!isset($data['matches']) || !is_array($data['matches'])) {
      return array('matches' => array());
    }
    $today = new DateTime('today', wp_timezone());
    $today->setTime(0, 0, 0);

    $matches = array_values(array_filter($data['matches'], function ($m) use ($team_id, $today) {
      if (!isset($m['matchDate'])) return false;
      $ts = strtotime($m['matchDate']);
      if ($ts === false) return false;
      $is_team = (intval($m['hometeamId'] ?? 0) === $team_id) || (intval($m['awayteamId'] ?? 0) === $team_id);
      // Only include matches in the past with a result
      return $is_team && ($ts < $today->getTimestamp()) && !empty($m['matchResult']['matchEndResult']);
    }));

    // Sort by date descending (most recent first)
    usort($matches, function($a, $b) {
      return strtotime($b['matchDate']) <=> strtotime($a['matchDate']);
    });

    return array('matches' => $matches);
  }
}
