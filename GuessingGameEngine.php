<?php
class GuessingGameEngine implements MultiplayerGuessingGame
{
    private array $words;
    private array $score;
    private array $revealWords;
    private GuessingGamingValidator $validator;
    public function __construct(array $words, array $revealWords = [])
    {
        $this->words = $words;
        $this->score = [];
        $this->revealWords = empty($revealWords) ? WordRevealer::initialReveal($this->words) : $revealWords;
        $this->validator = new GuessingGamingValidator();
    }
    public function getGameStrings(): array
    {
        return $this->revealWords;
    }

    public function submitGuess(string $playerName, string $submission)
    {
        $score = 0;
        if (!$this->validator->checkLength($submission, $this->words[0])) {
            echo "❌ Invalid word length. Must be " . strlen($this->words[0]) . " letters.\n";
            return $score;
        }

        if (!$this->validator->checkSingleWord($submission)) {
            echo "❌ Invalid input. Please enter a single English word (no spaces or symbols).\n";
            return $score;
        }
        if (!$this->validator->checkVocabulary($submission)) {
            echo "❌ '$submission' is not a valid English word.\n";
            return $score;
        }
        foreach ($this->words as $index => $word) {
            if (!str_contains($this->revealWords[$index], "*")) {
                if ($submission == $word) {
                    echo "❌ '$submission' is already fully revealed. Try another word.\n";
                    return $score;
                }
                continue;
            }
            if ($submission == $word) {
                $this->revealWords[$index] = $word;
                $score = 10;
                echo "✅ Exact match for '$word'!\n";
                break;
            }

            $revealWordCharacters = str_split($this->revealWords[$index]);
            $currentWordCharacters = str_split($word);
            $submissionCharacters = str_split($submission);

            foreach ($submissionCharacters as $characterIndex => $submissionCharacter) {
                if ($submissionCharacter == $currentWordCharacters[$characterIndex] && $revealWordCharacters[$characterIndex] == "*") {
                    $score += 1;
                    $this->revealWords = WordRevealer::reveal(
                        $this->getGameStrings(),
                        $index,
                        $characterIndex,
                        $submissionCharacter
                    );
                }
            }
        }
        if (!isset($this->score[$playerName])) {
            $this->score[$playerName] = 0;
        }
        $this->score[$playerName] += $score;
        echo "✅ $playerName scored $score this round. Total: {$this->score[$playerName]} points.\n";
        return $score;
    }

    public function isComplete(): bool
    {
        $complete = true;
        foreach ($this->revealWords as $word) {
            if (str_contains($word, "*")) {
                $complete = false;
                break;
            }
        }
        if ($complete) {
            $winner = null;
            $highestScore = 0;
            foreach ($this->score as $playerName => $score) {
                if ($score > $highestScore) {
                    $highestScore = $score;
                    $winner = $playerName;
                }
            }
            echo "\n🎉 Game completed! All words revealed!\n";
            echo "🏆 Winner: $winner with $highestScore points!\n";
        }
        return $complete;
    }
}
?>