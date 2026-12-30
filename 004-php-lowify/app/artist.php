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

// artist ID
$artistId = null;

if (true === isset($_GET["id"])) {
	$artistId = validateIntInput($_GET["id"]);
}

if (true === is_null($artistId)) {
    handleError("ID d'artiste invalide ou mal formaté passé en paramètre.");
}

// récupération de l'artiste
$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
        SELECT *
        FROM artist
        WHERE id = :id
        SQL, ['id' => $artistId]);
} catch (PDOException $e) {
    handleError("Impossible de lire l'artiste.");
}

if (1 !== count($artists)) {
    handleError("Impossible de trouver l'artiste.");
}

$artist = $artists[0];

// récupération des 5 titres les mieux notés, avec la cover de leur album
$songs = [];
try {
    $songs = $db->executeQuery(<<<SQL
		SELECT song.id, song.name, song.duration, song.note, album.cover
		FROM song
		INNER JOIN album ON album.id = song.album_id
		WHERE song.artist_id = :id
		ORDER BY song.note DESC
		LIMIT 5
		SQL, ['id' => $artistId]);
} catch (PDOException $e) {
    handleError("Impossible de lire les titres de l'artiste.");
}

$songList = "";
foreach ($songs as $song) {
	$songList .= renderSongCard($song);
}

// récupération des albums de l'artiste
$albums = [];
try {
    $albums = $db->executeQuery(<<<SQL
        SELECT album.id, album.name, album.cover, album.release_date, artist.name AS artistName
        FROM album
        INNER JOIN artist ON artist.id = album.artist_id
        WHERE artist_id = :id
        ORDER BY release_date DESC
        SQL, ['id' => $artistId]);
} catch (PDOException $e) {
    handleError("Impossible de lire les albums de l'artiste.");
}

$albumList = "";
foreach ($albums as $album) {
	$albumList .= renderAlbumCard($album);
}

$id = htmlspecialchars($artist["id"]);
$name = htmlspecialchars($artist["name"]);
$biography = htmlspecialchars($artist["biography"]);
$cover = htmlspecialchars($artist["cover"]);
$monthly_listeners = monthly_listeners(htmlspecialchars($artist["monthly_listeners"]));

$renderHeader = renderHeader("Artiste");

$html =<<<HTML
<div class="min-h-screen bg-black text-white font-['Figtree',sans-serif] antialiased">
	$renderHeader
	<main class="relative mx-2 mb-2 lg:ml-[296px] min-h-[calc(100vh-72px)] overflow-hidden rounded-lg bg-[#121212] pb-16">
		<div class="absolute left-6 top-6 z-10 flex gap-2">
			<a href="/index.php" class="rounded-full bg-white/10 px-3 py-1.5 text-sm font-medium text-white hover:bg-white/20 transition-colors">Tout</a>
			<a href="/artists.php" class="rounded-full bg-white px-3 py-1.5 text-sm font-medium text-black">Artistes</a>
		</div>
		<header class="flex flex-col md:flex-row items-center md:items-end gap-6 px-6 pt-24 pb-6 bg-linear-to-b from-[#535353] to-[#2a2a2a]">
			<img src="{$cover}" alt="$name"
			     class="size-44 md:size-58 shrink-0 rounded-full object-cover shadow-[0_4px_60px_rgba(0,0,0,0.5)]">
			<div class="flex flex-col gap-2 text-center md:text-left min-w-0">
				<span class="flex items-center justify-center md:justify-start gap-2 text-sm">
					<svg viewBox="0 0 24 24" class="size-6" aria-hidden="true"><path d="M12 1.5l2.6 1.9 3.2-.1 1 3 2.6 1.9-1 3.1 1 3.1-2.6 1.9-1 3-3.2-.1L12 22.5l-2.6-1.9-3.2.1-1-3-2.6-1.9 1-3.1-1-3.1 2.6-1.9 1-3 3.2.1z" fill="#4cb3ff"/><path d="M8 12.2l2.7 2.7L16.2 9.4" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					Artiste vérifié
				</span>
				<h1 class="text-5xl md:text-8xl font-black tracking-tighter leading-none break-words">$name</h1>
				<p class="mt-3 text-base">$monthly_listeners auditeurs mensuels</p>
				<span class="text-xs text-white/40">#$id</span>
			</div>
		</header>

		<div class="bg-linear-to-b from-[#2a2a2a] to-[#121212] to-[232px]">
			<div class="flex items-center gap-6 px-6 py-6">
				<button class="grid place-items-center size-14 rounded-full bg-[#1ed760] text-black shadow-[0_8px_8px_rgba(0,0,0,0.3)] hover:scale-105 hover:bg-[#3be477] transition cursor-pointer" aria-label="Lecture">
					<svg viewBox="0 0 24 24" class="size-7" aria-hidden="true"><path d="M7.05 3.6a1 1 0 0 1 1.52-.85l12.48 7.4a1 1 0 0 1 0 1.7L8.57 19.25a1 1 0 0 1-1.52-.85V3.6z" fill="currentColor"/></svg>
				</button>
				<button class="rounded-full border border-[#7c7c7c] px-4 py-1.5 text-sm font-bold hover:border-white hover:scale-105 transition cursor-pointer">Suivre</button>
				<button class="grid place-items-center size-10 text-[#b3b3b3] hover:text-white hover:scale-105 transition cursor-pointer" aria-label="Plus d'options">
					<svg viewBox="0 0 24 24" class="size-7" aria-hidden="true"><circle cx="5" cy="12" r="1.8" fill="currentColor"/><circle cx="12" cy="12" r="1.8" fill="currentColor"/><circle cx="19" cy="12" r="1.8" fill="currentColor"/></svg>
				</button>
			</div>

		<section class="px-6 pt-8 scroll-mt-20">
			<div class="flex items-end justify-between mb-2">
				<h2 class="text-2xl font-bold tracking-tight">Populaires</h2>

			</div>
			<ol class="max-w-4xl [counter-reset:track]">
				$songList
			</ol>
		</section>
		<section class="px-6 pt-8 scroll-mt-20">
			<div class="flex items-end justify-between mb-2">
				<h2 class="text-2xl font-bold tracking-tight">Discographie</h2>

			</div>
			<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 -mx-3">
				$albumList
			</div>
		</section>
		<section class="px-6 pt-8 scroll-mt-20">
			<div class="flex items-end justify-between mb-2">
				<h2 class="text-2xl font-bold tracking-tight">À propos</h2>

			</div>
			<div class="relative max-w-3xl overflow-hidden rounded-lg bg-[#242424] mt-2">
				<img src="{$cover}" alt="" class="h-64 md:h-96 w-full object-cover opacity-70">
				<div class="absolute inset-0 bg-linear-to-t from-black/90 via-black/40 to-transparent"></div>
				<div class="absolute inset-x-0 bottom-0 p-8">
					<p class="font-bold">$monthly_listeners auditeurs mensuels</p>
					<p class="mt-2 line-clamp-4 text-[#b3b3b3] leading-relaxed">$biography</p>
				</div>
			</div>
		</section>
		</div>
	</main>
</div>
HTML;

echo new HTMLPage("Lowify - Artiste")
    ->setupNavigationTransition()
    ->setupTailwind()
    ->addContent($html)
    ->render();
