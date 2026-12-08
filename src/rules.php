<?php include("./partials/header.php")?>
<main class="how_to_play">
    <section class="intro">
        <h1>How to play</h1>
        <p>Find the hidden word before the hangman is complete. Each mistake costs you a life.</p>
    </section>

    <section class="rules_section">
        <h2>1. Choose your level</h2>
        <p>Each level uses its own list of words. To help you, some letters are revealed are revealed at the start of the game. </p>

        <ul class="list">
            <li><strong style="color: #00FF00">Easy</strong>: Simple words and 2 letters revealed from the star.</li>
            <li><strong style="color: #ffa600">Medium</strong>: Trickier words and only 1 letter revealed.</li>
            <li><strong style='color: #ff0000'>Hard</strong>: The hardest words and no letters revealed.</li>
        </ul>
        <p>Whatever dd the level, you start with <strong>7 lives</strong>.</p>
        <p>When a revealed letter appears several times in the word, all of them are shown.</p>
        <p class='exemple'>example: the word is <strong>CROCODILE</strong> and the letter O is revealed: <code>_ _ O _ O _ _ _ _</code></p>
    </section>

    <section class="rules_section">
        <h2>2. Play a turn</h2>
        <p>On each turn, you can either guess <strong>one letter</strong> or guess <strong>the whole word</strong>.</p>
        <ul class="list">
            <li><strong>Right letter:</strong> every occurrence of the letter is revealed in the word.</li>
            <li><strong>Wrong letter:</strong> you lose 1 life.</li>
            <li><strong>Letter already tried:</strong> nothing happens, you don't lose a life.</li>
            <li><strong>Right word:</strong> you win straight away and get a bonus.</li>
            <li><strong>Wrong word:</strong> you lose 2 lives.</li>
        </ul>
    </section>

    <section class="rules_section">
        <h2>3. End of the game</h2>
        <ul class="rules_list">
            <li><strong>You win</strong> when every letter of the word is found.</li>
            <li><strong>You lose</strong> when you have no lives left.</li>
        </ul>
    </section>

    <section class="rules_section">
        <h2>4. Scoring</h2>
        <p>The harder the level, the more points you can win, and the more you can lose.</p>

        <ul class="rules_list">
            <li><strong>Easy:</strong> you win no points but you lose nothing. You can only gain points with the bonuses</li>
            <li><strong>Medium:</strong> you win 10 points, or lose 10 points.</li>
            <li><strong>Hard:</strong> you win 20 points, or lose 20 points.</li>
        </ul>

        <h3>Bonus</h3>
        <ul class="rules_list">
            <li><strong>+1 points</strong> for each life you have left when you win.</li>
            <li><strong>+10 points</strong> if you win by guessing the whole word. ##TODO pas implémenter##</li>
        </ul>

        <p class="example">
            Example: you win a Medium game with 4 lives left by guessing the whole word.<br>
            10 + 4 + 10 = <strong>you win 24 points</strong>
        </p>
        <p class="example">
            Example: you lose an hard game <br>
            <strong>you lose 20 points</strong>
        </p>
    </section>

    <section class='rules_section'>
        <h2>5. leaderborder</h2>
        <p>Your points from every game are added up. The players with the highest total appear at the top of the leaderboard.</p>
    </section>

    <section class ="rules_btn">
        <a href="./index.php" class="btn">Start a game</a>        
    </section>
</main>
<?php include("./partials/footer.php")?>
