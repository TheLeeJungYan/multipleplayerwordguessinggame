<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../GuessingGamingValidator.php';
require_once __DIR__ . '/../VocabularyCheckerImpl.php';

final class ValidatorTest extends TestCase
{
    private GuessingGamingValidator $validator;
    protected function setup(): void
    {
        $this->validator = new GuessingGamingValidator();
    }

    public function testValidateWordLengthCorrectly(): void
    {
        $this->assertTrue(
            $this->validator->checkLength('poker', 'poker'),
            'Should return true when guess and target length match.'
        );

        $this->assertFalse(
            $this->validator->checkLength('longword', 'short'),
            'Should return false when guess and target length differ.'
        );
    }

    public function testValidateSingleWordCorrectly(): void
    {
        $this->assertTrue(
            $this->validator->checkSingleWord('singleword'),
        );

        $this->assertFalse(
            $this->validator->checkSingleWord('long word'),
        );
    }

    public function testValidateCheckVocabularyCorrectly(): void
    {
        $this->assertTrue(
            $this->validator->checkVocabulary('joker'),
        );

        $this->assertFalse(
            $this->validator->checkVocabulary('adadbc'),
        );
    }
}
?>