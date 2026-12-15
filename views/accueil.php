<?php ob_start() ?>
<head><meta name="viewport" content="width=device-width, initial-scale=1.0"></head>
<div class="square_central">
	<div class="space_1"><div class="space_2"></div><div class="setting_parent"><ion-icon name="settings-outline" class="setting"></ion-icon></div></div>
	<div class="filtre"><h2>Filtre</h2></div>
	<div class="filtre2">
		<div class="alternance">Alternance</div>
		<div class="Créa">Créa</div>
		<div class="stage">Stage</div>
	</div>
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
	</div>
</div>


<!--<input id="user" type="text" name="" id="">
<small id="userError"></small>-->
</div>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
<!--<ion-icon name="settings-outline"></ion-icon>-->
<?php
render('default', true, [
	'title' => 'accueil',
	'css' => 'accueil',
	// 'js' => 'inscription',
	'content' => ob_get_clean(),
]);
?>