<?php

$j = max(0, (int)($_GET['j'] ?? 0));
$p = max(0, (int)($_GET['p'] ?? 0));
$e = max(0, (int)($_GET['e'] ?? 0));
$t = $j + $p + $e + 1;

$choix = ["pierre", "feuille", "ciseaux", "lézard", "spock"];

$choixJoueur = $_GET['choix'] ?? null;
$choixPhp = null;
$resultat = "À vous de jouer !";

if (in_array($choixJoueur, $choix, true)) {
    $choixPhp = $choix[array_rand($choix)];

    if ($choixJoueur === $choixPhp) {
        $resultat = "Égalité";
        $e += 1;
    } elseif (
        ($choixJoueur === "pierre"  && ($choixPhp === "ciseaux" || $choixPhp === "lézard")) ||
        ($choixJoueur === "feuille" && ($choixPhp === "pierre"  || $choixPhp === "spock"))  ||
        ($choixJoueur === "ciseaux" && ($choixPhp === "feuille" || $choixPhp === "lézard")) ||
        ($choixJoueur === "lézard"  && ($choixPhp === "feuille" || $choixPhp === "spock"))  ||
        ($choixJoueur === "spock"   && ($choixPhp === "pierre"  || $choixPhp === "ciseaux"))
    ) {
        $resultat = "Vous avez gagné";
        $j += 1;
    } else {
        $resultat = "PHP a gagné";
        $p += 1;
    }
} else {
    $choixJoueur = null;
}

// Échappement pour l'affichage
$affJoueur = htmlspecialchars($choixJoueur ?? "—", ENT_QUOTES, 'UTF-8');
$affPhp    = htmlspecialchars($choixPhp ?? "—", ENT_QUOTES, 'UTF-8');
$affRes    = htmlspecialchars($resultat, ENT_QUOTES, 'UTF-8');

