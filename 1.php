<?php
/*
Вопрос №1: Алгоритм подсчета слов

Инициализировать пустой массив для подсчета слов
Инициализировать пустую переменную для текущего слова
Пройти по каждому символу строки по порядку
Если текущий символ не пробел, добавить его к текущему слову
Если текущий символ пробел ИЛИ конец строки, добавить текущее слово в массив счетчика
Очистить переменную текущего слова
Продолжить до конца строки
Пройти по массиву счетчика и вывести каждое слово с количеством вхождений
*/

// Вопрос №2: Реализация
$string = "apple banana orange apple";
//$string = "apple watermelon banana cucumber orange apple cucumber apple";

$wordCount = [];
$currentWord = '';
$length = strlen($string);

for ($i = 0; $i < $length; $i++) {
    $char = $string[$i];

    if ($char !== ' ') {
        $currentWord .= $char;
    }

    if ($char === ' ' || $i === $length - 1) {
        if ($currentWord !== '') {
            if (!isset($wordCount[$currentWord])) {
                $wordCount[$currentWord] = 1;
            } else {
                $wordCount[$currentWord]++;
            }
            $currentWord = '';
        }
    }
}

foreach ($wordCount as $word => $count) {
    echo $word . " - " . $count . "\n";
}
?>