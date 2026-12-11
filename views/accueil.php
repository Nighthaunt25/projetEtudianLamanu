<?php ob_start() ?>

<div class="square_central">
	<div class="Filtre">Filtre
        <div class="filtre2">
		    <div class="alternance">Alternance</div>
            <div class="Créa">Créa</div>
            <div class="Stage">Stage</div>
        </div>
	</div>
</div>


<!--<input id="user" type="text" name="" id="">
<small id="userError"></small>-->
</div>

<?php
render('default', true, [
	'title' => 'accueil',
	'css' => 'accueil',
	// 'js' => 'inscription',
	'content' => ob_get_clean(),
]);
?>