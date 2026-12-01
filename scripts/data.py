#!/usr/bin/env python3
"""Seed or clear Jeu Pendu demo data. Requires PyMySQL and bcrypt."""

import argparse
import os
import random
import secrets
from getpass import getpass

import bcrypt
import pymysql


FIRST_NAMES = ("alice", "ines", "jules", "lea", "louis", "nora", "sam", "theo")
LAST_NAMES = ("bernard", "dubois", "faure", "leroy", "martin", "moreau", "roux")
MAX_ERRORS = 7


def clear_data(cursor):
    # Older batches have no seed flag. Match the exact email format used by add_user.
    email_pattern = (
        rf"(?-i)^({'|'.join(FIRST_NAMES)})[.]({'|'.join(LAST_NAMES)})"
        r"[.][0-9a-f]{10}@example[.]test\z"
    )
    cursor.execute(
        "CREATE TEMPORARY TABLE seed_users (PRIMARY KEY (id)) AS "
        "SELECT id FROM users WHERE email REGEXP %s FOR UPDATE",
        (email_pattern,),
    )
    cursor.execute(
        "DELETE q FROM guesses AS q JOIN games AS g ON g.id = q.game_id "
        "JOIN seed_users AS s ON s.id = g.user_id"
    )
    guesses = cursor.rowcount
    cursor.execute("DELETE g FROM games AS g JOIN seed_users AS s ON s.id = g.user_id")
    games = cursor.rowcount
    cursor.execute("DELETE u FROM users AS u JOIN seed_users AS s ON s.id = u.id")
    return f"Removed {cursor.rowcount} demo users, {games} games and {guesses} guesses."


def add_user(cursor):
    name = f"{random.choice(FIRST_NAMES)}.{random.choice(LAST_NAMES)}"
    email = f"{name}.{secrets.token_hex(5)}@example.test"
    password = "A7!" + secrets.token_urlsafe(16)
    password_hash = bcrypt.hashpw(password.encode(), bcrypt.gensalt()).decode()

    cursor.execute(
        "INSERT INTO users (email, password_hash) VALUES (%s, %s)",
        (email, password_hash),
    )
    return cursor.lastrowid, email, password


def add_game(cursor, user_ids, words):
    word_id, word_difficulty = random.choice(words)
    # play.php stores easy/medium/hard as 0/1/2 in games and 1/2/3 in words.
    difficulty = word_difficulty - 1
    victory = random.choice((True, False))
    attempts = random.randrange(MAX_ERRORS) if victory else MAX_ERRORS
    points = difficulty * 10 + MAX_ERRORS - attempts

    cursor.execute(
        "INSERT INTO games (user_id, word_id, difficulty_id, attempts, victory, points) "
        "VALUES (%s, %s, %s, %s, %s, %s)",
        (random.choice(user_ids), word_id, difficulty, attempts, victory, points),
    )


def seed_data(cursor, user_count, game_count):
    words = ()
    if game_count:
        cursor.execute("SELECT id, difficulty_id FROM words WHERE difficulty_id BETWEEN 1 AND 3")
        words = cursor.fetchall()
        if not words:
            raise ValueError("Add at least one word before seeding games.")

    first_id, email, password = add_user(cursor)
    user_ids = [first_id]
    for _ in range(user_count - 1):
        user_id, _, _ = add_user(cursor)
        user_ids.append(user_id)

    for _ in range(game_count):
        add_game(cursor, user_ids, words)

    return (
        f"Added {user_count} users and {game_count} games.\n"
        f"Sample login: {email}  Password: {password}"
    )


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument(
        "action", nargs="?", choices=("seed", "clear", "reset"), default="seed",
        help="seed adds a batch (default), clear removes demo data, reset does both in one transaction",
    )
    parser.add_argument("--users", type=int, default=25, help="new users (default: 25)")
    parser.add_argument("--games", type=int, default=200, help="total games to add (default: 200)")
    parser.add_argument("--database", default="pendu")
    parser.add_argument("--user", default="root", help="database username")
    parser.add_argument("--host", default="localhost")
    parser.add_argument("--port", type=int, default=3306)
    parser.add_argument("--socket", help="MariaDB Unix socket path")
    args = parser.parse_args()
    if args.users < 1 or args.games < 0:
        parser.error("--users must be positive and --games must be zero or greater")

    db_password = os.getenv("PENDU_DB_PASSWORD")
    if db_password is None:
        db_password = getpass(f"Database password for {args.user}: ")

    try:
        with pymysql.connect(
            host=args.host,
            port=args.port,
            unix_socket=args.socket,
            user=args.user,
            password=db_password,
            database=args.database,
            autocommit=False,
        ) as connection:
            messages = []
            with connection.cursor() as cursor:
                if args.action in ("clear", "reset"):
                    messages.append(clear_data(cursor))
                if args.action in ("seed", "reset"):
                    messages.append(seed_data(cursor, args.users, args.games))
            connection.commit()
    except (pymysql.MySQLError, ValueError) as error:
        parser.exit(1, f"Could not {args.action} the database: {error}\n")

    print("\n".join(messages))


if __name__ == "__main__":
    main()
