<?php

session_start();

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

$artists = [];
try {
	$artists = $db->executeQuery(
		<<<SQL
			SELECT *
			FROM artist
		SQL);
} catch (PDOException $e) {
	handleError("Erreur lors de la récupération des artistes.");
}

$artistList = "";
foreach ($artists as $artist) {
	$artistList .= renderArtistCard($artist);
}

$renderHeader = renderHeader("Artistes");

$html = <<<HTML
<div class="min-h-screen bg-black text-white font-['Figtree',sans-serif] antialiased">
	$renderHeader
	<main class="relative mx-2 mb-2 lg:ml-[296px] min-h-[calc(100vh-72px)] overflow-hidden rounded-lg bg-[#121212] pb-16">
		<header class="px-6 pt-6 pb-6 bg-linear-to-b from-[#1f3b2b] to-[#121212]">
			<div class="flex gap-2 mb-14">
				<a href="/index.php" class="rounded-full bg-white/10 px-3 py-1.5 text-sm font-medium text-white hover:bg-white/20 transition-colors">Tout</a>
				<span class="rounded-full bg-white px-3 py-1.5 text-sm font-medium text-black">Artistes</span>
			</div>
			<p class="text-sm font-bold">Parcourir</p>
			<h1 class="mt-2 text-5xl md:text-7xl font-black tracking-tighter leading-none">Artistes</h1>
		</header>
		<section class="px-6">
			<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 -mx-3">
				$artistList
			</div>
		</section>
	</main>
</div>
HTML;

echo new HTMLPage("Lowify - Artistes")
	-> setupNavigationTransition()
	-> setupTailwind()
	-> addContent($html)
	-> render();
