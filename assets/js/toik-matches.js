(function () {
  function formatDate(isoString) {
    try {
      const dt = new Date(isoString);
      const day = String(dt.getDate()).padStart(2, "0");
      const month = String(dt.getMonth() + 1).padStart(2, "0");
      const year = dt.getFullYear();
      return `${day}.${month}.${year}`;
    } catch (e) {
      return isoString;
    }
  }

  function formatTime(matchStartTime) {
    if (!matchStartTime) return "";
    const timeStr = String(matchStartTime).padStart(4, "0");
    const hours = timeStr.substring(0, 2);
    const minutes = timeStr.substring(2, 4);
    return `${hours}:${minutes}`;
  }

  async function hydrate(container) {
    const tournamentId = container.dataset.tournamentId;
    const teamId = container.dataset.teamId;
    const limit = parseInt(container.dataset.limit || "0", 10);
    const showTime = container.dataset.showTime === "1";
    const type = container.dataset.type || "upcoming";

    const list = container.querySelector(".toik-matches__list");
    const loading = container.querySelector(".toik-matches__loading");
    const empty = container.querySelector(".toik-matches__empty");
    const errorEl = container.querySelector(".toik-matches__error");

    try {
      const endpoint = type === "completed" ? "completed-matches" : "matches";
      const url = `/wp-json/toik/v1/${endpoint}?tournamentId=${encodeURIComponent(
        tournamentId
      )}&teamId=${encodeURIComponent(teamId)}`;
      const res = await fetch(url, { headers: { Accept: "application/json" } });
      if (!res.ok) throw new Error("HTTP " + res.status);
      const payload = await res.json();
      const matches = Array.isArray(payload.matches) ? payload.matches : [];

      loading.hidden = true;

      if (matches.length === 0) {
        empty.hidden = false;
        return;
      }

      const sliced = limit > 0 ? matches.slice(0, limit) : matches;

      if (type === "completed") {
        list.innerHTML = sliced
          .map(function (m) {
            const date = formatDate(m.matchDate);
            const homeTeam = m.hometeamOrgName || m.hometeam || "Hjemmelag";
            const awayTeam = m.awayteamOrgName || m.awayteam || "Bortelag";
            const result = m.matchResult?.matchEndResult || "-";
            const arena = m.activityAreaName || "";

            // Determine winner from matchResult goals
            const homeGoals = m.matchResult?.homeGoals;
            const awayGoals = m.matchResult?.awayGoals;
            const homeWinner =
              homeGoals != null && awayGoals != null && homeGoals > awayGoals;
            const awayWinner =
              homeGoals != null && awayGoals != null && awayGoals > homeGoals;

            const homeClass = homeWinner ? "toik-matches__team--winner" : "";
            const awayClass = awayWinner ? "toik-matches__team--winner" : "";

            return `<div class="toik-matches__item">
              <span class="toik-matches__teams">
                <strong class="${homeClass}">${homeTeam}</strong> vs <strong class="${awayClass}">${awayTeam}</strong>
              </span>
              <span class="toik-matches__result">${result}</span>
              <span class="toik-matches__arena">${arena}</span>
              <span class="toik-matches__when">${date}</span>
            </div>`;
          })
          .join("");
      } else {
        list.innerHTML = sliced
          .map(function (m) {
            const date = formatDate(m.matchDate);
            const time = formatTime(m.matchStartTime);
            const homeTeam = m.hometeamOrgName || m.hometeam || "Hjemmelag";
            const awayTeam = m.awayteamOrgName || m.awayteam || "Bortelag";
            const when = showTime && time ? `${date} kl. ${time}` : date;
            const arena = m.activityAreaName || "";
            const isHomeGame = arena === "Tønsberg Ishall";
            const itemClass = isHomeGame
              ? "toik-matches__item toik-matches__item--home"
              : "toik-matches__item";
            return `<div class="${itemClass}">
              <span class="toik-matches__teams"><strong>${homeTeam}</strong> vs <strong>${awayTeam}</strong></span>
              <span class="toik-matches__arena">${arena}</span>
              <span class="toik-matches__when">${when}</span>
            </div>`;
          })
          .join("");
      }

      list.hidden = false;
    } catch (e) {
      loading.hidden = true;
      errorEl.hidden = false;
      console.error("toik-matches fetch error:", e);
    }
  }

  function init() {
    document.querySelectorAll(".toik-matches").forEach(hydrate);
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
