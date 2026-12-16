<?php ob_start() ?>

<div class="square_central">
	<div class="arrow_parent"><ion-icon name="chevron-back-outline" class="arrow"></ion-icon></div>
    <div class="text_top">
        <div class="etape">étape 1 sur 4</div>
        <div class="Specialite">Spécialité</div>
    </div>
    <div class="bar_top">
        <div class="square_bar_1"></div>
        <div class="square_bar_2"></div>
        <div class="square_bar_3"></div>
        <div class="square_bar_4"></div>
    </div>
    <div class="space_1"></div>
    <div class="profile"><h1>Quel profil<br>recherchez-vous ?</h1></div>
    <div class="text_middle">Choisissez la spécialité qui correspond a votre<br>besoin.</div>
    <div class="categorie">
        <div class="crea"></div>
        <div class="dev"></div>
        <div class="Market"></div>
    </div>
</div>


<!--<input id="user" type="text" name="" id="">
<small id="userError"></small>-->
</div>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
<?php
render('default', true, [
	'title' => 'etape1',
	'css' => 'etape1',
	// 'js' => 'inscription',
	'content' => ob_get_clean(),
]);
?>