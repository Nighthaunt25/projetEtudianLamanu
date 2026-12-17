<?php ob_start() ?>

<h1>Recrutez votre prochain stagiaire</h1>

<section class="student-card">
	<div class="card">
		<div class="back-image">
			<img src="../assets/img/back/image.png" alt="Fond portfolio">
		</div>
		<div class="profile-image">
			<img src="../assets/img/profile/profile.png" alt="Soen Audran">
		</div>
		<div class="card-info">
			<h2>Soen Audran</h2>
			<div class="badges">
				<span class="badge crea">Créa</span>
				<span class="badge niveau">B2</span>
				<span class="badge contrat">Alternance</span>
				<span class="badge projets">6+ Projets</span>
			</div>
		</div>
	</div>
</section>

<section class="actions">
	<a href="/accueil" class="btn-outline">Découvrez nos étudiants</a>
	<a href="/inscription2" class="btn-primary">Inscription</a>
	<div class="login-prompt">
		<p>Déjà inscrit ou étudiant ?</p>
		<a href="/connexion">Se connecter</a>
	</div>
</section>

<?php
render('default', true, [
	'title' => 'Accueil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>