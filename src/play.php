<?php
session_start();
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
    $_SESSION['found']   = [$word[0]];      
    $_SESSION['missed']  = [];
    $_SESSION["attempt"] = 0;
           
}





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
            <?php foreach (explode(' ', trim($display)) as $slot): ?>
                <span><?= $slot ?></span>
            <?php endforeach; ?>
        </div>

        <p class="missed-letters">Wrong letters
            <strong><?= $_SESSION['missed'] ? implode(', ', $_SESSION['missed']) : 'None yet' ?></strong>
        </p>

        <?php if ($finished): ?>
            <div class="game-result">
                <?php if ($won): ?>
                    <p>Congratulations, you won!</p>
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
            </form>
            <form method="post" class="guess-form">
                <input type="text" name="guess" size="64" placeholder="Guess the word">
                <button type="submit" class = "game-action">Guess</button>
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
</body>
</html>
