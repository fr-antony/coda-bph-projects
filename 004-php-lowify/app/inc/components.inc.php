<?php

function renderArtistCard(array $artistData): string {
	$name = htmlspecialchars($artistData["name"]);
	$cover = htmlspecialchars($artistData["cover"]);
	$link = htmlspecialchars($artistData["id"]);

	return <<<HTML
		<a href="/artist.php?id=$link" class="group block rounded-md p-3 hover:bg-[#1f1f1f] transition-colors duration-300">
			<div class="relative mb-3">
				<img src="$cover" alt="$name" loading="lazy" class="w-full aspect-square rounded-full object-cover shadow-[0_8px_24px_rgba(0,0,0,0.5)]">
				<span class="absolute right-2 bottom-2 grid place-items-center size-12 rounded-full bg-[#1ed760] text-black shadow-[0_8px_8px_rgba(0,0,0,0.3)] opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 hover:scale-105 hover:bg-[#3be477] transition duration-300">
					<svg viewBox="0 0 24 24" class="size-6" aria-hidden="true"><path d="M7.05 3.6a1 1 0 0 1 1.52-.85l12.48 7.4a1 1 0 0 1 0 1.7L8.57 19.25a1 1 0 0 1-1.52-.85V3.6z" fill="currentColor"/></svg>
				</span>
			</div>
			<div class="truncate text-base font-semibold text-white">$name</div>
			<div class="mt-1 text-sm text-[#b3b3b3]">Artiste</div>
		</a>
	HTML;
}

function renderSongCard(array $songData): string {
	$id = htmlspecialchars($songData["id"]);
	$name = htmlspecialchars($songData["name"]);
	$note = htmlspecialchars($songData["note"]);
	$cover = htmlspecialchars($songData["cover"]);
	$albumName = (true === isset($songData["albumName"])) ? htmlspecialchars($songData["albumName"]) : "";
	$artistName = (true === isset($songData["artistName"])) ? htmlspecialchars($songData["artistName"]) : "";

	$init = htmlspecialchars($songData["duration"]);
	$minutes = floor($init / 60) % 60;
	$seconds = $init % 60;

	if ($seconds < 10){
		$duration = "$minutes:0$seconds";
	}
	else {
		$duration = "$minutes:$seconds";
	}

	return <<<HTML
		<li class="group grid grid-cols-[16px_minmax(0,1fr)_auto] md:grid-cols-[16px_minmax(0,1fr)_80px_64px] items-center gap-4 h-14 px-4 rounded-md text-sm text-[#b3b3b3] hover:bg-white/10 transition-colors [counter-increment:track]" data-song-id="$id">
			<span class="relative grid place-items-center tabular-nums">
				<span class="group-hover:invisible before:content-[counter(track)]"></span>
				<svg viewBox="0 0 24 24" class="absolute size-3.5 text-white invisible group-hover:visible" aria-hidden="true"><path d="M7.05 3.6a1 1 0 0 1 1.52-.85l12.48 7.4a1 1 0 0 1 0 1.7L8.57 19.25a1 1 0 0 1-1.52-.85V3.6z" fill="currentColor"/></svg>
			</span>
			<span class="flex items-center gap-3 min-w-0">
				<img src="$cover" alt="" loading="lazy" class="size-10 shrink-0 rounded object-cover">
				<span class="flex flex-col min-w-0">
					<span class="truncate text-base text-white">$name</span>
					<span class="truncate text-sm text-[#b3b3b3] [&:not(:has(span:not(:empty)))]:hidden"><span class="empty:hidden">$artistName</span><span class="empty:hidden before:content-['_•_']">$albumName</span></span>
				</span>
			</span>
			<span class="hidden md:inline tabular-nums"><span class="text-[#1ed760]">★</span> $note</span>
			<span class="text-right tabular-nums">$duration</span>
		</li>
	HTML;
}

