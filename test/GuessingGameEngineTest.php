<?php
use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../GuessingGameEngine.php';
final class GuessingGameEngineTest extends TestCase
{
    public function testSubmissionExactMatchScoresTen(): void
    {
        $words = ['habituations'];
        $game = new GuessingGameEngine($words);
        $score = $game->submitGuess("player a", "habituations");
        $this->assertEquals(10, $score);
    }

    public function testSubmissionExactMatchScoresThree(): void
    {
        $words = ['poker'];
        $game = new GuessingGameEngine($words, ['p****']);
        $score = $game->submitGuess("player a", "boxer");
        $this->assertEquals(3, $score);
    }
}
?>