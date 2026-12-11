<?php ob_start() ?>

<div class="square_central">
	<div class="square_nom_Prenom">
		<div class="Nom">Nom
			<input type=text placeholder="Nom">
		</div>
        <div class="Nom">Prenom
			<input type=text placeholder="Prenom">
		</div>
	</div>
	<div class="square_info">
		<div class="Email">Email
			<input type=text placeholder="Email">
		</div>
        <div class="Téléphone">Téléphone
			<input type=text placeholder="Téléphone">
		</div>
        <div class="Mdp">Mot de passe 
			<input type=text placeholder="Mot de passe">
            <input type=text placeholder="Confirmer">
		</div>
	</div>
	<div class="square_inscrire">
		<div class="button"><a href="1">S'inscrire</a></div>
	</div>
</div>


<!--<input id="user" type="text" name="" id="">
<small id="userError"></small>-->
</div>

<?php
render('default', true, [
	'title' => 'connexion',
	'css' => 'connexion',
	// 'js' => 'inscription',
	'content' => ob_get_clean(),
]);
?>