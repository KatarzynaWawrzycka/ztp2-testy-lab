<?php

namespace App;
class FizzBuzzKata{

    public function fizzBuzz(int $number): int{
//        if($number === 1){
//            return 1;
//        }
//        else if($number === 22){
//            return 22;
//        }
//        else if($number === 99){
//            return 99;
//        }
//        return $number;
        if ($this->isFizzNumber($number)){
            return 'Fizz';
        }
    }

    private function isFizzNumber(int $number): bool{
        return 0===$number % 3;
    }
}