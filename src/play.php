<?php

require_once("config.php");

$MAX_ERRORS = 7; 
$words = [
    0 => ["LINUX", "NIXOS"],
    1 => ["DISTRO", "DEBIAN"],
    2 => ["CODEBERG"]
];
if (!isset($_SESSION['word']) || isset($_GET['diff']) || isset($_GET['new'])) {

    $diff = isset($_GET['diff']) ? (int) $_GET['diff'] : 1;

    newGame($diff, $words);
    $_SESSION["diff"] = $diff;  
    header("Location: play.php");           
    exit;
}

function newGame($diff, $words)
{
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
            $_SESSION["attempt"] += 1;
        }
    }
}

if (isset($_POST['guess'])) {
    $guess = strtoupper(trim($_POST['guess']));

    if ($guess !== "" && !in_array($guess, $_SESSION['missed'])) {
        if ($guess === $_SESSION['word']) {
            $_SESSION['found'] = str_split($_SESSION['word']);
        } else {
            $_SESSION['missed'][] = $guess;
            $_SESSION["attempt"] += 2;
        }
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
