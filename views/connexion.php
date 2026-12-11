<?php ob_start() ?>

<div class="square_central">
	<div class="square_Pseudo">
		<div class="Pseudo">Pseudo
			<input type=text>
		</div>
	</div>
	<div class="square_mdp">
		<div class="Mdp">Mot de passe
			<input type=text>
		</div>
	</div>
	<div class="square_button">
		<div class="button"><a href="accueil">Se connecter</a></div>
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