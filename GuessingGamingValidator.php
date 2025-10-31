<?php
class GuessingGamingValidator
{
    private VocabularyCheckerImpl $vocabularyChecker;
    public function __construct()
    {
        $this->vocabularyChecker = new VocabularyCheckerImpl();
    }

    public function checkLength(string $submission, string $referenceWord): bool
    {
        return strlen($submission) == strlen($referenceWord);
    }

    public function checkSingleWord(string $guess): bool
    {
        return preg_match('/^[A-Za-z]+$/', $guess) === 1;
    }
    public function checkVocabulary(string $submission): bool
    {
        return $this->vocabularyChecker->exists($submission);
    }
}
?>