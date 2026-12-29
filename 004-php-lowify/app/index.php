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

$topArtists = [];
try {
	$topArtists = $db->executeQuery(<<<SQL
		SELECT id, name, biography, cover, monthly_listeners
		FROM artist
		ORDER BY monthly_listeners DESC
		LIMIT 5
		SQL);
} catch (PDOException $e) {
	handleError("Erreur lors de la récupération des artistes.");
}

$topArtistList = "";
foreach ($topArtists as $topArtist) {
	$topArtistList .= renderArtistCard($topArtist);
}

$topAlbumsReleased = [];
try {
    $topAlbumsReleased = $db->executeQuery(<<<SQL
		SELECT album.id, album.name, album.artist_id, album.cover, album.release_date, artist.name AS artistName
		FROM album
		INNER JOIN artist ON artist.id = album.artist_id
		ORDER BY release_date DESC
		LIMIT 5
	SQL);
} catch (PDOException $e) {
    handleError("Impossible de lire les dernières sorties.");
}

$topAlbumListReleased = "";
foreach ($topAlbumsReleased as $topAlbumReleased) {
	$topAlbumListReleased .= renderAlbumCard($topAlbumReleased);
}

$topAlbums = [];
try {
    $topAlbums = $db->executeQuery(<<<SQL
		SELECT album.id, album.name, album.artist_id, album.cover, album.release_date, artist.name AS artistName, (
		SELECT AVG(note)
		FROM song
		WHERE album_id = album.id
		) AS moyenne
		FROM album
		INNER JOIN artist ON artist.id = album.artist_id
		ORDER BY moyenne DESC
		LIMIT 5
	SQL);
} catch (PDOException $e) {
    handleError("Impossible de lire les albums les mieux notés.");
}

$topAlbumList= "";
foreach ($topAlbums as $topAlbum) {
	$topAlbumList .= renderAlbumCard($topAlbum);
}

$renderHeader = renderHeader("Accueil");

$html =<<<HTML
<div class="min-h-screen bg-black text-white font-['Figtree',sans-serif] antialiased">
	$renderHeader
	<main class="relative mx-2 mb-2 lg:ml-[296px] min-h-[calc(100vh-72px)] overflow-hidden rounded-lg bg-[#121212] pb-16">
		<div class="absolute inset-x-0 top-0 h-80 bg-linear-to-b from-[#1f3b2b] to-transparent pointer-events-none"></div>
		<div class="relative">
			<div class="flex gap-2 px-6 pt-6">
				<span class="rounded-full bg-white px-3 py-1.5 text-sm font-medium text-black">Tout</span>
				<a href="/artists.php" class="rounded-full bg-white/10 px-3 py-1.5 text-sm font-medium text-white hover:bg-white/20 transition-colors">Artistes</a>
			</div>
		<section class="px-6 pt-8 scroll-mt-20">
			<div class="flex items-end justify-between mb-2">
				<h2 class="text-2xl font-bold tracking-tight">Top trending</h2>
				<a href="/artists.php" class="text-sm font-bold text-[#b3b3b3] hover:underline">Tout afficher</a>
			</div>
			<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 -mx-3">
				$topArtistList
			</div>
		</section>
		<section class="px-6 pt-8 scroll-mt-20">
			<div class="flex items-end justify-between mb-2">
				<h2 class="text-2xl font-bold tracking-tight">Top sorties</h2>

			</div>
			<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 -mx-3">
				$topAlbumListReleased
			</div>
		</section>
		<section class="px-6 pt-8 scroll-mt-20">
			<div class="flex items-end justify-between mb-2">
				<h2 class="text-2xl font-bold tracking-tight">Top albums</h2>

			</div>
			<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 -mx-3">
				$topAlbumList
			</div>
		</section>
		</div>
	</main>
</div>
HTML;

echo new HTMLPage("Lowify - Accueil")
    ->setupNavigationTransition()
    ->setupTailwind()
    ->addContent($html)
    ->render();
