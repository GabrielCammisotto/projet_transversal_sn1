<?php require __DIR__ . '/../header.php'; ?>
<main class="play">
	<section class="game-card" aria-labelledby="game-title">
		<div class="game-heading">
			<h2 id="game-title">Hangman</h2>
			<span class="mistakes">Mistakes <strong><?= $attempt ?> / <?= $MAX_ERRORS ?></strong></span>
		</div>

		<div class="word-slots" role="group" aria-label="Word">
			<?php $revealDelay = 0; ?>
			<?php foreach (explode(' ', trim($display)) as $slot): ?>
				<?php if ($slot !== '_' && !in_array($slot, $previouslyFound, true)): ?>
					<span class="tile-reveal" style="--delay: <?= $revealDelay ?>ms"><?= htmlspecialchars($slot) ?></span>
					<?php $revealDelay += 100; ?>
				<?php else: ?>
					<span><?= htmlspecialchars($slot) ?></span>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>

		<p class="missed-letters">Wrong letters
			<strong><?= $state['missed'] ? htmlspecialchars(implode(', ', $state['missed'])) : 'None yet' ?></strong>
		</p>

		<?php if ($finished): ?>
			<div class="game-result">
				<?php if ($won): ?>
					<p>Congratulations, you won!</p>
					<?php if (array_diff(str_split($word), $previouslyFound)): ?>
						<div class="confetti" aria-hidden="true">
							<?php for ($piece = 0; $piece < 256; $piece++): ?>
								<span style="left: <?= mt_rand(0, 100) ?>%; --drift: <?= mt_rand(-80, 80) ?>px; --spin: <?= mt_rand(-540, 540) ?>deg; --delay: <?= mt_rand(0, 450) ?>ms"></span>
							<?php endfor; ?>
						</div>
					<?php endif; ?>
				<?php else: ?>
					<p>You lost! The word was <strong><?= htmlspecialchars($word) ?></strong>.</p>
				<?php endif; ?>
				<a class="game-action" href="play.php?diff=<?= $diff ?>">Play again</a>
			</div>
		<?php else: ?>
			<form method="post" class="guess-form">
				<label for="letter">Guess a letter</label>
				<div class="guess-controls">
					<input id="letter" type="text" name="letter" maxlength="1"
						   autocomplete="off" autocapitalize="characters" autofocus>
					<button type="submit" class="game-action">Submit</button>
				</div>
			</form>

			<form method="post" class="guess-form">
				<label for="word-guess">Guess the word</label>
				<div class="guess-controls">
					<input id="word-guess" type="text" name="guess" autocomplete="off" maxlength="<?= strlen($word) ?>">
					<button type="submit" class="game-action">Guess</button>
				</div>
			</form>
		<?php endif; ?>
		<?php if ($finished): ?>
		<p>
			<a href="play.php?diff=<?= $diff ?>">Play again</a> |
			<a href="index.php">Change difficulty</a>
		</p>
	<?php endif; ?>
	</section>
</main>
<img class="img_prog" src="images/pendu_<?= $attempt ?>.svg">
<?php include("footer.php")?>
