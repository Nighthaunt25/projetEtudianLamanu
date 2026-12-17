<?php ob_start() ?>

<div class="square_central">
    <div class="loader"></div>
    <h1 class="loading_title">On sélectionne vos profils...</h1>
    <p class="loading_subtitle">Analyse de 42 étudiants selon vos critères.</p>
</div>

<?php
render('default', true, [
    'title' => 'chargement',
    'css' => 'chargement',
    // 'js' => 'chargement',
    'content' => ob_get_clean(),
]);
?>