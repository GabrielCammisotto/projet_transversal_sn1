<?php
require_once __DIR__ . '/config.php';

$difficulties = $dbh->query("
	SELECT d.id, d.name
	FROM difficulties AS d
	WHERE EXISTS (
		SELECT 1 FROM words AS w
		WHERE w.difficulty_id = d.id AND TRIM(w.word) <> ''
	)
	ORDER BY d.id
")->fetchAll(PDO::FETCH_ASSOC);

$cardClasses = [1 => 'easy', 2 => 'medium', 3 => 'hard'];
$descriptions = [
	1 => 'Perfect to warm up: simple words and 2 letters revealed from the start.',
	2 => 'A real challenge: trickier words and only 1 letter revealed from the start.',
	3 => 'For experts only: the hardest words and no letters revealed. Good luck!',
];

require __DIR__ . '/partials/index.php';
?>
