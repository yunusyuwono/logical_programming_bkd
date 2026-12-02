<?php 
function stringTransformation($str, $operation) {
    switch ($operation) {
        case 'uppercase':
            return strtoupper($str);
        case 'lowercase':
            return strtolower($str);
        case 'reverse':
            return strrev($str);
        case 'duplicate':
            $result = '';
            for ($i = 0; $i < strlen($str); $i++) {
                $char = $str[$i];
                $result .= str_repeat($char, 2);
            }
            return $result;
        case 'capitalize_specific':
            return substr_replace($str, strtoupper($str[2]), 2, 1);
        default:
            return 'Invalid operation';
    }
}
$sample = 'hello world';
echo 'Original String: ' . $sample . '<br>';
$uppercase = stringTransformation($sample, 'uppercase');
echo 'Uppercase: ' . $uppercase . '<br>';
$lowercase = stringTransformation($sample, 'lowercase');
echo 'Lowercase: ' . $lowercase . '<br>';
$reverse = stringTransformation($sample, 'reverse');
echo 'Reverse: ' . $reverse . '<br>';
$duplicate = stringTransformation($sample, 'duplicate');
echo 'Duplicate: ' . $duplicate . '<br>';
$capitalize_specific = stringTransformation($sample, 'capitalize_specific');
echo 'Capitalize Specific: ' . $capitalize_specific . '<br>';
?>