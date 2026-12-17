<?php ob_start() ?>

<div class="square_central">
	<div class="arrow_parent"><ion-icon name="chevron-back-outline" class="arrow"></ion-icon></div>
    <div class="text_top">
        <div class="etape">étape 2 sur 4</div>
        <div class="Specialite">Besoin</div>
    </div>
    <div class="bar_top">
        <div class="square_bar_1"></div>
        <div class="square_bar_2"></div>
        <div class="square_bar_3"></div>
        <div class="square_bar_4"></div>
    </div>
    <div class="space_1"></div>
    <div class="profile"><h1>Quel est votre besoin ?</h1></div>
    <div class="text_middle">Pour un profil&nbsp;&nbsp;<div class="surligner">Marketing Digital</div></div>
    <div class="categorie1">
        <div class="c1">
            <div class="top_1">  
                <div class="logo_1"><ion-icon name="share-social-outline" class="web"></ion-icon></div>
                <div class="elipse_1"></div>
            </div>
            <div class="crea_text">
                <div class="text1">Campagne<br>réseaux sociaux</div>
            </div>
        </div>
        <div class="c2">
            <div class="top_2">  
                <div class="logo_2"><ion-icon name="arrow-up-right-box-outline" class="eli"></ion-icon></div>
                <div class="elipse_2"></div>
            </div>
            <div class="crea_text_2">
                <div class="text2">Stratégie de<br>visibilité</div>
            </div>
        </div>
    </div>
    <div class="categorie2">
        <div class="c3">
            <div class="top_3">  
                <div class="logo_3"><ion-icon name="accessibility-outline" class="img"></ion-icon></div>
                <div class="elipse_3"></div>
            </div>
            <div class="crea_text_3">
                <div class="text3">Accompagnement<br>lancement</div>
            </div>
        </div>
        <div class="c4">
            <div class="top_4">  
                <div class="logo_4"><ion-icon name="pencil-outline" class="cube"></ion-icon></div>
                <div class="elipse_4"></div>
            </div>
            <div class="crea_text_4">
                <div class="text4">Création de<br>contenus</div>
            </div>
        </div>
    </div>
    <div class="categorie3">
        <div class="c5">
            <div class="top_5">  
                <div class="logo_5"><ion-icon name="search-outline" class="cam"></ion-icon></div>
                <div class="elipse_5"></div>
            </div>
            <div class="crea_text_5">
                <div class="text5">SEO et<br>réferencement</div>
            </div>
        </div>
        <div class="c6">
            <div class="top_6">  
                <div class="logo_6"><ion-icon name="albums-outline" class="projet"></ion-icon></div>
                <div class="elipse_6"></div>
            </div>
            <div class="crea_text_6">
                <div class="text6">Projet complexe,<br>plusieurs besoins</div>
            </div>
        </div>
    </div>
    <div class="space_3"></div>
    <div class="continue">
        <div class="text_continue">Continuer</div>
         <ion-icon name="arrow-forward-outline"></ion-icon>
    </div>
</div>


<!--<input id="user" type="text" name="" id="">
<small id="userError"></small>-->
</div>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
<?php
render('default', true, [
	'title' => 'etape2market',
	'css' => 'etape2market',
	'js' => 'etape1.js',
	'content' => ob_get_clean(),
]);
?>