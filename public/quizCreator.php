<?php

require __DIR__ . "/../src/classes/Quiz.php";

$quiz = new Quiz();

echo json_encode($quiz);
