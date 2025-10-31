<?php
require_once __DIR__ . '/vendor/autoload.php';

$words = ['poker', 'cover', 'pesto'];
$game = new GuessingGameEngine($words);
echo "\n===============================\n";
echo "Multiple Player Guessing Game\n";
echo "===============================\n";
echo "Words to Guess: " . count($game->getGameStrings()) . "\n";
echo "Word Length: " . strlen($words[0]) . "\n";
while (!$game->isComplete()) {
    echo "\nCurrent Words:\n";
    foreach ($game->getGameStrings() as $gameString) {
        echo "$gameString\n";
    }
    echo "\n";
    $playerName = readline("Enter your name: ");
    $submission = readline("Enter your guess (or 'quit' to exit): ");
    if (strtolower($submission) === 'quit') {
        echo "\nGame exited. Bye!\n";
        exit;
    }

    $game->submitGuess($playerName, $submission);
}
?>