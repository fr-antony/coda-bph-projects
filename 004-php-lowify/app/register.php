<?php

session_start();

if (isset($_SESSION['user_id'])) {
	header("Location: /index.php");
	exit;
}

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";

$db = null;
try {
    $db = new DatabaseManager(
        "mysql:host=mysql;dbname=lowify;charset=utf8mb4",
        "lowify",
        "lowifypassword"
    );
} catch (PDOException $e) {
    handleError("Impossible de se connecter à la base de données.");
}

$erreurForm = [];

if (true === isset($_POST["email"]) && is_string($_POST["email"])) {
	$valueForm = htmlspecialchars($_POST["email"]);
} else {
	$valueForm = "";
}

if ("POST" === $_SERVER["REQUEST_METHOD"]) {
	if (isset($_POST["email"], $_POST["password"], $_POST["confirm-password"]) && is_string($_POST["email"]) && is_string($_POST["password"]) && is_string($_POST["confirm-password"])) {
		if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
			$erreurForm[] = "E-mail invalide";
		}
		if ($_POST["password"] !== $_POST["confirm-password"]) {
			$erreurForm[] = "Les mots de passe ne correspondent pas.";
		}

		$similarAccount = [];
		try {
			$similarAccount = $db->executeQuery(<<<SQL
				SELECT email
				FROM user
				WHERE email = :email
			SQL, ['email' => $_POST["email"]]);
		} catch (PDOException $e) {
			handleError("Impossible de vérifier l’adresse e-mail.");
		}

		if (true !== empty($similarAccount)) {
			$erreurForm[] = "Un compte existe déjà avec cet e-mail.";
		}

		$validatePassword = validatePassword($_POST["password"]);
		$erreurForm = array_merge($erreurForm, $validatePassword);

		if (true === empty($erreurForm)) {
			try {
				$register = $db->executeUpdate(<<<SQL
					INSERT INTO user (email, password)
					VALUES (:email, :password)
				SQL, ['email' => $_POST["email"], 'password' => password_hash($_POST["password"], PASSWORD_DEFAULT)]);

				header("Location: /login.php?registered=1");

				exit;
			} catch (PDOException $e) {
				handleError("Impossible d'enregistrer le compte.");
			}
		}
	} else {
		$erreurForm[] = "Information incomplète.";
	}
}

$printErreurForm = "";
foreach ($erreurForm as $erreur) {
	$printErreurForm .= renderRegister($erreur);
}

$renderHeader = renderHeader("Inscription");

$html = <<<HTML
<div class="min-h-screen bg-black text-white font-['Figtree',sans-serif] antialiased">
	$renderHeader
	<main class="relative mx-2 mb-2 lg:ml-[296px] min-h-[calc(100vh-72px)] overflow-hidden rounded-lg bg-linear-to-b from-[#2a2a2a] to-[#121212] pb-16">
		<div class="mx-auto flex max-w-md flex-col items-center px-6 pt-14">
			<span class="grid place-items-center size-12 rounded-full bg-[#1ed760] text-black">
				<svg viewBox="0 0 24 24" class="size-7" aria-hidden="true"><path d="M5 10v4M9 7v10M13 4v16M17 8v8M21 11v2" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" fill="none"/></svg>
			</span>
			<h1 class="mt-6 text-center text-4xl md:text-5xl font-black tracking-tight leading-tight">Inscrivez-vous pour commencer à écouter</h1>

			<ul class="mt-8 w-full rounded-md bg-[#e91429] px-4 py-3 text-sm font-medium text-white list-disc list-inside space-y-1 empty:hidden">$printErreurForm</ul>

			<form method="POST" class="mt-8 flex w-full flex-col gap-5">
				<div class="flex flex-col gap-2">
					<label for="email" class="text-sm font-bold">Adresse e-mail</label>
					<input type="email" id="email" name="email" value="$valueForm" placeholder="nom@domaine.com" required
					       class="h-12 rounded-md bg-[#121212] px-3 text-base text-white placeholder:text-[#7c7c7c] ring-1 ring-[#7c7c7c] hover:ring-white focus:ring-2 focus:ring-white outline-none transition">
				</div>
				<div class="flex flex-col gap-2">
					<label for="password" class="text-sm font-bold">Mot de passe</label>
					<input type="password" id="password" name="password" placeholder="Mot de passe" required
					       class="h-12 rounded-md bg-[#121212] px-3 text-base text-white placeholder:text-[#7c7c7c] ring-1 ring-[#7c7c7c] hover:ring-white focus:ring-2 focus:ring-white outline-none transition">
					<p class="text-xs text-[#b3b3b3]">Au moins 12 caractères, avec une majuscule, une minuscule, un chiffre et un caractère spécial.</p>
				</div>
				<div class="flex flex-col gap-2">
					<label for="confirm-password" class="text-sm font-bold">Confirmer votre mot de passe</label>
					<input type="password" id="confirm-password" name="confirm-password" placeholder="Confirmer votre mot de passe" required
					       class="h-12 rounded-md bg-[#121212] px-3 text-base text-white placeholder:text-[#7c7c7c] ring-1 ring-[#7c7c7c] hover:ring-white focus:ring-2 focus:ring-white outline-none transition">
				</div>
				<input type="submit" value="S'inscrire"
				       class="mt-3 h-12 cursor-pointer rounded-full bg-[#1ed760] text-base font-bold text-black hover:scale-[1.02] hover:bg-[#3be477] transition">
			</form>

			<div class="my-8 h-px w-full bg-[#292929]"></div>
			<p class="text-[#b3b3b3]">Vous avez déjà un compte ?
				<a href="/login.php" class="font-semibold text-white underline hover:text-[#1ed760]">Connectez-vous ici</a>.
			</p>
		</div>
	</main>
</div>
HTML;

echo new HTMLPage("Lowify - Inscription")
    ->setupNavigationTransition()
    ->setupTailwind()
    ->addContent($html)
    ->render();
