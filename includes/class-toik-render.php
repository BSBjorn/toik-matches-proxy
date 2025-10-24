<?php
if (!defined('ABSPATH')) { exit; }

class TOIK_Matches_Render {

  public static function shortcode($atts = array()) {
    $atts = shortcode_atts(array(
      'tournament_id' => '',
      'team_id'       => '',
      'limit'         => '0', // 0 = no limit
      'show_time'     => '1',
      'class'         => '',
    ), $atts, 'toik_matches');

    $tournament_id = intval($atts['tournament_id']);
    $team_id = intval($atts['team_id']);
    $limit = intval($atts['limit']);
    $show_time = $atts['show_time'] === '1' ? '1' : '0';
    $class = sanitize_html_class($atts['class']);

    if (!$tournament_id || !$team_id) {
      return '<div class="toik-matches-error">Missing required attributes: tournament_id and team_id.</div>';
    }

    // Enqueue assets
    wp_enqueue_script('toik-matches-frontend');
    wp_enqueue_style('toik-matches-style');

    // Container with data attributes for JS
    $html = sprintf(
      '<div class="toik-matches" data-tournament-id="%d" data-team-id="%d" data-limit="%d" data-show-time="%s" data-type="upcoming">'
      . '<div class="toik-matches__loading">Laster kommende kamper…</div>'
      . '<div class="toik-matches__list" hidden></div>'
      . '<div class="toik-matches__empty" hidden>Ingen kommende kamper.</div>'
      . '<div class="toik-matches__error" hidden>Kunne ikke hente kamper akkurat nå.</div>'
      . '</div>',
      $tournament_id,
      $team_id,
      $limit,
      esc_attr($show_time)
    );

    return $html;
  }

  public static function completed_shortcode($atts = array()) {
    $atts = shortcode_atts(array(
      'tournament_id' => '',
      'team_id'       => '',
      'limit'         => '10', // Show last 10 by default
      'class'         => '',
    ), $atts, 'toik_completed_matches');

    $tournament_id = intval($atts['tournament_id']);
    $team_id = intval($atts['team_id']);
    $limit = intval($atts['limit']);
    $class = sanitize_html_class($atts['class']);

    if (!$tournament_id || !$team_id) {
      return '<div class="toik-matches-error">Missing required attributes: tournament_id and team_id.</div>';
    }

    // Enqueue assets
    wp_enqueue_script('toik-matches-frontend');
    wp_enqueue_style('toik-matches-style');

    // Container with data attributes for JS
    $html = sprintf(
      '<div class="toik-matches" data-tournament-id="%d" data-team-id="%d" data-limit="%d" data-type="completed">'
      . '<div class="toik-matches__loading">Laster avsluttede kamper…</div>'
      . '<div class="toik-matches__list" hidden></div>'
      . '<div class="toik-matches__empty" hidden>Ingen avsluttede kamper funnet.</div>'
      . '<div class="toik-matches__error" hidden>Kunne ikke hente kamper akkurat nå.</div>'
      . '</div>',
      $tournament_id,
      $team_id,
      $limit
    );

    return $html;
  }
}
