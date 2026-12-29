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

// album ID
$albumId = null;

if (true === isset($_GET["id"])) {
	$albumId = validateIntInput($_GET["id"]);
}

if (true === is_null($albumId)) {
    handleError("ID d'album invalide ou mal formaté passé en paramètre.");
}

// récupération de l'album
$albums = [];
try {
    $albums = $db->executeQuery(<<<SQL
		SELECT album.*, artist.name AS artistName, artist.id AS artistId
		FROM album
		INNER JOIN artist ON artist.id = album.artist_id
		WHERE album.id = :id
		SQL, ['id' => $albumId]);
} catch (PDOException $e) {
    handleError("Impossible de lire l'album.");
}

if (1 !== count($albums)) {
    handleError("Impossible de trouver l'album.");
}

$album = $albums[0];

$songs = [];
try {
    $songs = $db->executeQuery(<<<SQL
		SELECT song.*, album.cover
		FROM song
		INNER JOIN album ON album.id = song.album_id
		WHERE song.album_id = :id
		SQL, ['id' => $albumId]);
} catch (PDOException $e) {
    handleError("Impossible de lire les titres de l'album.");
}

$songList = "";
foreach ($songs as $song) {
	$songList .= renderSongCard($song);
}

$id = htmlspecialchars($album["id"]);
$name = htmlspecialchars($album["name"]);
$artistName = htmlspecialchars($album["artistName"]);
$artistId = htmlspecialchars($album["artistId"]);
$cover = htmlspecialchars($album["cover"]);
$release = date_create(htmlspecialchars($album["release_date"]));
$release = date_format($release, 'Y');

$renderHeader = renderHeader("Album");

$html =<<<HTML
<div class="min-h-screen bg-black text-white font-['Figtree',sans-serif] antialiased">
	$renderHeader
	<main class="relative mx-2 mb-2 lg:ml-[296px] min-h-[calc(100vh-72px)] overflow-hidden rounded-lg bg-[#121212] pb-16" data-album-id="$id">
		<div class="absolute left-6 top-6 z-10 flex gap-2">
			<a href="/index.php" class="rounded-full bg-white/10 px-3 py-1.5 text-sm font-medium text-white hover:bg-white/20 transition-colors">Tout</a>
			<a href="/artists.php" class="rounded-full bg-white/10 px-3 py-1.5 text-sm font-medium text-white hover:bg-white/20 transition-colors">Artistes</a>
		</div>
		<header class="flex flex-col md:flex-row items-center md:items-end gap-6 px-6 pt-24 pb-6 bg-linear-to-b from-[#4a3b5c] to-[#2b2236]">
			<img src="$cover" alt="$name"
			     class="size-48 md:size-58 shrink-0 rounded object-cover shadow-[0_4px_60px_rgba(0,0,0,0.5)]">
			<div class="flex flex-col gap-2 text-center md:text-left min-w-0">
				<span class="text-sm">Album</span>
				<h1 class="text-4xl md:text-7xl font-black tracking-tighter leading-none break-words">$name</h1>
				<p class="mt-3 flex items-center justify-center md:justify-start gap-1 text-sm">
					<a class="font-bold text-white hover:underline" href="/artist.php?id=$artistId">$artistName</a>
					<span class="text-white/70">• $release</span>
				</p>
			</div>
		</header>

		<div class="bg-linear-to-b from-[#2b2236] to-[#121212] to-[232px]">
			<div class="flex items-center gap-6 px-6 py-6">
				<button class="grid place-items-center size-14 rounded-full bg-[#1ed760] text-black shadow-[0_8px_8px_rgba(0,0,0,0.3)] hover:scale-105 hover:bg-[#3be477] transition cursor-pointer" aria-label="Lecture">
					<svg viewBox="0 0 24 24" class="size-7" aria-hidden="true"><path d="M7.05 3.6a1 1 0 0 1 1.52-.85l12.48 7.4a1 1 0 0 1 0 1.7L8.57 19.25a1 1 0 0 1-1.52-.85V3.6z" fill="currentColor"/></svg>
				</button>
				<button class="grid place-items-center size-8 rounded-full border-2 border-[#b3b3b3] text-[#b3b3b3] hover:border-white hover:text-white hover:scale-105 transition cursor-pointer" aria-label="Ajouter à la bibliothèque">
					<svg viewBox="0 0 16 16" class="size-4" aria-hidden="true"><path d="M8 3v10M3 8h10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
				</button>
				<button class="grid place-items-center size-10 text-[#b3b3b3] hover:text-white hover:scale-105 transition cursor-pointer" aria-label="Plus d'options">
					<svg viewBox="0 0 24 24" class="size-7" aria-hidden="true"><circle cx="5" cy="12" r="1.8" fill="currentColor"/><circle cx="12" cy="12" r="1.8" fill="currentColor"/><circle cx="19" cy="12" r="1.8" fill="currentColor"/></svg>
				</button>
			</div>

			<section class="px-6">
				<div class="grid grid-cols-[16px_minmax(0,1fr)_auto] md:grid-cols-[16px_minmax(0,1fr)_80px_64px] items-center gap-4 h-9 px-4 mb-4 border-b border-white/10 text-sm text-[#b3b3b3]">
				<span class="text-center">#</span>
				<span>Titre</span>
				<span class="hidden md:inline">Note</span>
				<svg viewBox="0 0 16 16" class="ml-auto size-4" aria-hidden="true"><circle cx="8" cy="8" r="6.5" fill="none" stroke="currentColor" stroke-width="1.3"/><path d="M8 4.5V8l2.5 1.5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
			</div>
				<ol class="[counter-reset:track]">
					$songList
				</ol>
				<p class="mt-8 px-4 text-sm text-[#b3b3b3]">© $release $artistName</p>
			</section>
		</div>
	</main>
</div>
HTML;

echo new HTMLPage("Lowify - Album")
    ->setupNavigationTransition()
    ->setupTailwind()
    ->addContent($html)
    ->render();
