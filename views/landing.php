<?php ob_start() ?>

<div class="square_central">
    <div class="space_1"></div>
	<div class="square_top"><div class="recrute"><h1>&nbsp;&nbsp;&nbsp;Recrutez votre <br>prochain stagiaire</div></div>
	<div class="carte_etudiants">
		<div class="card1">
			<img src="C:\laragon\www\assets\img\images.jpg" class="img">
			<div class="infos">
				<div class="nom">Soen Audran</div><br>
				<div class="infos_etudiant">
					<div class="Crea_info">Créa</div>
					<div class="Classe_info">B2</div>
					<div class="Alternance_info">Alternance</div>
					<div class="Projet_info">Projets</div>
				</div>
			</div>
		</div>
	</div>
    <div class="button">
	    <div class="decouvre">Decouvrez nos étudiants</div>
        <div class="inscription"><a href="inscription" class="ins">inscription</a></div>
    </div>
    <div class="space_2"></div>
    <div class="connexion">Déja inscrit ou étudiants?&nbsp;&nbsp;<a href ="connexion">Se connecter</a></div>
<!--<input id="user" type="text" name="" id="">
<small id="userError"></small>-->
</div>

<?php
render('default', true, [
	'title' => 'landing',
	'css' => 'landing',
	// 'js' => 'inscription',
	'content' => ob_get_clean(),
]);
?>