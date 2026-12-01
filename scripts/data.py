#!/usr/bin/env python3
"""Add random demo users and completed games to Jeu Pendu. Requires PyMySQL and bcrypt."""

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


def main():
    parser = argparse.ArgumentParser(description=__doc__)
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
            with connection.cursor() as cursor:
                words = ()
                if args.games:
                    cursor.execute(
                        "SELECT id, difficulty_id FROM words "
                        "WHERE difficulty_id BETWEEN 1 AND 3"
                    )
                    words = cursor.fetchall()
                    if not words:
                        parser.exit(1, "Add at least one word before seeding games.\n")

                first_id, email, password = add_user(cursor)
                user_ids = [first_id]
                for _ in range(args.users - 1):
                    user_id, _, _ = add_user(cursor)
                    user_ids.append(user_id)

                for _ in range(args.games):
                    add_game(cursor, user_ids, words)

            connection.commit()
    except pymysql.MySQLError as error:
        parser.exit(1, f"Could not seed the database: {error}\n")

    print(f"Added {args.users} users and {args.games} games.")
    print(f"Sample login: {email}  Password: {password}")


if __name__ == "__main__":
    main()
