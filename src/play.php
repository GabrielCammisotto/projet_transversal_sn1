<?php

require_once("config.php");

$MAX_ERRORS = 7; 

if (!isset($_SESSION["user_id"])) {
	header('Location: login.php');
	exit;
}

if (!isset($_SESSION['game_id']) || isset($_GET['diff']) || isset($_GET['new'])) {
	$diff = filter_var($_GET['diff'] ?? 1, FILTER_VALIDATE_INT, [
		'options' => ['min_range' => 0, 'max_range' => 2147483646],
	]);
	if ($diff !== false && newGame($diff, $dbh)) {
		header('Location: play.php');
		exit;
	}

	require __DIR__ . '/header.php';
	?>
	<main class="play">
		<section class="game-card">
			<h2>No words available for this difficulty</h2>
			<a class="game-action" href="index.php">Choose another difficulty</a>
		</section>
	</main>
	<?php
	require __DIR__ . '/footer.php';
	exit;
}

function newGame($diff, $dbh)
{
	// The play links use zero-based levels, while words use database difficulty IDs.
	$stmt = $dbh->prepare("SELECT w.id, w.word
		FROM words AS w JOIN difficulties AS d ON d.id = w.difficulty_id
		WHERE w.difficulty_id = ? AND TRIM(w.word) <> ''
		ORDER BY RAND() LIMIT 1");
	$stmt->execute([$diff + 1]);
	$row = $stmt->fetch(PDO::FETCH_ASSOC);
	if (!$row) {
		return false;
	}

	$word = strtoupper(trim($row['word']));
	$letters = str_split($word);
	shuffle($letters);
	$state = ['word' => $word, 'found' => array_slice($letters, 0, max(0, 2 - $diff)), 'missed' => []];

	$stmt = $dbh->prepare('INSERT INTO games (user_id, word_id, difficulty_id, attempts, victory, points, is_real, round_state)
		VALUES (?, ?, ?, 0, NULL, 0, TRUE, ?)');
	$stmt->execute([$_SESSION['user_id'], $row['id'], $diff, json_encode($state, JSON_THROW_ON_ERROR)]);
	$_SESSION['game_id'] = $dbh->lastInsertId();
	return true;
}

// Old games had no board snapshot. Prefer the original board if its session still exists.
function legacyBoard($dbh, $game) {
	if (isset($_SESSION['word'], $_SESSION['found'], $_SESSION['missed'])) {
		return ['word' => $_SESSION['word'], 'found' => $_SESSION['found'], 'missed' => $_SESSION['missed']];
	}
	$stmt = $dbh->prepare('SELECT word FROM words WHERE id = ?');
	$stmt->execute([$game['word_id']]);
	$word = strtoupper(trim((string) $stmt->fetchColumn()));
	if ($word === '') {
		return null;
	}
	$state = ['word' => $word, 'found' => [], 'missed' => []];
	$stmt = $dbh->prepare('SELECT guess FROM guesses WHERE game_id = ? ORDER BY id');
	$stmt->execute([$game['id']]);
	foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $guess) {
		if ($guess === $word) {
			$state['found'] = str_split($word);
		} elseif (strlen($guess) === 1 && str_contains($word, $guess)) {
			$state['found'][] = $guess;
		} else {
			$state['missed'][] = $guess;
		}
	}
	return $state;
}

// Serialize turns from multiple sessions so each accepted guess updates one board.
$dbh->beginTransaction();
$stmt = $dbh->prepare('SELECT id, word_id, difficulty_id, attempts, victory, round_state FROM games
	WHERE id = ? AND user_id = ? AND is_real = TRUE FOR UPDATE');
$stmt->execute([$_SESSION['game_id'], $_SESSION['user_id']]);
$game = $stmt->fetch(PDO::FETCH_ASSOC);
$state = null;
if ($game) {
	$state = $game['round_state'] === null ? legacyBoard($dbh, $game)
		: json_decode($game['round_state'], true, 512, JSON_THROW_ON_ERROR);
}
if (!$state) {
	$dbh->rollBack();
	unset($_SESSION['game_id']);
	header('Location: index.php');
	exit;
}

$word = $state['word'];
$attempt = (int) $game['attempts'];
$diff = (int) $game['difficulty_id'];
$previouslyFound = $state['found'];
$accepted = false;
if ($game['victory'] === null) {
	$isLetter = isset($_POST['letter']);
	$guess = strtoupper(trim($_POST['letter'] ?? $_POST['guess'] ?? ''));
	if ($guess !== '' && !in_array($guess, $state['missed'], true)) {
		if ($isLetter && preg_match('/^[A-Z]$/D', $guess) && !in_array($guess, $state['found'], true)) {
			if (str_contains($word, $guess)) {
				$state['found'][] = $guess;
			} else {
				$state['missed'][] = $guess;
				$attempt++;
			}
			$accepted = true;
		} elseif (!$isLetter) {
			if ($guess === $word) {
				$state['found'] = str_split($word);
			} else {
				$state['missed'][] = $guess;
				$attempt += 2;
			}
			$accepted = true;
		}
	}
}
if ($accepted) {
	$stmt = $dbh->prepare('INSERT INTO guesses (game_id, guess) VALUES (?, ?)');
	$stmt->execute([$game['id'], $guess]);
}
$display = '';
$won = true;
foreach (str_split($word) as $letter) {
	if (in_array($letter, $state['found'], true)) {
		$display .= $letter . ' ';
	} else {
		$display .= '_ ';
		$won = false;
	}
}
$lost = $attempt >= $MAX_ERRORS;
$finished = $won || $lost;
if ($game['victory'] === null && ($accepted || $finished || $game['round_state'] === null)) {
	$points = $finished ? ($won ? 1 : -1) * $diff * 10 + ($MAX_ERRORS - $attempt) : 0;
	$stmt = $dbh->prepare('UPDATE games SET round_state = ?, attempts = ?, victory = ?, points = ? WHERE id = ?');
	$stmt->execute([json_encode($state, JSON_THROW_ON_ERROR), $attempt, $finished ? (int) $won : null, $points, $game['id']]);
}
$dbh->commit();
unset($_SESSION['word'], $_SESSION['found'], $_SESSION['missed'], $_SESSION['diff'], $_SESSION['attempt']);
?>
<?php require __DIR__ . '/header.php'; ?>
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