function renderAlbumCard(array $albumData): string {
	$id = htmlspecialchars($albumData["id"]);
	$name = htmlspecialchars($albumData["name"]);
	$cover = htmlspecialchars($albumData["cover"]);
	$artistName = htmlspecialchars($albumData["artistName"]);
	$release = date_create(htmlspecialchars($albumData["release_date"]));
	$release = date_format($release, 'Y');

	return <<<HTML
		<a href="/album.php?id=$id" class="group block rounded-md p-3 hover:bg-[#1f1f1f] transition-colors duration-300">
			<div class="relative mb-3">
				<img src="$cover" alt="$name" loading="lazy" class="w-full aspect-square rounded-md object-cover shadow-[0_8px_24px_rgba(0,0,0,0.5)]">
				<span class="absolute right-2 bottom-2 grid place-items-center size-12 rounded-full bg-[#1ed760] text-black shadow-[0_8px_8px_rgba(0,0,0,0.3)] opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 hover:scale-105 hover:bg-[#3be477] transition duration-300">
					<svg viewBox="0 0 24 24" class="size-6" aria-hidden="true"><path d="M7.05 3.6a1 1 0 0 1 1.52-.85l12.48 7.4a1 1 0 0 1 0 1.7L8.57 19.25a1 1 0 0 1-1.52-.85V3.6z" fill="currentColor"/></svg>
				</span>
			</div>
			<div class="truncate text-base font-semibold text-white">$name</div>
			<div class="mt-1 truncate text-sm text-[#b3b3b3]">$release<span class="empty:hidden before:content-['_•_']">$artistName</span></div>
		</a>
	HTML;
}

