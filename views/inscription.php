<?php ob_start() ?>

<div class="square_central">
	<div class="arrow_parent"><ion-icon name="chevron-back-outline" class="arrow"></ion-icon></div>
	<div class="square_create"><h1>Créer un compte</h1></div>
	<div class="space_1"></div>
	<div class="infos_1">
		<div class="Nom">Nom
			<input type=text class="Nom2" placeholder="Dupont">
		</div>
		<div class="Prénom">Prenom
			<input type=text class="Nom3" placeholder="Marie">
        </div>
	</div>
	<div class="infos_2">
		<div class="Entreprise">
			<input type=text class="Entreprise2" placeholder="Nom de votre entreprise">
		</div>
		<div class="ep">E-mail professionnel
			<input type=text class="ep2" placeholder="Marie@entreprise.fr">
        </div>
		<div class="tel">Téléphone
			<input type=text class="tel2" placeholder="06 12 34 56 78">
        </div>
		<div class="MDP">Mot de passe
			<input type=text class="MDP2" placeholder="8 caractéres minimum">
        </div>
		<div class="cMDP">Confirmer le mot de passe
			<input type=text class="cMDP2" placeholder="Repetez le mot de passe">
        </div>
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
	'title' => 'inscription',
	'css' => 'inscription',
	// 'js' => 'inscription',
	'content' => ob_get_clean(),
]);
?>