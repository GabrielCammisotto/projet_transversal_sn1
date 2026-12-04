<?php

function is_admin($dbh, $user_id) {
	if ($user_id == '') {
		return false;
	}
	$stmt = $dbh->prepare('SELECT role FROM users WHERE id = ?');
	$stmt->execute([$user_id]);
	$role = $stmt->fetch(PDO::FETCH_ASSOC)["role"];
	return $role == "admin";
}

?>
