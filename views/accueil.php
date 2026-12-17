<?php ob_start() ?>

<div class="square_central">
    <div class="top_bar">
        <ion-icon name="settings-outline" class="setting"></ion-icon>
    </div>

    <div class="filtre_section">
        <h2>Filtre</h2>
        <div class="filtre2">
            <div class="filtre_tags">
                <div class="tag active">Alternance ×</div>
                <div class="tag">Créa</div>
                <div class="tag">Stage</div>
            </div>
            <div class="filtre_plus">Plus</div>
        </div>
    </div>

    <?php foreach ($infos as $info) { ?>
        <div class="card">
            <img src="../assets/img/back/image.png" class="back-image">
            <img src="../assets/img/profile/profile.png" class="profile-image">
            <h2 class="card-name"><?= $info['first_name']?> <?= $info['last_name'] ?></h2>
            <div class="badges">
                <?php $tag = $tags[$info['id']-1] ?>
                <div class="badge crea"><?= $tag[0] ?></div>
                <div class="badge niveau"><?= $tag[1] ?></div>
                <div class="badge contrat"><?= $tag[2] ?></div>
                <div class="badge projets">4+ Projets</div>
            </div>
        </div>
    <?php } ?>



    <div class="card">
        <img src="../assets/img/back/image.png" class="back-image">
        <img src="../assets/img/profile/profile.png" class="profile-image">
        <h2 class="card-name">Soen Audran</h2>
        <div class="badges">
            <div class="badge crea">Créa</div>
            <div class="badge niveau">B2</div>
            <div class="badge contrat">Alternance</div>
            <div class="badge projets">4+ Projets</div>
        </div>
    </div>
</div>

<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>

<?php
render('default', true, [
    'title' => 'accueil',
    'css' => 'accueil',
    'content' => ob_get_clean(),
]);
?>