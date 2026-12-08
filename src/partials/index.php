<?php require __DIR__ . '/../header.php'; ?>
	<main>
		<section class="index_title">
			<p class="kicker">The hangman game, reinvented</p>
			<h1 style="color: #F3EFE4;" class="title_page"><span style="color: #F2C14E">The</span> hangled game</h1>
			<p class="subtitle"><?= $difficulties ? 'Choose your difficulty and save the hangman.' : 'No difficulties have words to play yet.' ?></p>
		</section>
		<div class="cards">
			<?php foreach ($difficulties as $difficulty): ?>
				<?php $id = (int) $difficulty['id']; ?>
				<form action="../play.php" method="get" class="<?= $cardClasses[$id] ?? 'custom' ?>">
					<h2><?= htmlspecialchars($difficulty['name']) ?></h2>
					<p><?= $descriptions[$id] ?? 'Start with no letters revealed.' ?></p>
					<input type="hidden" name="diff" value="<?= $id - 1 ?>">
					<button type="submit" class="btn">Play</button>
				</form>
			<?php endforeach; ?>
		</div>
	</main>
<?php require __DIR__ . '/../footer.php'; ?>
