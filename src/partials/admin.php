<?php require __DIR__ . '/../header.php'; ?>
<main class="admin-page">
    <h1>Game administration</h1>
    <div class="admin-lists">
        <section class="admin-panel admin-players" aria-labelledby="players-title">
            <h2 id="players-title">Players <span><?= count($players) ?></span></h2>
            <?php if (!$players): ?><p class="admin-empty">No players yet.</p><?php endif; ?>
            <ul class="admin-list">
                <?php foreach ($players as $player): ?>
                    <li>
                        <span class="player-email"><?= htmlspecialchars($player['email']) ?></span>
                        <span class="player-score"><?= (int) $player['points'] ?> pts</span>
                        <button type="button" class="admin-edit" data-dialog="points-dialog"
                                data-points="<?= (int) $player['points'] ?>" aria-haspopup="dialog"
                                aria-label="Edit points for <?= htmlspecialchars($player['email']) ?>">Edit</button>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="admin-panel" aria-labelledby="difficulties-title">
            <h2 id="difficulties-title">Difficulties <span><?= count($difficulties) ?></span></h2>
            <?php if (!$difficulties): ?><p class="admin-empty">No difficulties yet.</p><?php endif; ?>
            <ul class="admin-list" aria-labelledby="difficulties-title">
                <?php foreach ($difficulties as $id => $name): ?>
                    <li>
                        <span><?= htmlspecialchars($name) ?></span>
                        <form method="post" class="admin-delete-form">
                            <input type="hidden" name="action" value="delete_difficulty">
                            <button class="admin-delete" type="submit" name="difficulty_id" value="<?= (int) $id ?>"
                                    aria-label="Delete difficulty <?= htmlspecialchars($name) ?>">Delete</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="admin-add" data-dialog="difficulty-dialog" aria-haspopup="dialog">
                <span aria-hidden="true">+</span> Add difficulty
            </button>
        </section>

        <section class="admin-panel" aria-labelledby="words-title">
            <h2 id="words-title">Words <span><?= count($words) ?></span></h2>
            <?php if (!$words): ?><p class="admin-empty">No words yet.</p><?php endif; ?>
            <ul class="admin-list" aria-labelledby="words-title">
                <?php foreach ($words as $word): ?>
                    <li>
                        <span><?= htmlspecialchars($word['word']) ?></span>
                        <span class="word-difficulty"><?= htmlspecialchars($difficulties[$word['difficulty_id']] ?? 'Unknown difficulty') ?></span>
                        <form method="post" class="admin-delete-form">
                            <input type="hidden" name="action" value="delete_word">
                            <button class="admin-delete" type="submit" name="word_id" value="<?= (int) $word['id'] ?>"
                                    aria-label="Delete word <?= htmlspecialchars($word['word']) ?>">Delete</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="admin-add" data-dialog="word-dialog" aria-haspopup="dialog">
                <span aria-hidden="true">+</span> Add word
            </button>
        </section>
    </div>

    <dialog id="points-dialog" class="auth-card admin-dialog" aria-labelledby="points-heading">
        <h2 id="points-heading">Edit player points</h2>
        <p id="points-player"></p>
        <form class="auth-form" method="post">
            <input type="hidden" name="action" value="set_points">
            <input type="hidden" name="email" id="player-email">
            <label for="player-points">New points total</label>
            <input id="player-points" name="points" type="number" step="1" aria-describedby="points-player" required autofocus>
            <div class="admin-actions">
                <button type="button" class="admin-cancel">Cancel</button>
                <button class="game-action" type="submit">Save points</button>
            </div>
        </form>
    </dialog>

    <dialog id="difficulty-dialog" class="auth-card admin-dialog" aria-labelledby="difficulty-heading">
        <h2 id="difficulty-heading">New difficulty</h2>
        <form class="auth-form" method="post">
            <input type="hidden" name="action" value="create_difficulty">
            <label for="difficulty-name">Difficulty name</label>
            <input id="difficulty-name" name="difficulty_name" type="text" required autofocus>
            <div class="admin-actions">
                <button type="button" class="admin-cancel">Cancel</button>
                <button class="game-action" type="submit">Create difficulty</button>
            </div>
        </form>
    </dialog>

    <dialog id="word-dialog" class="auth-card admin-dialog" aria-labelledby="word-heading">
        <h2 id="word-heading">New word</h2>
        <form class="auth-form" method="post">
            <input type="hidden" name="action" value="add_word">
            <label for="new-word">Word (A–Z)</label>
            <input id="new-word" name="word" type="text" pattern="[A-Za-z]+" spellcheck="false" required autofocus>
            <label for="word-difficulty">Difficulty</label>
            <select id="word-difficulty" name="difficulty_id" required>
                <option value=""><?= $difficulties ? 'Choose a difficulty' : 'Create a difficulty first' ?></option>
                <?php foreach ($difficulties as $id => $name): ?>
                    <option value="<?= (int) $id ?>"><?= htmlspecialchars($name) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="admin-actions">
                <button type="button" class="admin-cancel">Cancel</button>
                <button class="game-action" type="submit" <?= $difficulties ? '' : 'disabled' ?>>Add word</button>
            </div>
        </form>
    </dialog>
</main>
<script src="./js/admin.js"></script>
<?php require __DIR__ . '/../footer.php'; ?>
