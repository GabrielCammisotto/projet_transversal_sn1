# Database

MariaDB stores the word lists, accounts, round history and leaderboard entries. The reference schema and sample data are in `db/database.sql`. The diagram shows the relationships that PHP uses for playable rounds. The dump defines no foreign keys, so deleting a parent row leaves its related rows in place.

```mermaid
erDiagram
    users ||--o{ games : plays
    difficulties ||--o{ words : groups
    words ||--o{ games : supplies
    games ||--o{ guesses : records
```

| Table | What a row represents |
| --- | --- |
| `users` | One account. The email is unique. PHP verifies the submitted password against `password_hash`. The role `admin` grants access to the admin panel. |
| `difficulties` | A named level. Its ID determines the starting hints and base score. |
| `words` | A candidate answer linked to a level by `words.difficulty_id = difficulties.id`. |
| `games` | One round or one admin score adjustment. The leaderboard sums the `points` column. |
| `guesses` | One accepted letter or whole-word guess, in insertion order, for a given `game_id`. The `guess` column holds up to ten characters. |

## Read a game row

For a playable round, `games.difficulty_id` stores the **zero-based level**. A Medium word has `words.difficulty_id = 2` and produces a game with `games.difficulty_id = 1`. To look up the difficulty name for a round, join on `difficulties.id = games.difficulty_id + 1`.

`attempts` counts mistakes. A wrong whole-word guess adds two. `victory` is SQL `NULL` during play, `1` for a win and `0` for a loss. A new round saves its board in `round_state`. For example:

```json
{"word": "BOOT", "found": ["O"], "missed": ["A"]}
```

This board displays `_ O O _`. The count of mistakes lives in `attempts` because different guesses carry different penalties.

An admin adjustment has `is_real = 0`, a signed points value and placeholder IDs of zero for the word and difficulty. It contributes to the leaderboard. Login filters for `is_real = 1` before looking for a round to resume.
