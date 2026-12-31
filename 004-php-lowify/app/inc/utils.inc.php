<?php

function handleError(string $message): never {
	header("Location: /error.php?message=" . urlencode($message));
	exit;
}

function validateIntInput(mixed $input): null|int {
	if (true !== is_string($input)) {
		return null;
	}

	$sanitized = htmlspecialchars($input ?? "");

	$validateInt = filter_var($sanitized, FILTER_VALIDATE_INT);

	return $validateInt !== false ?
		(int) $validateInt :
		null;
}

function monthly_listeners(int $number): string|int {
	if ($number >= 1000 && $number <= 999999) {
		$number = round($number / 1000, 1);

		$number_string = ($number == 1000) ? $number / 1000 . "M" : $number . "k";

		return $number_string;
	} else if ($number >= 1000000) {
		$number = round($number / 1000000, 1);

		$number_string = ($number == 1000) ? $number / 1000 . "Mds" : $number . "M";

		return $number_string;
	}
	else {
		return $number;
	}
}

/**
 * Vérifie si le mot de passe est valide
 * @param string $password Mot de passe de l'utilisateur
 * @return array Retourne ce qu'il ne va pas
 */
function validatePassword(string $password): array {
	$result = [];

	if (12 > iconv_strlen($password, "UTF-8")) {
		$result[] = "Doit être supérieur ou égal à 12 caractères";
	}
	if (0 === preg_match('/[A-Z]/', $password)) {
		$result[] = "Doit contenir au moins une majuscule";
	}
	if (0 === preg_match('/[a-z]/', $password)) {
		$result[] = "Doit contenir au moins une minuscule";
	}
	if (0 === preg_match('/[0-9]/', $password)) {
		$result[] = "Doit contenir au moins un chiffre";
	}
	if (0 === preg_match('/[^a-zA-Z0-9]/', $password)) {
		$result[] = "Doit contenir au moins un caractère spécial";
	}

	return $result;
}
