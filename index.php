<?php 

/** Замикання - це анонімна функція, яка використовує контекст. 
 * 
 *  У PHP замикання (closures) — це анонімні функції, які 
 * "запам'ятовують" (захоплюють) змінні зі свого батьківського (зовнішнього) 
 * середовища, де вони були створені, навіть після завершення роботи 
 * батьківської функції, дозволяючи використовувати їх усередині 
 * анонімної функції через оператор use(). Це потужний інструмент 
 * для інкапсуляції даних та заміни глобальних змінних, 
 * роблячи код чистішим
 * 
 * ПРОСТИМИ СЛОВАМИ замикання - це анонімна функція, яка використовує контекст (use)
 */


$str = 'hello-crazy-world-';
// echo str_replace('-', '', $str);
// echo preg_replace('#-([a-z])#', '${1}', $str);

// function su($matches)
// {
//     return strtoupper($matches[1]);
// }

// echo preg_replace_callback('#-([a-z])#', "su", $str);
// echo preg_replace_callback('#-([a-z])#', function ($matches) {
//     return strtoupper($matches[1]);
// }, $str);


// echo preg_replace_callback('#-([a-z])#', fn ($matches) => strtoupper($matches[1]), $str);

/* echo preg_replace_callback('#-([a-z])#', function ($matches) use ($str) {
    return strtoupper($matches[1]) . "[$str]";
}, $str); */

// echo preg_replace_callback('#-([a-z])#', fn ($matches) => strtoupper($matches[1]) . "[$str]", $str);


function dump($data)
{
    echo '<pre>' . print_r($data, true) . '</pre>';
}
/* $new_array = array_filter(range(1, 10), function ($item) {
    return !($item % 2);
});

$new_array = array_filter(range(1, 10), fn ($item) => !($item % 2));
dump($new_array); */

function myCallback(array $array, callable $callback, $factor = 2, $minus = 1): array
{
    foreach ($array as &$value) {
        $value = $callback($value, $factor, $minus);
    }

    return $array;
}

$new_array = myCallback(
    range(1, 10), 
    function ($el, $f, $m) {
        return $el * $f - $m;
    },
    3,
    2
);

dump($new_array);