<?php require __DIR__ . '/../header.php'; ?>
<main class="auth-wrap" lang="fr">
	<h1>Global Ranking</h1>
	
	<table>
		<tr>
			<th>User</th>
			<th>Points</th>
		</tr>
		<?php display_scores($res); ?>
	</table>


</main>
<?php require __DIR__ . '/../footer.php'; ?>
