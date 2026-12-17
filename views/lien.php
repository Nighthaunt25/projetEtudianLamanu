<?php ob_start() ?>

<div class="square_central">
	<div class="arrow_parent"><ion-icon name="chevron-back-outline" class="arrow"></ion-icon></div>
    <div class="space_1"></div>
    <div class="mail_parent"><ion-icon name="mail-outline" class="mail"></ion-icon></div>
	<div class="mail2"><h1>E-mail envoyé !</h1></div>
    <div>Un lien de rénitialisation vous a été envoyé a<br><strong>exemple@gmail.com</strong> Pensez a verifier vos spams.</div>
	<div class="space_2"></div>
	<div class="square_button">
		<a href="etape1" class="button">Retour a la connexion</a>
	</div>
	<div class="inscription"><a href="inscription" class="inscription2">Renvoyer l'e-mail</a></div>
</div>


<!--<input id="user" type="text" name="" id="">
<small id="userError"></small>-->
</div>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
<?php
render('default', true, [
	'title' => 'mot-de-passe-oublie',
	'css' => 'lien',
	// 'js' => 'inscription',
	'content' => ob_get_clean(),
]);
?>