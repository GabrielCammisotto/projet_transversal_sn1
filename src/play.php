<?php

require_once("config.php");

$MAX_ERRORS = 7; 

$words = [
	0 => array(),
	1 => array(),
	2 => array()
];

if (!isset($_SESSION["user_id"])) {
	header('Location: login.php');
	exit;
}

function populateWords($dbh) {
	$words = [
		0 => array(),
		1 => array(),
		2 => array()
	];

	$stmt = $dbh->prepare('SELECT * FROM words ORDER BY difficulty_id');
	$stmt->execute();
	$res = $stmt->fetchAll(PDO::FETCH_ASSOC);

	foreach ($res as $value) {
		$diff_id = $value["difficulty_id"] - 1;
		$word = strtoupper($value["word"]);
		$words[$diff_id] = array_merge($words[$diff_id], [$word]);
	}

	return $words;
}

if (!isset($_SESSION['word']) || isset($_GET['diff']) || isset($_GET['new'])) {

	$diff = isset($_GET['diff']) ? (int) $_GET['diff'] : 1;

	newGame($diff, $words, $dbh);
	$_SESSION["diff"] = $diff;
	header("Location: play.php");
	exit;
}

function registerGuess($dbh, $guess) {
	$stmt = $dbh->prepare('INSERT INTO guesses (game_id, guess) VALUES (?, ?)');
	$stmt->execute([$_SESSION["game_id"], $guess]);
}

function addAttempt($dbh, $n) {
	$_SESSION["attempt"] += $n;
	$stmt = $dbh->prepare('UPDATE games SET attempts = ? WHERE id = ?');
	$stmt->execute([$_SESSION["attempt"], $_SESSION["game_id"]]);
}

function newGame($diff, $words, $dbh)
{
	$words = populateWords($dbh);
	$word = $words[$diff][rand(0, count($words[$diff]) - 1)];
	$_SESSION['word']    = $word;
	$_SESSION['found']   = [$word[0]];
	$_SESSION['missed']  = [];
	$_SESSION["attempt"] = 0;

	// create game in db
	$stmt = $dbh->prepare('INSERT INTO games (user_id, word_id, difficulty_id, attempts, victory, points) VALUES (?, ?, ?, ?, ?, ?)');
	$stmt->execute([$_SESSION["user_id"], 0, $diff, 0, NULL, 0]);

	// get game_id to store guesses
	$stmt = $dbh->prepare('SELECT id FROM games WHERE user_id = ? ORDER BY created_at DESC LIMIT 1');
	$stmt->execute([$_SESSION["user_id"]]);

	$_SESSION["game_id"] = $stmt->fetch(PDO::FETCH_ASSOC)["id"];
    $word = $words[$diff][rand(0, count($words[$diff]) - 1)];
    $_SESSION['word']    = $word;
    $_SESSION['missed']  = [];
    $_SESSION["attempt"] = 0;
    if ($diff == 0 ) {
        $letters = str_split($word);
        $keys = array_rand($letters, 2);
        $_SESSION['found'] = [$letters[$keys[0]], $letters[$keys[1]]];
    }
    elseif ($diff == 1){
        $_SESSION['found'] = [$word[random_int(0, strlen($word) - 1)]];
    }
    elseif ($diff == 2){
        $_SESSION['found'] = [];
    }
}

$previouslyFound = $_SESSION['found'];
if (isset($_POST['letter'])) {
	$letter = strtoupper($_POST['letter']);


	if (preg_match('/^[A-Z]$/', $letter)
		&& !in_array($letter, $_SESSION['found'])
		&& !in_array($letter, $_SESSION['missed'])) {

		if (strpos($_SESSION['word'], $letter) !== false) {
			$_SESSION['found'][] = $letter;
		} else {
			$_SESSION['missed'][] = $letter;
			addAttempt($dbh, 1);
		}

		registerGuess($dbh, $letter);
	}
}

if (isset($_POST['guess'])) {
	$guess = strtoupper(trim($_POST['guess']));

	if ($guess !== "" && !in_array($guess, $_SESSION['missed'])) {
		if ($guess === $_SESSION['word']) {
			$_SESSION['found'] = str_split($_SESSION['word']);
		} else {
			$_SESSION['missed'][] = $guess;
			addAttempt($dbh, 2);
		}

		registerGuess($dbh, $guess);
	}
}


$word    = $_SESSION['word'];
$display = "";
$won     = true;


for ($i = 0; $i < strlen($word); $i++) {
	if (in_array($word[$i], $_SESSION['found'])) {
		$display .= $word[$i] . " ";
	} else {
		$display .= "_ ";
		$won = false;
	}
}

$lost       = (($_SESSION["attempt"] ?? 0) >= $MAX_ERRORS);
$finished   = $won || $lost;

// these 2 can probably be combined TODO

if ($lost) {
	$points = -1 * (int)$_SESSION["diff"] * 10 + ($MAX_ERRORS - $_SESSION["attempt"]);
	$stmt = $dbh->prepare('UPDATE games SET victory = FALSE, points = ? WHERE id = ?');
	$stmt->execute([$points, $_SESSION["game_id"]]);
}

if ($won) {
	$points = (int)$_SESSION["diff"] * 10 + ($MAX_ERRORS - $_SESSION["attempt"]);
	var_dump($points);
	$stmt = $dbh->prepare('UPDATE games SET victory = TRUE, points = ? WHERE id = ?');
	$stmt->execute([$points, $_SESSION["game_id"]]);
}

?>
<?php require __DIR__ . '/header.php'; ?>
<main class="play">
	<section class="game-card" aria-labelledby="game-title">
		<div class="game-heading">
			<h2 id="game-title">Hangman</h2>
			<span class="mistakes">Mistakes <strong><?= $_SESSION["attempt"] ?? "0" ?> / <?= $MAX_ERRORS ?></strong></span>
		</div>

		<div class="word-slots" role="group" aria-label="Word">
			<?php $revealDelay = 0; ?>
			<?php foreach (explode(' ', trim($display)) as $slot): ?>
				<?php if ($slot !== '_' && !in_array($slot, $previouslyFound, true)): ?>
					<span class="tile-reveal" style="--delay: <?= $revealDelay ?>ms"><?= $slot ?></span>
					<?php $revealDelay += 100; ?>
				<?php else: ?>
					<span><?= $slot ?></span>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>

		<p class="missed-letters">Wrong letters
			<strong><?= $_SESSION['missed'] ? implode(', ', $_SESSION['missed']) : 'None yet' ?></strong>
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
					<p>You lost! The word was <strong><?= $word ?></strong>.</p>
				<?php endif; ?>
				<a class="game-action" href="play.php?diff=<?= $_SESSION["diff"] ?>">Play again</a>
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
					<input id="word-guess" type="text" name="guess" autocomplete="off">
					<button type="submit" class="game-action">Guess</button>
				</div>
			</form>
		<?php endif; ?>
		<?php if ($finished): ?>
		<p>
			<a href="play.php?diff=<?= $_SESSION["diff"] ?>">Play again</a> |
			<a href="index.php">Change difficulty</a>
		</p>
	<?php endif; ?>
	</section>
</main>
<?php include("footer.php")?>
