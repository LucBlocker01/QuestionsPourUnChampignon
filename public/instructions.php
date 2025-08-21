<?php

ob_start();
?>
    <link rel="stylesheet" href="css/instructions.css">
    <link rel="stylesheet" href="css/general.css">
<?php

$styles = ob_get_clean();

ob_start();
?>
    <div class="instructions">Instructions</div>
    <div class="instructionsText">
        <div class="line">
            QuestionsPourUnChampignon est un quiz composé de diverses questions,
            certains plus difficiles que d'autres, auxquels vous devez répondre.
        </div>
        <div class="line">
            Vous pouvez sélectionner plusieurs niveaux de difficulté. Les niveaux les plus bas seront plus indulgents, offrant davantage de vies et moins de choix de réponses, tandis que les niveaux plus élevés sont bien plus exigeants.
        </div>
        <div class="line">
            Les niveaux élevés rajouteront des éléments supplémentaires comme un temps limité également.
        </div>
        <div class="line">
            Pour gagner un niveau, vous devez répondre à toutes les questions de celui-ci sans perdre toutes vos vies.
        </div>
        <div class="line">
            Serez-vous capables d'obtenir un score parfait?
        </div>
    </div>
    <button id="backToMenu">Retour</button>
<?php

$main = ob_get_clean();

ob_start();
?>
    <script src="js/utils.js" defer></script>
    <script src="js/backToMenu.js" defer></script>
<?php

$scripts = ob_get_clean();

require __DIR__ . "/../templates/layout.php";
