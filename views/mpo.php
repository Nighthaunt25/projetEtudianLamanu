<?php ob_start() ?>

<div class="square_central">
	<div class="arrow_parent"><ion-icon name="chevron-back-outline" class="arrow"></ion-icon></div>
	<div class="square_Login"><h1>Mot de passe oublié</h1></div>
    <div class="am">Entrer votre e-mail : on vous envoie un lien pour le renitialiser.
	<div class="space_1"></div>
	<div class="mail">Adresse e-mail
		<input type=text class="mail2" placeholder="exemple@gmail.com">
    </div>
	<div class="space_2"></div>
	<div class="square_button">
		<a href="etape1" class="button">Envoyer le lien</a>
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
	'title' => 'mot-de-passe-oublie',
	'css' => 'mpo',
	// 'js' => 'inscription',
	'content' => ob_get_clean(),
]);
?>