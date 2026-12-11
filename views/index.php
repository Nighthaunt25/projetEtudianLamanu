<?php ob_start() ?>

<div class="square_central">
<div class="square_slogan">
<div class="slogan">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Commodi, </div>
</div>
<div class="square_card">
<div class="card" id="card">carte étudiants</div>
</div>
<div class="square_invite">
<div class="Mode_Invite"><a href="Mode_invite.php" class="mi">Mode invité</a></div>	
</div>
<div class="square_login">
<div class="inscription"><a href="inscription" class="in">inscription</a></div>	
</div>
<!--<input id="user" type="text" name="" id="">
<small id="userError"></small>-->
</div>

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'js' => 'script',
	'content' => ob_get_clean(),
]);
?>