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
    <div class="profile">
        <h1>Quel profil<br>recherchez-vous ?</h1>
    </div>
    <div class="text_middle">Choisissez la spécialité qui correspond a votre<br>besoin.</div>
    <div class="categorie">
        <div class="crea">
            <div class="logo"><ion-icon name="pencil-outline" class="pencil"></ion-icon></div>
            <div class="crea_text">
                <div class="text1"> <strong>Création et Design</strong></div>
                <div class="text2"><small>identité visuelle, UX/UI,3D,motion</small></div>
            </div>
            <div class="elipse_crea"></div>
        </div>
        <div class="dev">
            <div class="logo_dev"><ion-icon name="code-outline" class="compare"></ion-icon></div>
            <div class="dev_text">
                <div class="text_dev1"> <strong>Développement Web</strong></div>
                <div class="text_dev2"><small>Sites, applications, intégration</small></div>
            </div>
            <div class="elipse_dev"></div>
        </div>
        <div class="Market">
            <div class="logo_market"><ion-icon name="share-social-outline" class="share"></ion-icon></div>
            <div class="market_text">
                <div class="text_market1"> <strong>Marketing Numérique</strong></div>
                <div class="text_market2"><small>Réseaux sociaux, contenus, SEO</small></div>
            </div>
            <div class="elipse_market"></div>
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
<script src="assets/js/etape1.js" defer></script>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
<?php
render('default', true, [
    'title' => 'etape1',
    'css' => 'etape1',
    'js' => 'etape1.js',
    'content' => ob_get_clean(),
]);
?>