function renderHeader(string $page): string {
	if (isset($_SESSION['user_id'])) {
		$emailUser = htmlspecialchars($_SESSION["user_email"]);
		$navUser = <<<HTML
			<span class="hidden sm:flex items-center gap-2 max-w-56 rounded-full bg-[#1f1f1f] py-1 pl-1 pr-3 text-sm font-bold text-white" title="$emailUser">
				<span class="grid place-items-center size-8 shrink-0 rounded-full bg-[#1ed760] text-black">
					<svg viewBox="0 0 24 24" class="size-4" aria-hidden="true"><path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9zm0 2c-4.4 0-8 2.2-8 5v1.5h16V19c0-2.8-3.6-5-8-5z" fill="currentColor"/></svg>
				</span>
				<span class="truncate">$emailUser</span>
			</span>
			<a href="/logout.php" class="whitespace-nowrap rounded-full bg-white px-4 py-2 sm:px-6 sm:py-3 text-sm font-bold text-black hover:scale-105 hover:bg-[#f0f0f0] transition">Se déconnecter</a>
		HTML;
	} else {
		$navUser = <<<HTML
			<a href="/register.php" class="hidden sm:inline px-4 py-2 text-sm font-bold text-[#b3b3b3] hover:text-white hover:scale-105 transition">S'inscrire</a>
			<a href="/login.php" class="whitespace-nowrap rounded-full bg-white px-4 py-2 sm:px-6 sm:py-3 text-sm font-bold text-black hover:scale-105 hover:bg-[#f0f0f0] transition">Se connecter</a>
		HTML;
	}

	return <<<HTML
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800;900&display=swap">

		<!-- Barre du haut -->
		<header class="sticky top-0 z-30 grid grid-cols-[1fr_auto_1fr] items-center gap-2 h-16 px-4 bg-black">
			<a href="/index.php" class="flex items-center gap-2 justify-self-start" title="Lowify - $page">
				<span class="grid place-items-center size-8 rounded-full bg-[#1ed760] text-black">
					<svg viewBox="0 0 24 24" class="size-5" aria-hidden="true"><path d="M5 10v4M9 7v10M13 4v16M17 8v8M21 11v2" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" fill="none"/></svg>
				</span>
				<span class="hidden md:inline text-lg font-extrabold tracking-tight text-white">Lowify</span>
				<span class="hidden xl:inline max-w-40 truncate text-sm text-[#b3b3b3]">· $page</span>
			</a>

			<div class="flex items-center gap-2">
				<a href="/index.php" title="Accueil" class="grid place-items-center size-12 shrink-0 rounded-full bg-[#1f1f1f] text-[#b3b3b3] hover:text-white hover:scale-105 transition">
					<svg viewBox="0 0 24 24" class="size-6" aria-hidden="true"><path d="M12.5 3.25a1 1 0 0 0-1 0l-7.5 4.5A1 1 0 0 0 3.5 8.6V20a1 1 0 0 0 1 1h5v-6h5v6h5a1 1 0 0 0 1-1V8.6a1 1 0 0 0-.5-.86l-7.5-4.5z" fill="currentColor"/></svg>
				</a>
				<form method="GET" action="search.php" class="w-[min(474px,42vw)] sm:w-[min(474px,50vw)]">
					<label class="group flex items-center gap-3 h-12 rounded-full bg-[#1f1f1f] pl-3 pr-2 ring-1 ring-transparent hover:bg-[#2a2a2a] hover:ring-[#333] focus-within:ring-2 focus-within:ring-white transition">
						<svg viewBox="0 0 24 24" class="size-6 shrink-0 text-[#b3b3b3] group-focus-within:text-white" aria-hidden="true"><path d="M10.5 3a7.5 7.5 0 0 1 5.92 12.1l4.24 4.24a1 1 0 0 1-1.42 1.42l-4.24-4.24A7.5 7.5 0 1 1 10.5 3zm0 2a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11z" fill="currentColor"/></svg>
						<input type="text" name="query" placeholder="Que souhaitez-vous écouter ?"
						       class="min-w-0 flex-1 bg-transparent text-base text-white placeholder:text-[#b3b3b3] outline-none">
						<button type="submit" title="Rechercher" class="grid place-items-center h-8 pl-3 border-l border-[#7c7c7c] text-[#b3b3b3] hover:text-white cursor-pointer transition-colors">
							<svg viewBox="0 0 24 24" class="size-6" aria-hidden="true"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M16.5 13.5v6M13.5 16.5h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
						</button>
					</label>
				</form>
			</div>

			<!-- Compte : e-mail + déconnexion si connecté, sinon inscription / connexion -->
			<div class="justify-self-end flex items-center gap-2">
				$navUser
			</div>
		</header>

		<!-- Bibliothèque (colonne de gauche, écrans larges) -->
		<aside class="hidden lg:flex fixed left-2 top-16 bottom-2 z-20 w-[280px] flex-col gap-2">
			<nav class="rounded-lg bg-[#121212] p-2">
				<a href="/index.php" class="flex items-center gap-4 rounded-md px-4 py-3 font-bold text-[#b3b3b3] hover:text-white transition-colors">
					<svg viewBox="0 0 24 24" class="size-6" aria-hidden="true"><path d="M12.5 3.25a1 1 0 0 0-1 0l-7.5 4.5A1 1 0 0 0 3.5 8.6V20a1 1 0 0 0 1 1h5v-6h5v6h5a1 1 0 0 0 1-1V8.6a1 1 0 0 0-.5-.86l-7.5-4.5z" fill="currentColor"/></svg>
					Accueil
				</a>
				<a href="/artists.php" class="flex items-center gap-4 rounded-md px-4 py-3 font-bold text-[#b3b3b3] hover:text-white transition-colors">
					<svg viewBox="0 0 24 24" class="size-6" aria-hidden="true"><path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9zm0 2c-4.42 0-8 2.24-8 5v1a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-1c0-2.76-3.58-5-8-5z" fill="currentColor"/></svg>
					Artistes
				</a>
			</nav>
			<div class="flex-1 rounded-lg bg-[#121212] p-2 overflow-y-auto">
				<div class="flex items-center gap-3 px-4 py-3 font-bold text-[#b3b3b3]">
					<svg viewBox="0 0 24 24" class="size-6" aria-hidden="true"><path d="M4 3v18M9 3v18M14 3.5l6 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/></svg>
					Bibliothèque
				</div>
				<div class="mt-2 rounded-lg bg-[#1f1f1f] p-5">
					<p class="font-bold text-white">Découvrez de nouveaux artistes</p>
					<p class="mt-2 text-sm text-white/80">Parcourez tout le catalogue Lowify.</p>
					<a href="/artists.php" class="mt-5 inline-block rounded-full bg-white px-4 py-1.5 text-sm font-bold text-black hover:scale-105 transition">Parcourir</a>
				</div>
			</div>
		</aside>
	HTML;
}

function renderRegister(string $register): string {
	return <<<HTML
		<li class="marker:text-white/80">$register</li>
	HTML;
}
