<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $morseCodeDict = [
        'A' => '.-', 'B' => '-...', 'C' => '-.-.', 'D' => '-..', 'E' => '.', 'F' => '..-.', 'G' => '--.', 'H' => '....', 'I' => '..', 'J' => '.---', 'K' => '-.-', 'L' => '.-..', 'M' => '--', 'N' => '-.', 'O' => '---', 'P' => '.--.', 'Q' => '--.-', 'R' => '.-.', 'S' => '...', 'T' => '-', 'U' => '..-', 'V' => '...-', 'W' => '.--', 'X' => '-..-', 'Y' => '-.--', 'Z' => '--..',
        '1' => '.----', '2' => '..---', '3' => '...--', '4' => '....-', '5' => '.....', '6' => '-....', '7' => '--...', '8' => '---..', '9' => '----.', '0' => '-----',
        '.' => '.-.-.-', ',' => '--..--', '?' => '..--..', "'" => '.----.', '!' => '-.-.--', '/' => '-..-.', '(' => '-.--.', ')' => '-.--.-', '&' => '.-...', ':' => '---...', ';' => '-.-.-.', '=' => '-...-', '+' => '.-.-.', '-' => '-....-', '_' => '..--.-', '"' => '.-..-.', '$' => '...-..-', '@' => '.--.-.', ' ' => '/'
    ];

    function textToMorse($text, $dict) {
        $text = strtoupper($text);
        $morse = '';
        for ($i = 0; $i < strlen($text); $i++) {
            if (isset($dict[$text[$i]])) {
                $morse .= $dict[$text[$i]] . ' ';
            }
        }
        return trim($morse);
    }

    function morseToText($morse, $dict) {
        $morseArray = explode(' ', $morse);
        $text = '';
        $reverseDict = array_flip($dict); 

        foreach ($morseArray as $code) {
            if (isset($reverseDict[$code])) {
                $text .= $reverseDict[$code];
            } else {
                $text .= ' ';
            }
        }
        return $text;
    }

    
    $inputText = $_POST['inputText'];
    $conversionType = $_POST['conversionType'];

    
    if ($conversionType == 'textToMorse') {
        echo textToMorse($inputText, $morseCodeDict);
    } elseif ($conversionType == 'morseToText') {
        echo morseToText($inputText, $morseCodeDict);
    }
}
?>
