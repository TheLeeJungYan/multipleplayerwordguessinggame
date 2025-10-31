<?php

interface VocabularyChecker
{
    function exists(string $word): bool;
}

class VocabularyCheckerImpl implements VocabularyChecker
{
    private array $validWords = [];

    public function __construct()
    {
        try {
            $handle = fopen(__DIR__ . '/wordlist.txt', 'r', false);
            if ($handle !== false) {
                while (($line = fgets($handle)) !== false) {
                    // convert all words to lowercase for consistency
                    $this->validWords[] = trim($line);
                }
                fclose($handle);
            } else {
                throw new Exception("Failed to open wordlist.txt");
            }
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }

    public function exists(string $word): bool
    {
        // convert word variable to lowercase for consistency
        return in_array($word, $this->validWords);
    }
}
