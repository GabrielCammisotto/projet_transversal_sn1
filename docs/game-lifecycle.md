# Game lifecycle

## Start a round

`src/index.php` lists difficulties with at least one nonblank word. **Play** sends the difficulty ID minus one as `diff` to `src/play.php`. That page requires a signed-in player. Its `newGame()` function draws a random word from the chosen difficulty, shuffles its letters to pick the starting hints, and inserts the initial board into `games`. PHP keeps the new game ID in the session and redirects to `play.php` without the query string so refreshing the board does not start another round.

## Process a guess

Both forms post to `src/play.php`. The field name distinguishes a letter (`letter`) from a whole-word guess (`guess`). The handler trims the input, converts it to uppercase and locks the player's game row with `SELECT … FOR UPDATE` inside a transaction. The lock makes a second request wait until the first move has been saved.

For an accepted guess, the handler inserts a history row in `guesses`, updates the board and mistake count, and checks whether every letter is visible or the mistake count has reached seven. The transaction commits the history and board together. Completed rounds keep their recorded result on refresh.

## Calculate the score

Let `level = difficulties.id - 1` and `mistakes = games.attempts`. A finished round earns:

| Outcome | Points |
| --- | --- |
| Win | `10 × level + (7 − mistakes)` |
| Loss | `−10 × level + (7 − mistakes)` |

For example, losing a Hard round with eight mistakes scores −21. In `src/ranking.php`, the application groups game entries by player email, adds their points, and sorts by total descending, then by email ascending for ties. Players appear once they have a game or an admin adjustment.

## Restore a round after login

`src/login.php` retrieves the signed-in player's newest real game by descending ID. If that game is unfinished and has recoverable board data, login puts its ID in the new session and redirects to `play.php`. Otherwise the player lands on the homepage. Starting a newer round changes which game login considers.

For current rounds, the JSON snapshot preserves the answer and starting hints even after cookies are cleared or the word is removed from the catalogue. For older rounds without a snapshot, `legacyBoard()` uses the existing session board if available. Otherwise it looks up the word and replays recorded guesses. Starting hints that existed only in a lost session cannot be reconstructed this way.
