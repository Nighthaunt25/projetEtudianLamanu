<?php ob_start() ?>

<div class="square_central">
	<div class="arrow_parent"><ion-icon name="chevron-back-outline" class="arrow"></ion-icon></div>
	<div class="square_Login"><h1>Connexion</h1></div>
	<div class="space_1"></div>
	<div class="mail">Adresse e-mail
		<input type=text class="mail2" placeholder="exemple@gmail.com">
	</div>
	<div class="MDP">Mot de Passe
		<input type=text class="mdp2" placeholder="1234">
		<a href="mot-de-passe-oublie">Mot de Passe oublié ?</a>
	</div>
	<div class="space_2"></div>
	<div class="square_button">
		<a href="accueil" class="button">Se connecter</a>
	</div>
	<div class="inscription">Pas de compte ?&nbsp;&nbsp;<a href="inscription" class="inscription2">S'inscrire</a></div>
</div>


<!--<input id="user" type="text" name="" id="">
<small id="userError"></small>-->
</div>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
<?php
render('default', true, [
	'title' => 'connexion',
	'css' => 'connexion',
	// 'js' => 'inscription',
	'content' => ob_get_clean(),
]);
?>