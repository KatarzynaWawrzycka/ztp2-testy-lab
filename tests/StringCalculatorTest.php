<?php

/**
 * Tests for Calculator.
 */

namespace Test;

use App\StringCalculator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * Class CalculatorTest.
 */
#[CoversClass(StringCalculator::class)]
class StringCalculatorTest extends TestCase
{
    /**
     * Test add() method.
     */
    public function testStringCalculator()
    {
        $stringCalculator = new StringCalculator();
        $testInput = '1';
        $expectedResult = 1;

       $actualResult = $stringCalculator->add($testInput);

       $this->assertSame($expectedResult, $actualResult);
    }
}

//data transformer(s)y ??
//yeild
//w calkulatorze  jakies explode