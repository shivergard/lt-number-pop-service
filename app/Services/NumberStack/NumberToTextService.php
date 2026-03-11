<?php

namespace App\Services\NumberStack;

// concept from https://github.com/hctilg/number-to-text/blob/main/number-to-text.php

use RuntimeException;

class NumberToTextService
{

    private $tens = [];
    private $units = [];

    private $parts = [];

    private function chunkToWords(int $number){
        $parts = [];
        $rem = $number % 100;

        if ($rem >= 10 && $rem <= 19){
            array_push($parts, $this->tens[$rem]);
        } else {
            $tens = floor($rem / 10);
            $units = $rem % 10;

            if ($tens >= 2){
                // last char removing from latvian count of tens works for valid name
                $tenName = substr($this->units[$tens], 0, -1);
                // adding postfix "desmit"
                $tenName = $tenName."desmit";
                array_push($parts, $tenName);
            }
                
            if ($units > 0){
                array_push($parts, $this->units[$units]);
            }
        }


        return implode(" ", $parts);
    }


    public function toEnglish(int $number): string
    {
        if ($number < 0) {
            throw new RuntimeException("Positive values only");
        }

        if ($number == 0) {
            return "zero";
        }

        $this->units = [
            0 => "",
            1 => "one",
            2 => "two",
            3 => "three",
            4 => "four",
            5 => "five",
            6 => "six",
            7 => "seven",
            8 => "eight",
            9 => "nine"
        ];

        $this->tens = [
            10 => "ten",
            11 => "eleven",
            12 => "twelve",
            13 => "thirteen",
            14 => "fourteen",
            15 => "fifteen",
            16 => "sixteen",
            17 => "seventeen",
            18 => "eighteen",
            19 => "nineteen"
        ];

        $this->tensMultiple = [
            2 => "twenty",
            3 => "thirty",
            4 => "forty",
            5 => "fifty",
            6 => "sixty",
            7 => "seventy",
            8 => "eighty",
            9 => "ninety"
        ];

        $parts = [];

        // thousands
        $thousands = floor($number / 1000);
        $rest = $number % 1000;

        if ($thousands > 0) {
            $thWords = $this->chunkToWords($thousands);
            array_push($parts, $thWords, "thousand");
        }

        // hundreds
        $hundreds = floor($rest / 100);
        $rest = $rest % 100;

        if ($hundreds > 0) {
            $hWords = $this->chunkToWords($hundreds);
            array_push($parts, $hWords, "hundred");

        }

        // tens and units
        if ($rest > 0) {
            if ($rest < 10) {
                $tWords = $this->units[$rest];
            } elseif ($rest < 20) {
                $tWords = $this->tens[$rest];
            } else {
                $tensPlace = floor($rest / 10);
                $unitPlace = $rest % 10;
                $tWords = $this->tensMultiple[$tensPlace];
                if ($unitPlace > 0) {
                    $tWords .= " " . $this->units[$unitPlace];
                }
            }
            array_push($parts, $tWords);
        }

        return (string) str_replace("  ", " ", implode(" ", $parts));
    }


    public function toLatvian(int $number): string
    {
        if ($number < 0){
            throw new RuntimeException("Positive values only");
        }

        if ($number == 0){
            return "nulle";
        }

        $this->units = [
            0 => "",
            1 => "viens",
            2 => "divi",
            3 => "tris",
            4 => "cetri",
            5 => "pieci",
            6 => "sesi",
            7 => "septini",
            8 => "astoni",
            9 => "devini"
        ];

        $this->tens = [
            10 => "desmit",
            11 => "vienpadsmit",
            12 => "divpadsmit",
            13 => "trispadsmit",
            14 => "cetrpadsmit", 
            15 => "piecpadsmit", 
            16 => "sespadsmit",
            17 => "septinpadsmit", 
            18 => "astonpadsmit", 
            19 => "devinpadsmit"
        ];

        $parts = [];

        // tukstosi
        $thousands = floor($number / 1000);
        $rest = $number % 1000;

        if ($thousands > 0) {
            $thWords = $this->chunkToWords($thousands);

            if ($thousands == 1){
                array_push($parts, $thWords , "tukstotis");
            } else {
                array_push($parts,$thWords, "tukstosi");
            }
        }

        //simti
        $hundreds = floor($rest / 100);
        $rest = $rest % 100;

        if ($hundreds > 0) {
            $hWords = $this->chunkToWords($hundreds);

            if ($hundreds == 1){
                array_push($parts, $hWords, "simts");
            } else {
                array_push($parts, $hWords, "simti");
            }
        }


        $tWords = $this->chunkToWords($rest);
        array_push($parts, $tWords);

        return (string) str_replace("  ", " ", implode(" ", $parts));
    }
}