<?php

require_once("config.php");
include_once("utils.php");

function add_difficulty($dbh, $name) {
	$stmt = $dbh->prepare("INSERT INTO difficulties (name) VALUES (?)");
	$stmt->execute([$name]);
}

function add_word($dbh, $word, $difficulty_id) {
	$stmt = $dbh->prepare("INSERT INTO words (word, difficulty_id) VALUES (?, ?)");
	$stmt->execute([$word, $difficulty_id]);
}

function get_id_from_email($dbh, $email) {
	$stmt = $dbh->prepare("SELECT id FROM users WHERE email = ?");
	$stmt->execute([$email]);
	return $stmt->fetch(PDO::FETCH_ASSOC)["id"];
}

function add_points($dbh, $email, $points) {
	$user_id = get_id_from_email($dbh, $email);
	var_dump($user_id);
	$stmt = $dbh->prepare('INSERT INTO games (user_id, word_id, difficulty_id, attempts, victory, points, is_real) VALUES (?, ?, ?, ?, ?, ?, FALSE)');
	$stmt->execute([$user_id, 0, 0, 0, NULL, $points]);
}

function delete_word($dbh, $wordId) {
	$stmt = $dbh->prepare('DELETE FROM words WHERE id = ?');
	$stmt->execute([$wordId]);
}

function delete_difficulty($dbh, $difficultyId) {
	$stmt = $dbh->prepare('DELETE FROM difficulties WHERE id = ?');
	$stmt->execute([$difficultyId]);
}


if (!isset($_SESSION["user_id"])) {
	header('Location: login.php');
	exit;
}

if (!is_admin($dbh, $_SESSION["user_id"])) {
	header('Location: index.php');
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create_difficulty') {
        $name = trim($_POST['difficulty_name'] ?? '');

		add_difficulty($dbh, $name);
    } elseif ($action === 'add_word') {
        $word = trim($_POST['word'] ?? '');
        $difficultyId = (int) ($_POST['difficulty_id'] ?? 0);

		add_word($dbh, $word, $difficultyId);
    } elseif ($action === 'delete_word') {
        $wordId = (int) ($_POST['word_id'] ?? 0);

        delete_word($dbh, $wordId);
    } elseif ($action === 'delete_difficulty') {
        $difficultyId = (int) ($_POST['difficulty_id'] ?? 0);

        delete_difficulty($dbh, $difficultyId);
    } elseif ($action === 'set_points') {
        $email = $_POST['email'] ?? '';
		$points = $_POST['points'] ?? '';

		add_points($dbh, $email, $points);
    }
}

$players = $dbh->query('
    SELECT users.email, COALESCE(SUM(games.points), 0) AS points
    FROM users
    LEFT JOIN games ON games.user_id = users.id
    GROUP BY users.id, users.email
    ORDER BY users.email
')->fetchAll(PDO::FETCH_ASSOC);
$difficulties = $dbh->query('SELECT id, name FROM difficulties ORDER BY name, id')
    ->fetchAll(PDO::FETCH_KEY_PAIR);
$words = $dbh->query('SELECT id, word, difficulty_id FROM words ORDER BY word, difficulty_id, id')
    ->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/partials/admin.php';

?>