$html = <<<HTML
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pierre, Feuille, Ciseaux</title>
    <style>
	    :root {
	      color-scheme: light dark;
	      --bg: #f8f9fa;
	      --surface: #ffffff;
	      --surface-muted: #f1f3f5;
	      --text: #111315;
	      --text-muted: #6c757d;
	      --border: #e5e7eb;
	      --accent: #111315;
	      --accent-text: #ffffff;
	      --accent-hover: #2b3035;
	      --shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.06);
	    }

	    @media (prefers-color-scheme: dark) {
	      :root {
	        --bg: #0c0d0f;
	        --surface: #141619;
	        --surface-muted: #1c1f24;
	        --text: #f3f4f6;
	        --text-muted: #8b929a;
	        --border: #26292e;
	        --accent: #f3f4f6;
	        --accent-text: #0c0d0f;
	        --accent-hover: #d1d5db;
	        --shadow: 0 24px 48px -15px rgba(0, 0, 0, 0.5);
	      }
	    }

	    *,
	    *::before,
	    *::after {
	      box-sizing: border-box;
	    }

	    html {
	      min-height: 100%;
	      display: grid;
	      place-items: center;
	      padding: 1.5rem;
	      background-color: var(--bg);
	    }

	    body {
	      width: min(100%, 460px);
	      margin: 0;
	      padding: 2.5rem 2rem;
	      background-color: var(--surface);
	      border: 1px solid var(--border);
	      border-radius: 20px;
	      box-shadow: var(--shadow);
	      color: var(--text);
	      font-family: -apple-system, BlinkMacSystemFont, "Inter", "Segoe UI", Roboto, sans-serif;
	      text-align: center;
	      -webkit-font-smoothing: antialiased;
	    }

	    h1 {
	      margin: 0 0 2rem;
	      font-size: 1.25rem;
	      font-weight: 600;
	      letter-spacing: -0.025em;
	    }

	    /* ---------- Plateau ---------- */

	    .joueurs {
	      display: grid;
	      grid-template-columns: 1fr 1.25fr 1fr;
	      gap: 0.75rem;
	      margin-bottom: 1.75rem;
	    }

	    section {
	      display: flex;
	      flex-direction: column;
	      justify-content: space-between;
	      min-height: 6.5rem;
	      padding: 1rem 0.75rem;
	      background-color: var(--surface-muted);
	      border: 1px solid var(--border);
	      border-radius: 14px;
	    }

	    h2 {
	      margin: 0;
	      font-size: 0.68rem;
	      font-weight: 600;
	      letter-spacing: 0.08em;
	      text-transform: uppercase;
	      color: var(--text-muted);
	    }

	    h3 {
	      flex: 1;
	      display: grid;
	      place-items: center;
	      margin: 0;
	      font-size: 1.05rem;
	      font-weight: 600;
	      letter-spacing: -0.01em;
	      text-transform: capitalize;
	    }

	    /* Résultat central */
	    section:nth-child(2) {
	      background-color: var(--accent);
	      border-color: var(--accent);
	      color: var(--accent-text);
	    }

	    section:nth-child(2) h2 {
	      color: var(--accent-text);
	      opacity: 0.65;
	    }

	    section:nth-child(2) h3 {
	      font-size: 0.95rem;
	      text-transform: none;
	    }

	    /* ---------- Commandes ---------- */

	    form {
	      display: grid;
	      grid-template-columns: repeat(3, 1fr);
	      gap: 0.65rem;
	    }

	    input[type="submit"] {
	      padding: 0.85rem 0.5rem;
	      background-color: var(--surface);
	      color: var(--text);
	      border: 1px solid var(--border);
	      border-radius: 12px;
	      font: inherit;
	      font-size: 0.9rem;
	      font-weight: 500;
	      text-transform: capitalize;
	      cursor: pointer;
	      transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.1s ease;
	      -webkit-tap-highlight-color: transparent;
	    }

	    input[type="submit"]:hover {
	      background-color: var(--surface-muted);
	      border-color: var(--text-muted);
	    }

	    input[type="submit"]:active {
	      transform: scale(0.97);
	    }

	    form a {
	      grid-column: 1 / -1;
	      justify-self: center;
	      margin-top: 1rem;
	      text-decoration: none;
	    }

	    form a button {
	      padding: 0.45rem 1rem;
	      background: transparent;
	      color: var(--text-muted);
	      border: none;
	      border-radius: 8px;
	      font: inherit;
	      font-size: 0.8rem;
	      font-weight: 500;
	      cursor: pointer;
	      transition: color 0.15s ease, background-color 0.15s ease;
	    }

	    form a button:hover {
	      color: var(--text);
	      background-color: var(--surface-muted);
	    }

	    input[type="submit"]:focus-visible,
	    form a:focus-visible,
	    form a button:focus-visible {
	      outline: 2px solid var(--text);
	      outline-offset: 2px;
	    }

	    /* ---------- Animations ---------- */

	    @keyframes fadeSlide {
	      from {
	        opacity: 0;
	        transform: translateY(4px);
	      }
	      to {
	        opacity: 1;
	        transform: translateY(0);
	      }
	    }

	    @media (prefers-reduced-motion: no-preference) {
	      section:nth-child(2) h3 {
	        animation: fadeSlide 0.25s ease-out;
	      }
	    }

	    /* ---------- Mobile ---------- */

	    @media (max-width: 420px) {
	      body {
	        padding: 2rem 1.25rem;
	      }

	      .joueurs {
	        grid-template-columns: 1fr 1fr;
	      }

	      section:nth-child(2) {
	        grid-column: 1 / -1;
	        order: -1;
	        min-height: 4.75rem;
	      }
	    }
    </style>
  </head>
  <body>
    <h1>Jeu Pierre, Feuille, Ciseaux</h1>

    <div class="joueurs">
      <section>
        <h2>$j - Moi</h2>
        <h3>$affJoueur</h3>
      </section>
      <section>
        <h2>Résultat</h2>
        <h3>$affRes</h3>
        <h2>Egalité : $e</h2>
        <h2>Partie : $t</h2>
      </section>
      <section>
        <h2>$p - PHP</h2>
        <h3>$affPhp</h3>
      </section>
    </div>

    <form method="get">
	    <input type="hidden" name="j" value="$j">
	    <input type="hidden" name="p" value="$p">
	    <input type="hidden" name="e" value="$e">
	    <input type="submit" name="choix" value="pierre">
	    <input type="submit" name="choix" value="feuille">
	    <input type="submit" name="choix" value="ciseaux">
	    <input type="submit" name="choix" value="lézard">
	    <input type="submit" name="choix" value="spock">
	    <a href="?">
		    <button type="button">Réinitialiser</button>
	    </a>
    </form>
  </body>
</html>
HTML;

echo $html;
