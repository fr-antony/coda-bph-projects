<?php

function handleError(string $message): string {
	header("Location: /error.php?message=" . urlencode($message));
	exit;
}

function validateIntInput(mixed $input): null|int {
	$sanitized = htmlspecialchars($input ?? "");

	$validateInt = filter_var($sanitized, FILTER_VALIDATE_INT);

	return $validateInt !== false ?
		(int) $validateInt :
		null;
}

function monthly_listeners(int $number): string {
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
