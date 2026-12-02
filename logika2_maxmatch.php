<?php 
$valid_words = ['aku', 'kamu', 'dia', 'kami','kita','mereka','anak','orang','guru','murid','ibu','ayah','makan','minum','tidur','belajar','bermain','bekerja','membaca','menulis','sekolah','rumah','kantor','pasar','taman','bola','buku','meja','kursi','mobil','motor','pagi','siang','sore','malam','pergi','datang','pulang'];
$sample = 'diaanakgurubiologi';
function maxMatch($str, $valid_words) {
    $result = '';
    $i = 0;
    while ($i < strlen($str)) {
        $found = false;
        for ($len = strlen($str) - $i; $len > 0; $len--) {
            $substr = substr($str, $i, $len);
            if (in_array($substr, $valid_words)) {
                $result .= $substr . ' ';
                $i += $len;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $result .= $str[$i] . '-';
            $i++;
        }
    }
    return trim($result);
}
$max_match = maxMatch($sample, $valid_words);
echo 'Soal : '. $sample.'<br>';
echo 'Max Match : '. $max_match;
?>