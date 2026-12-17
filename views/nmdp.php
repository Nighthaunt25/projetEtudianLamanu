<?php ob_start() ?>

<div class="square_central">
	<div class="arrow_parent"><ion-icon name="chevron-back-outline" class="arrow"></ion-icon></div>
	<div class="square_Login"><h1>Nouveau mot de <br>passe</h1></div>
    <div>Choississez un mot de passe sécurisé pour votre compte</div>
	<div class="space_1"></div>
	<div class="mail">Nouveau mot de Passe
		<input type=text class="mail2">
	</div>
	<div class="MDP">Confirmer le mot de Passe
		<input type=text class="mdp2" placeholder="">
	</div>
	<div class="space_2"></div>
	<div class="square_button">
		<a href="etape1" class="button">Confirmer</a>
	</div>
</div>


<!--<input id="user" type="text" name="" id="">
<small id="userError"></small>-->
</div>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
<?php
render('default', true, [
	'title' => 'connexion',
	'css' => 'nmdp',
	// 'js' => 'inscription',
	'content' => ob_get_clean(),
]);
?>