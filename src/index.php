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

require __DIR__ . '/header.php';
?>
	<main>
		<section class="index_title">
			<p class="kicker">The hangman game, reinvented</p>
			<h1 style="color: #F3EFE4;" class="title_page"><span style="color: #F2C14E">The</span> hangled game</h1>
			<p class="subtitle"><?= $difficulties ? 'Choose your difficulty and save the hangman.' : 'No difficulties have words to play yet.' ?></p>
		</section>
		<div class="cards">
			<?php foreach ($difficulties as $difficulty): ?>
				<?php $id = (int) $difficulty['id']; ?>
				<form action="./play.php" method="get" class="<?= $cardClasses[$id] ?? 'custom' ?>">
					<h2><?= htmlspecialchars($difficulty['name']) ?></h2>
					<p><?= $descriptions[$id] ?? 'Start with no letters revealed.' ?></p>
					<input type="hidden" name="diff" value="<?= $id - 1 ?>">
					<button type="submit" class="btn">Play</button>
				</form>
			<?php endforeach; ?>
		</div>
	</main>
<?php require __DIR__ . '/footer.php'; ?>
