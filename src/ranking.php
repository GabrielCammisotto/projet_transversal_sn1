<?php
require_once("config.php");

class ScoreEntry {

	public function __construct(
		public string $user_id,
		public string $email,
		public string $points,
	) {
	}
	function set_points($n) {
		$this->points = $n;
	}

	function get_points() {
		return $this->points;
	}
}

class Scores {
	public $scores = [];

	function add_score($score) {
		$this->scores = array_merge($this->scores, [$score]);
	}

	function is_present($other) {
		foreach($this->scores as $score) {
			if ($score->email === $other->email) {
				return true;
			}
		}
		return false;
	}

	function get_score($other) {
		foreach($this->scores as $score) {
			if ($score->email === $other->email) {
				return $score;
			}
		}
		return false;
	}
}

function display_scores($res) {
	// sums every point from every game per user
	$scores = new Scores();
	foreach($res as $thing) {
		$entry = new ScoreEntry($thing["user_id"], $thing["email"], $thing["points"]);

		if ($scores->is_present($entry)) {
			$points = $scores->get_score($entry)->get_points();
			$scores->get_score($entry)->set_points($points + $thing["points"]);
		} else {
			$scores->add_score($entry);
			$points = $scores->get_score($entry)->get_points();
			$scores->get_score($entry)->set_points($points);
		}
	}


	usort($scores->scores, function (ScoreEntry $a, ScoreEntry $b): int {
		return ((int) $b->points <=> (int) $a->points) ?: strcmp($a->email, $b->email);
	});

	// display the table
	// TODO styling
	foreach ($scores->scores as $entry) {
		$class = ($_SESSION["user_id"] == $entry->user_id) ? "highlight" : "";
		echo "
		<tr class='" . $class . "'>
			<td>". $entry->email. "</td>
			<td>" . $entry->points . "</td>
		</tr>
		";
	}
}

if (!isset($_SESSION["user_id"])) {
	header('Location: login.php');
	exit;
}

$stmt = $dbh->prepare('SELECT users.email, games.user_id, games.points FROM games JOIN users ON games.user_id=users.id');
$stmt->execute();
$res = $stmt->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/partials/ranking.php';
?>
