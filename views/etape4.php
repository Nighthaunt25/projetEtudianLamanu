<?php ob_start() ?>

<div class="square_central">
    <div class="arrow_parent"><ion-icon name="chevron-back-outline" class="arrow"></ion-icon></div>
    <div class="text_top">
        <div class="etape">étape 4 sur 4</div>
        <div class="Specialite">Niveau</div>
    </div>
    <div class="bar_top">
        <div class="square_bar_1"></div>
        <div class="square_bar_2"></div>
        <div class="square_bar_3"></div>
        <div class="square_bar_4"></div>
    </div>
    <div class="space_1"></div>
    <div class="profile">
        <h1>Quel niveau d'études ?</h1>
    </div>
    <div class="text_middle">Selon la complexité de votre projet.</div>
    <div class="categorie">
        <div class="crea">
            <div class="logo"><ion-icon name="file-tray-full-outline" class="pencil"></ion-icon></div>
            <div class="crea_text">
                <div class="text1"> <strong>B1 - 1re année</strong></div>
                <div class="text2"><small>Missions ciblées et encadrées</small></div>
            </div>
            <div class="elipse_crea"></div>
        </div>
        <div class="dev">
            <div class="logo_dev"><ion-icon name="git-pull-request-outline" class="compare"></ion-icon></div>
            <div class="dev_text">
                <div class="text_dev1"> <strong>B2 - 2e année</strong></div>
                <div class="text_dev2"><small>Plus automne sur un projet<br>complet</small></div>
            </div>
            <div class="elipse_dev"></div>
        </div>
        <div class="Market">
            <div class="logo_market"><ion-icon name="help-circle-outline" class="share"></ion-icon></div>
            <div class="market_text">
                <div class="text_market1"> <strong>Peu importe</strong></div>
                <div class="text_market2"><small>Montrez-moi les meilleurs profils</small></div>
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
    'css' => 'etape4',
    'js' => 'etape1.js',
    'content' => ob_get_clean(),
]);
?>