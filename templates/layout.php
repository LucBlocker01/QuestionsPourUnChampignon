<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>QuestionsPourUnChampignon</title>
        <meta name="viewport" content="width=device-width" initial-scale="1">
        <link rel="icon" type="image/png" sizes="16x16" href="favicon.ico">
        <?= $styles ?? "" ?>
    </head>
    <body>
        <div class="header">
            <div class="sidebar">

            </div>
            <div class="mainbar">
                <div>QuestionsPourUnChampignon</div>
            </div>
            <div class="sidebar">

            </div>
        </div>
        <div class="content">
            <div class="filler"></div>
            <main class="mainContent">
                <?= $main ?? "" ?>
            </main>
            <div class="filler"></div>
        </div>
        <?= $scripts ?? "" ?>
    </body>
</html>
