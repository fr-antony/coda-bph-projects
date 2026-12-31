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

$query = null;

if (false === isset($_GET["query"]) || false === is_string($_GET["query"]) || 0 === strlen(htmlspecialchars($_GET["query"]))) {
	handleError("Recherche invalide ou mal formaté.");
}

$query = $_GET["query"];
$like = "%".$_GET["query"]."%";

// Search Artist
$searchArtists = [];
try {
    $searchArtists = $db->executeQuery(<<<SQL
		SELECT *
		FROM artist
		WHERE MATCH (name)
		AGAINST (:query IN NATURAL LANGUAGE MODE)
		OR name LIKE :like
		SQL, ['query' => $query, 'like' => $like]);
} catch (PDOException $e) {
    handleError("Impossible de trouver les artistes.");
}

$searchArtistList = "";
foreach ($searchArtists as $searchArtist) {
	$searchArtistList .= renderArtistCard($searchArtist);
}

// Search Song
$searchSongs = [];
try {
    $searchSongs = $db->executeQuery(<<<SQL
		SELECT song.id, song.name, song.duration, song.note, album.cover, album.name AS albumName, artist.name AS artistName
		FROM song
		INNER JOIN album ON album.id = song.album_id
		INNER JOIN artist ON artist.id = album.artist_id
		WHERE MATCH (song.name)
		AGAINST (:query IN NATURAL LANGUAGE MODE)
		OR song.name LIKE :like
		SQL, ['query' => $query, 'like' => $like]);
} catch (PDOException $e) {
    handleError("Impossible de trouver les sons.");
}

$searchSongList = "";
foreach ($searchSongs as $searchSong) {
	$searchSongList .= renderSongCard($searchSong);
}

// Search Album
$searchAlbums = [];
try {
    $searchAlbums = $db->executeQuery(<<<SQL
		SELECT album.*, artist.name AS artistName
		FROM album
		INNER JOIN artist ON artist.id = album.artist_id
		WHERE MATCH (album.name)
		AGAINST (:query IN NATURAL LANGUAGE MODE)
		OR album.name LIKE :like
		SQL, ['query' => $query, 'like' => $like]);
} catch (PDOException $e) {
    handleError("Impossible de trouver les albums.");
}

$searchAlbumList = "";
foreach ($searchAlbums as $searchAlbum) {
	$searchAlbumList .= renderAlbumCard($searchAlbum);
}

$queryAffichage = htmlspecialchars($_GET["query"]);

$renderHeader = renderHeader("$query");

$searchArtistNothing = 0 === strlen($searchArtistList) ? "Aucune correspondance trouvée." : "";
$searchAlbumNothing = 0 === strlen($searchAlbumList) ? "Aucune correspondance trouvée." : "";
$searchSongNothing = 0 === strlen($searchSongList) ? "Aucune correspondance trouvée." : "";

$html = <<<HTML
<div class="min-h-screen bg-black text-white font-['Figtree',sans-serif] antialiased">
	$renderHeader
	<main class="relative mx-2 mb-2 lg:ml-[296px] min-h-[calc(100vh-72px)] overflow-hidden rounded-lg bg-[#121212] pb-16">
		<div class="flex gap-2 px-6 pt-6 pb-2">
			<a href="#artistes" class="rounded-full bg-white px-3 py-1.5 text-sm font-medium text-black">Tout</a>
			<a href="#artistes" class="rounded-full bg-white/10 px-3 py-1.5 text-sm font-medium hover:bg-white/20 transition-colors">Artistes</a>
			<a href="#albums" class="rounded-full bg-white/10 px-3 py-1.5 text-sm font-medium hover:bg-white/20 transition-colors">Albums</a>
			<a href="#titres" class="rounded-full bg-white/10 px-3 py-1.5 text-sm font-medium hover:bg-white/20 transition-colors">Titres</a>
		</div>

		<section class="px-6 pt-4">
			<p class="text-sm text-[#b3b3b3]">Résultats de la recherche</p>
			<h1 class="mt-1 text-3xl md:text-5xl font-black tracking-tight break-words">« $queryAffichage »</h1>
		</section>

		<section class="px-6 pt-8 scroll-mt-20" id="artistes">
			<div class="flex items-end justify-between mb-2">
				<h2 class="text-2xl font-bold tracking-tight">Artistes</h2>

			</div>
			<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 -mx-3">
				$searchArtistList
			</div>
			<p class="py-4 text-[#b3b3b3] empty:hidden">$searchArtistNothing</p>
		</section>
		<section class="px-6 pt-8 scroll-mt-20" id="albums">
			<div class="flex items-end justify-between mb-2">
				<h2 class="text-2xl font-bold tracking-tight">Albums</h2>

			</div>
			<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 -mx-3">
				$searchAlbumList
			</div>
			<p class="py-4 text-[#b3b3b3] empty:hidden">$searchAlbumNothing</p>
		</section>
		<section class="px-6 pt-8 scroll-mt-20" id="titres">
			<div class="flex items-end justify-between mb-2">
				<h2 class="text-2xl font-bold tracking-tight">Titres</h2>

			</div>
			<ol class="max-w-5xl [counter-reset:track]">
				$searchSongList
			</ol>
			<p class="py-4 text-[#b3b3b3] empty:hidden">$searchSongNothing</p>
		</section>
	</main>
</div>
HTML;

echo new HTMLPage("Lowify - $query")
    ->setupNavigationTransition()
    ->setupTailwind()
    ->addContent($html)
    ->render();
