<?php
abstract class WordRevealer
{
    public static function initialReveal(array $words): array
    {
        $result = [];
        foreach ($words as $word) {
            $length = strlen($word);
            $mask = array_fill(0, $length, value: '*');
            $totalRevealCharacters = max(1, ceil(strlen($word) * 0.2));

            $indexes = array_rand(range(0, $length - 1), $totalRevealCharacters);
            if (!is_array($indexes)) {
                $indexes = [$indexes];
            }
            foreach ($indexes as $i) {
                $mask[$i] = $word[$i];
            }
            $result[] = implode('', $mask);
        }
        return $result;
    }

    public static function reveal($revealWords, $index, $characterIndex, $submissionCharacter)
    {
        $currentWordCharacters = str_split($revealWords[$index]);
        $currentWordCharacters[$characterIndex] = $submissionCharacter;
        $revealWords[$index] = implode('', $currentWordCharacters);
        return $revealWords;

    }
}
?>