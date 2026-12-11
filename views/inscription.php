<?php ob_start() ?>

<div class="square_central">
<div class="square_login">
<div class="login"><a href="connexion">connexion</a></div>
<div class="sign-up"><a href="Inscription2">Inscription</a></div>
</div>
</div>
<div class="square-bottom">
    <div class="etudiant"><a href="deja-etudiant">Deja étudiants</a></div>
</div>
<!--<input id="user" type="text" name="" id="">
<small id="userError"></small>-->
</div>

<?php
render('default', true, [
	'title' => 'inscription',
	'css' => 'inscription',
	// 'js' => 'inscription',
	'content' => ob_get_clean(),
]);
?>