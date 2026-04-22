<?php
namespace Test;
use App\FizzBuzzKata;
use PHPUnit\Framework\TestCase;
class FizzBuzzKataTest extends TestCase{
//    public function testFizzBuzzKata_shouldReturnOneForOneValueProvided(): void{
//        //given
//        $fizzBuzzKata = new FizzBuzzKata();
//        $expectedValue = 1;
//
//        //when
//        $actualValue = $fizzBuzzKata->fizzBuzz(1);
//
//        //then
//        $this->assertSame($expectedValue, $actualValue);
//    }
//    public function testFizzBuzzKata_shouldReturn22For22ValueProvided(): void{
//        //given
//        $fizzBuzzKata = new FizzBuzzKata();
//        $expectedValue = 22;
//
//        //when
//        $actualValue = $fizzBuzzKata->fizzBuzz(22);
//
//        //then
//        $this->assertSame($expectedValue, $actualValue);
//    }
//    public function testFizzBuzzKata_shouldReturn99For99ValueProvided(): void{
//        //given
//        $fizzBuzzKata = new FizzBuzzKata();
//        $expectedValue = 99;
//
//        //when
//        $actualValue = $fizzBuzzKata->fizzBuzz(99);
//
//        //then
//        $this->assertSame($expectedValue, $actualValue);
//    }

    public function testFizzBuzzKata(int $number, int $expectedValue): void{
        //given
        $fizzBuzzKata = new FizzBuzzKata();

        //when
        $actualValue = $fizzBuzzKata->fizzBuzz($number);

        //then
        $this->assertSame($expectedValue, $actualValue);
    }

    public function dataProviderForFizzBuzzKata(): \Generator
    {
        yield 'value for number 1'=>[
            'number' => 1,
            'expectedValue' => 1,
        ];
        yield 'value for number 22'=>[
            'number' => 22,
            'expectedValue' => 22,
        ];
        yield 'value for number 99'=>[
            'number' => 99,
            'expectedValue' => 99,
        ];

    }
}