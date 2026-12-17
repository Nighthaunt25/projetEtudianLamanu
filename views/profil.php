<?php ob_start() ?>

<div class="square_central">
    <!-- Barre du haut -->
    <div class="top_bar">
        <div class="icon_circle">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </div>
        <h2 class="page_title">Mon profil</h2>
        <div class="icon_circle">
            <ion-icon name="eye-outline"></ion-icon>
        </div>
    </div>

    <!-- En-tête profil -->
    <div class="profile_header">
        <div class="avatar_box">
            <img src="../assets/img/profile/profile.png" class="avatar">
           
        </div>
        <div class="profile_infos">
            <h2>Soen Audran</h2>
            <div class="badges">
                <div class="badge dev">Dév</div>
                <div class="badge niveau">B2</div>
                <div class="badge contrat">Alternance</div>
            </div>
            <div class="badge_edit">
                <ion-icon name="pencil-outline"></ion-icon> Badges
            </div>
        </div>
    </div>

    <!-- Section À propos -->
    <div class="section">
        <div class="section_header">
            <h3>À propos</h3>
            <div class="icon_small">
                <ion-icon name="pencil-outline"></ion-icon>
            </div>
        </div>
        <textarea class="about_box">Actuellement étudiant en Développement Web, DATA et IA, j'explore les multiples facettes du numérique. Ce qui m'anime ? Transformer des lignes de code complexes en interfaces fluides et esthétiques.</textarea>
        <div class="char_count">176 / 300 caractères</div>
    </div>

    <!-- Section Expérience -->
    <div class="section">
        <div class="section_header">
            <h3>Expérience</h3>
            <div class="icon_small">
                <ion-icon name="pencil-outline"></ion-icon>
            </div>
        </div>
        <div class="exp_card">
            <div class="exp_icon">
                <ion-icon name="business-outline"></ion-icon>
            </div>
            <div class="exp_text">
                <strong>Stagiaire développeur</strong>
                <div class="exp_sub">Air France · 2025 · 2 mois</div>
            </div>
        </div>
    </div>

    <!-- Section Projets -->
    <div class="section">
        <div class="section_header">
            <h3>Projets</h3>
            <div class="icon_add">
                <ion-icon name="add-outline"></ion-icon>
            </div>
        </div>

        <div class="project_card">
            <div class="project_img_box">
                <img src="../assets/img/back/image.png" class="project_img">
                <div class="trash_icon" id="trash">
                    <ion-icon name="trash-outline"></ion-icon>
                </div>
            </div>
            <div class="project_bottom">
                <div>
                    <strong>Portfolio 2026</strong>
                    <div class="project_sub">Site vitrine · React</div>
                </div>
                <div class="icon_small">
                    <ion-icon name="arrow-forward-outline"></ion-icon>
                </div>
            </div>
        </div>

        <div class="project_card">
            <div class="project_img_box">
                <img src="../assets/img/back/image.png" class="project_img">
                <div class="trash_icon" id="trash2">
                    <ion-icon name="trash-outline"></ion-icon>
                </div>
            </div>
            <div class="project_bottom">
                <div>
                    <strong>Showreel Astrw</strong>
                    <div class="project_sub">Intégration · Motion</div>
                </div>
                <div class="icon_small">
                    <ion-icon name="arrow-forward-outline"></ion-icon>
                </div>
            </div>
        </div>
        <div class="btn_action">
            <div class="btn_action_2" id="1">annuler</div>
            <div class="btn_action_3" id="2">supprimer</div>
        </div>

    <!-- Bouton Enregistrer -->
    <button class="save_btn">
        Enregistrer <ion-icon name="checkmark-outline"></ion-icon>
    </button>
</div>
  <script src="assets/js/profil.js" defer></script>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>

<?php
render('default', true, [
    'title' => 'profil',
    'css' => 'profil',
    'content' => ob_get_clean(),
]);
?>