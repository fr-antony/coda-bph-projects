<?php

const DEFAULT_PASSWORD_SIZE = 10;

function generateSelectOptions(int $selected = DEFAULT_PASSWORD_SIZE): string {
	$options = '';

	foreach (range(8, 42) as $value) {
		$selectedAttribute = ($selected === $value) ? "selected" : "";

		$options .= <<<HTML
			<option value="$value" $selectedAttribute>$value</option>
		HTML;
	}

	return $options;
}

// Ces 4 lignes ne changent pas : elles servent à garder les cases cochées
$isMinusculeChecked	= ($_POST["minuscule"]	?? null) === "1" ? 'checked' : '';
$isMajusculeChecked	= ($_POST["majuscule"]	?? null) === "1" ? 'checked' : '';
$isSpecialsChecked	= ($_POST["specials"]	?? null) === "1" ? 'checked' : '';
$isNumberChecked	= ($_POST["number"]		?? null) === "1" ? 'checked' : '';

// CORRIGÉ : valeur par défaut + cast en int + validation AVANT de générer le select
$char = (int) ($_POST["char"] ?? DEFAULT_PASSWORD_SIZE);

if ($char < 8 || $char > 42) {
	$char = DEFAULT_PASSWORD_SIZE;
}

$selectOption = generateSelectOptions($char);

// CORRIGÉ : on ne touche plus à $isXChecked (sinon "checked" est écrasé par 0/1).
// Les valeurs 0/1 pour la logique vont dans des variables à part.
$useMinuscule = ($_POST["minuscule"] ?? null) === "1" ? 1 : 0;
$useMajuscule = ($_POST["majuscule"] ?? null) === "1" ? 1 : 0;
$useSpecials  = ($_POST["specials"]  ?? null) === "1" ? 1 : 0;
$useNumber    = ($_POST["number"]    ?? null) === "1" ? 1 : 0;

function prendre_caractère_au_hasard(string $n): string {
    $indexRandom = random_int(0, strlen($n) - 1);   // CORRIGÉ : random_int au lieu de rand
    return $n[$indexRandom];                        // CORRIGÉ : on renvoie le caractère, pas l'index
}

// AJOUT : mélange sûr (str_shuffle n'est pas cryptographiquement sûr)
function mélanger_mot_de_passe(string $password): string {
	$chars = str_split($password);

	for ($i = count($chars) - 1; $i > 0; $i--) {
		$j = random_int(0, $i);
		[$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]];
	}

	return implode('', $chars);
}

function générer_mot_de_passe(int $isMinusculeChecked, int $isMajusculeChecked, int $isSpecialsChecked, int $isNumberChecked, int $char): string { // CORRIGÉ : $char est un int
	$password = "";

    $sequences = [];

    // CORRIGÉ : === au lieu de = (c'était une affectation, toujours vraie)
    if ($isMinusculeChecked === 1) {
        $sequences[] = "abcdefghijklmnopqrstuvwxyz";
	}

    if ($isMajusculeChecked === 1) {
        $sequences[] = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
	}

    // AJOUT : les séquences manquantes
    if ($isSpecialsChecked === 1) {
        $sequences[] = '!@#$%^&*()-_=+[]{};:,.?';
	}

    if ($isNumberChecked === 1) {
        $sequences[] = "0123456789";
	}

    // AJOUT : rien de coché => rien à générer
    if (count($sequences) === 0) {
        return "";
    }

	// 1 caractère garanti par type choisi (ton idée de départ)
	foreach($sequences as $sequence) {
		$password .= prendre_caractère_au_hasard($sequence);
    }

    // CORRIGÉ : on retire le nombre de types choisis, pas strlen($sequence)
    $limit = $char - count($sequences);

    for($i = 1; $i <= $limit; $i ++) {
        // CORRIGÉ : $sequences[...] (crochets) et random_int au lieu de la fonction inexistante
        $sequenceRandom = $sequences[random_int(0, count($sequences) - 1)];
        $password .= prendre_caractère_au_hasard($sequenceRandom); // CORRIGÉ : .= au lieu de +=
    }

    $password = mélanger_mot_de_passe($password);

    return $password;
}

// CORRIGÉ : on génère seulement quand le formulaire est envoyé
$password = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$password = générer_mot_de_passe($useMinuscule, $useMajuscule, $useSpecials, $useNumber, $char);

	if ($password === "") {
		$error = "Choisis au moins un type de caractères.";
	}
}

// AJOUT : échappement, sinon un " ou un < dans le mot de passe casse le HTML
$password = htmlspecialchars($password, ENT_QUOTES);

