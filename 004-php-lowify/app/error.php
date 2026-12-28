<?php

require_once "inc/page.inc.php";
require_once "inc/utils.inc.php";

$message = null;

if (true === isset($_GET["message"]) && 0 !== strlen($_GET["message"])) {
	$message = htmlspecialchars($_GET["message"]);
} else {
    $message = "Erreur inconnue";
}

$html =<<<HTML
<div class="min-h-screen bg-[#121212] text-white font-sans antialiased grid place-items-center px-6">
	<div class="flex flex-col items-center text-center max-w-xl">
		<div class="grid place-items-center size-16 rounded-full bg-[#1ed760] text-black mb-10">
			<svg viewBox="0 0 24 24" class="size-8" aria-hidden="true">
				<path d="M9 18.5a2.5 2.5 0 1 1-2.5-2.5c.35 0 .69.07 1 .2V6.3a1 1 0 0 1 .76-.97l9-2.25A1 1 0 0 1 18.5 4v12a2.5 2.5 0 1 1-1.5-2.3V7.03l-8 2V18.5z" fill="currentColor"/>
			</svg>
		</div>
		<h1 class="text-4xl md:text-5xl font-bold tracking-tight">Un problème est survenu</h1>
		<h3 class="mt-4 text-[#b3b3b3] text-base leading-relaxed break-words">$message</h3>
		<a href="/"
		   class="mt-12 inline-flex items-center rounded-full bg-white border border-neutral-400 px-8 py-3 text-base font-bold text-black hover:scale-105 transition">
			Revenir à la navigation
		</a>
		<a href="javascript:history.back()" class="mt-8 text-base font-bold text-white underline hover:text-[#1ed760] transition-colors">
			Page précédente
		</a>
	</div>
</div>
HTML;

echo new HTMLPage("Lowify - Erreur")
    ->setupNavigationTransition()
    ->setupTailwind()
    ->addContent($html)
    ->render();
