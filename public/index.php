<?php

ob_start();
?>
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/general.css">
<?php

$styles = ob_get_clean();

ob_start();
?>
    <div class="difficulty">Choisir une difficulté</div>
    <div class="difficultyList">
        <button id="veryeasy">Très Facile</button>
        <button id="easy">Facile</button>
        <button id="medium">Moyen</button>
        <button id="hard">Difficile</button>
        <button id="extreme">Extrême</button>
        <button id="impossible">Impossible</button>
    </div>
    <div class="buttonList">
        <button id="start">Commencer</button>
        <button id="instructions">Instructions</button>
    </div>
<?php

$main = ob_get_clean();

ob_start();
?>
    <script src="js/utils.js" defer></script>
    <script src="js/index.js" defer></script>
<?php

$scripts = ob_get_clean();

require __DIR__ . "/../templates/layout.php";