$html = <<<HTML
<!doctype html>
<html lang="fr">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>.</title>
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
		<style>
  * {
    box-sizing: border-box;
    cursor: wait !important;
  }

  /* 1. Apocalyptique strobo + inversion de couleurs */
  @keyframes pureHell {
    0%   { background-color: #ff0000; filter: invert(0) hue-rotate(0deg); }
    15%  { background-color: #00ff00; filter: invert(0) hue-rotate(90deg); }
    30%  { background-color: #0000ff; filter: invert(1) hue-rotate(180deg); }
    45%  { background-color: #ffff00; filter: invert(0) hue-rotate(270deg); }
    60%  { background-color: #ff00ff; filter: invert(1) hue-rotate(45deg); }
    75%  { background-color: #00ffff; filter: invert(0) hue-rotate(300deg); }
    100% { background-color: #ff0000; filter: invert(0) hue-rotate(360deg); }
  }

  /* 2. Le formulaire qui fait des convulsions */
  @keyframes spasm {
    0%   { transform: perspective(300px) rotateX(12deg) rotateY(-15deg) rotateZ(-4deg) skew(8deg, -5deg) scale(0.95); }
    20%  { transform: perspective(300px) rotateX(-10deg) rotateY(14deg) rotateZ(5deg) skew(-10deg, 6deg) scale(1.06); }
    40%  { transform: perspective(300px) rotateX(8deg) rotateY(10deg) rotateZ(-6deg) skew(5deg, 8deg) scale(0.92); }
    60%  { transform: perspective(300px) rotateX(-14deg) rotateY(-12deg) rotateZ(4deg) skew(-6deg, -8deg) scale(1.04); }
    80%  { transform: perspective(300px) rotateX(6deg) rotateY(-8deg) rotateZ(-2deg) skew(12deg, -3deg) scale(0.98); }
    100% { transform: perspective(300px) rotateX(12deg) rotateY(-15deg) rotateZ(-4deg) skew(8deg, -5deg) scale(0.95); }
  }

  /* 3. Tremblement de texte façon film d'horreur */
  @keyframes textGlitch {
    0%   { transform: translate(0, 0); opacity: 1; }
    25%  { transform: translate(-4px, 3px); opacity: 0.4; }
    50%  { transform: translate(4px, -2px); opacity: 1; }
    75%  { transform: translate(-2px, -4px); opacity: 0.2; }
    100% { transform: translate(0, 0); opacity: 1; }
  }

  /* 4. Bouton qui fuit la souris */
  @keyframes panicOrbit {
    0%   { transform: translate(0, 0) rotate(0deg) scale(1); }
    25%  { transform: translate(25px, -15px) rotate(12deg) scale(1.1); }
    50%  { transform: translate(-25px, 10px) rotate(-15deg) scale(0.85); }
    75%  { transform: translate(15px, 20px) rotate(8deg) scale(1.15); }
    100% { transform: translate(0, 0) rotate(0deg) scale(1); }
  }

  body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    font-family: "Comic Sans MS", "Wingdings", "Papyrus", cursive;
    background-image:
      repeating-radial-gradient(circle at 20% 30%, #ff00ff 0px, #00ff00 10px, #ffff00 20px, #0000ff 30px),
      repeating-linear-gradient(135deg, rgba(255,0,0,0.8) 0px 8px, rgba(0,255,255,0.8) 8px 16px);
    background-blend-mode: difference;
    animation: pureHell 2.2s linear infinite;
    overflow: hidden;
  }

  /* La boîte de Pandore */
  form {
    position: relative;
    width: 100%;
    max-width: 520px;
    padding: 2rem;
    border-radius: 50% 10px 45% 5px / 15px 60px 10px 55px;
    background:
      repeating-conic-gradient(from 45deg, #ff0000 0deg 15deg, #00ff00 15deg 30deg, #0000ff 30deg 45deg, #ffff00 45deg 60deg);
    border: 14px double #00ffff;
    outline: 10px dashed #ff00ff;
    outline-offset: 8px;
    box-shadow:
      20px 20px 0 #000,
      -20px -20px 0 #fff,
      0 0 120px 40px #ff0000,
      inset 0 0 50px 20px #000;
    display: grid;
    grid-template-columns: 1fr auto;
    align-items: center;
    gap: 1.2rem;
    animation: spasm 1.6s linear infinite;
  }

  /* Bandeau WordArt maudit */
  form::before {
    content: "🚨 FREE HACKER PASSW0RD GENERATOR 2004 (NO VIRUS 100%) 🚨";
    grid-column: 1 / -1;
    text-align: center;
    font-family: Impact, "Arial Black", sans-serif;
    font-size: 1.4rem;
    line-height: 1.1;
    color: #ffff00;
    background: #0000ff;
    border: 6px groove #ff00ff;
    padding: 0.6rem;
    text-shadow:
      3px 3px 0 #ff0000,
      6px 6px 0 #00ff00,
      9px 9px 0 #000;
    animation: textGlitch 0.3s steps(2) infinite;
  }

  /* Bannière du bas inutile et anxiogène */
  form::after {
    content: "⚠️ SYSTEM OVERHEAT - CPU 999% - DO NOT CLOSE THIS TAB ⚠️";
    grid-column: 1 / -1;
    text-align: center;
    font-family: "Courier New", monospace;
    font-weight: 900;
    font-size: 0.85rem;
    color: #ff0000;
    background: #ffff00;
    border: 4px dotted #000;
    padding: 0.4rem;
    animation: textGlitch 0.15s infinite;
  }

  /* Labels illisibles */
  label {
    font-size: 1.2rem;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: 0.18em;
    color: #ff00ff;
    background: #ffff00;
    padding: 0.3rem 0.5rem;
    border: 5px ridge #0000ff;
    text-shadow:
      2px 2px 0 #00ff00,
      -2px -2px 0 #ff0000,
      4px 4px 0 #000;
    transform: rotate(-4deg) skewX(-15deg);
    box-shadow: 7px 7px 0 #000;
  }

  label:nth-of-type(even) {
    color: #00ff00;
    background: #ff0000;
    transform: rotate(5deg) skewX(18deg);
  }

  label:hover {
    transform: scale(1.8) rotate(180deg) !important;
    background: #000;
    color: #fff;
  }

  /* Checkboxes démesurées */
  input[type="checkbox"] {
    appearance: none;
    -webkit-appearance: none;
    width: 90px;
    height: 44px;
    background: #000;
    border: 6px outset #ff0000;
    border-radius: 50%;
    position: relative;
    box-shadow: 0 0 25px #ff00ff, 6px 6px 0 #000;
  }

  input[type="checkbox"]::after {
    content: "BEURK";
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: Impact, sans-serif;
    font-size: 1.1rem;
    color: #ff0000;
  }

  input[type="checkbox"]:checked {
    background: #00ff00;
    border: 6px inset #0000ff;
    border-radius: 0;
    transform: rotate(15deg) scale(1.15);
  }

  input[type="checkbox"]:checked::after {
    content: "OH OUI";
    color: #0000ff;
  }

  /* Select de l'enfer */
  select {
    font-family: "Comic Sans MS", cursive;
    font-size: 1.6rem;
    font-weight: 900;
    color: #ff00ff;
    background: #00ff00;
    border: 7px groove #ff0000;
    padding: 0.4rem 1rem;
    transform: rotate(-6deg);
    box-shadow: -8px 8px 0 #0000ff;
  }

  /* Champ Password */
  label:not([for]) {
    grid-column: 1 / -1;
    text-align: center;
    background: #000;
    color: #00ffff;
    border: 5px solid #ff00ff;
    transform: rotate(2deg);
    font-size: 1.4rem;
  }

  input[type="text"] {
    grid-column: 1 / -1;
    width: 100%;
    padding: 1.2rem;
    font-family: Impact, "Courier New", monospace;
    font-size: 2rem;
    letter-spacing: 0.25em;
    text-align: center;
    color: #ff0000;
    background: #ffff00;
    border: 10px inset #00ff00;
    box-shadow:
      inset 0 0 30px #ff00ff,
      10px 10px 0 #0000ff;
    text-shadow: 3px 3px 0 #00ffff, -3px -3px 0 #000;
    transform: skewX(-10deg);
  }

  input[type="text"]::placeholder {
    color: #00ff00;
    text-shadow: none;
  }

  /* Bouton d'auto-destruction */
  button[type="submit"] {
    grid-column: 1 / -1;
    width: 100%;
    padding: 1.3rem;
    font-family: "Comic Sans MS", Impact, sans-serif;
    font-size: 2.2rem;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #ffff00;
    background: repeating-linear-gradient(90deg, #ff0000 0px 20px, #0000ff 20px 40px, #00ff00 40px 60px);
    border: 10px ridge #ff00ff;
    border-radius: 999px 0 999px 0;
    text-shadow: 4px 4px 0 #000, -2px -2px 0 #00ffff;
    box-shadow: 0 0 50px #ffff00, 12px 12px 0 #000;
    animation: panicOrbit 0.9s linear infinite;
  }

  button[type="submit"]:hover {
    transform: translate(120px, -80px) rotate(140deg) scale(0.6) !important;
    background: #000;
    color: #ff0000;
    animation: none;
  }
		</style>
	</head>
	<body>
		<form action="" method="POST">
			<label for="minuscule">Minuscule</label>
			<input type="checkbox" id="minuscule" name="minuscule" value="1" $isMinusculeChecked>
			<label for="majuscule">Majuscule</label>
			<input type="checkbox" id="majuscule" name="majuscule" value="1" $isMajusculeChecked>
			<label for="specials">Charactères spéciaux</label>
			<input type="checkbox" id="specials" name="specials" value="1" $isSpecialsChecked>
			<label for="num	ber">Chiffre</label>
			<input type="checkbox" id="number" name="number" value="1" $isNumberChecked>
			<label for="char">Nombre de charactères</label>
			<select id="char" name="char" required>
				$selectOption
			</select>
			<label>Password</label>
			<input placeholder="nothing" type="text" value="$password"/>
			<button type="submit">Request</button>
		</form>
	</body>
</html>
HTML;

echo $html;
