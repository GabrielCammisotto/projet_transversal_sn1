# Testing

Use a separate local database initialized from the dump. Point `src/config.php` at that database so the browser and the demo-data commands operate on the same records. The [installation guide](install.md) covers the import and server setup.

## Generate demo players

The optional `scripts/data.py` utility requires Python 3, PyMySQL and bcrypt. From an activated Python virtual environment, run:

```sh
python -m pip install PyMySQL bcrypt
python scripts/data.py seed --database pendu_test --user YOUR_DB_USER --users 5 --games 20
```

Replace the database and username with your test connection. The script prompts for the database password or reads `PENDU_DB_PASSWORD`. Seeding prints one sample login. Generating games requires a word at difficulty ID 1, 2 or 3. Use `--games 0` to create accounts only.

| Action | Effect |
| --- | --- |
| `seed` | Adds a batch. The defaults are 25 users and 200 completed games. |
| `clear` | Removes accounts matching the generator's email pattern, including matching accounts from older batches, along with their games and guesses. |
| `reset` | Clears matching demo accounts and generates a new batch in one transaction. |

Pass the same `--database` and `--user` options for each action. Generated game scores are synthetic. For a scoring change, play a round through the web interface.

## Check a change in the browser

For repeatable guesses, use an admin account to create a test difficulty with a single word, `BOOT`. Then sign in with a separate player account.

| Check | Steps and expected result |
| --- | --- |
| Difficulty visibility | Create the difficulty and check **Home** before and after adding the word. Its card appears only after the word exists. |
| Letter and word guesses | Start the test round. Submit `O` to reveal both middle tiles. Submit `A` twice, then guess `BATS` as a word. The mistake counter should read 3 and the missed list should contain both guesses. |
| Resume without cookies | Close the browser. Sign in to the same account in a fresh private window. The board should show the same tiles, misses and count. |
| Finish and rank | Guess `BOOT` to win. Check that the player's total increased by `10 × level + 4`, where level is the difficulty ID minus one. Refresh the result and confirm the total stays the same. |
| Score adjustment | As an admin, add 5 points to that player. Confirm the total increases by 5 and the player still lands on **Home** after signing in with a completed latest round. |
| Loss threshold | Start another test round and submit three different wrong words followed by a wrong letter. The seventh mistake should end the game and reveal `BOOT`. |
