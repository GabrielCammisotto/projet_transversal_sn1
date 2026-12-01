<?php
require_once("config.php");

class ScoreEntry {
	public $user_id;
	public $points;

	function set_points($n) {
		$this->points = $n;
	}
}

class Scores {
	public $scores;

	function add_score($score) {
		$this->scores = array_merge($this->scores, $score);
	}

	function is_present($other) {
		foreach($scores as $score) {
			if ($score["user_id"] === $other["user_id"]) {
				return true;
			}
		}
		return false;
	}

	function get_score($user_id) {
		foreach($scores as $score) {
			if ($score["user_id"] === $user_id["user_id"]) {
				return true;
			}
		}
		return false;
	}


}

function display_scores($res) {
	scores = [];
	foreach($res as $entry) {
		if ($scores->is_present($entry)) {

		}
	}

	foreach ($res as $entry) {
		echo "
		<tr>
			<td>". $entry["user_id"] . "</td>
			<td>" . $entry["points"] . "</td>
		</tr>
		";
	}
}

$stmt = $dbh->prepare('SELECT user_id, points FROM games ORDER BY points');
$stmt->execute();
$res = $stmt->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/partials/ranking.php';
?>
