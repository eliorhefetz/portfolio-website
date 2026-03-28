<?php

ob_start(function($buffer) {
    $buffer = preg_replace('//s', '', $buffer);

    $search = [
        '/\>[^\S ]+/s',
        '/[^\S ]+\</s',
        '/(\s)+/s'
    ];
    
    $replace = [
        '>',
        '<',
        '\\1'
    ];

    return preg_replace($search, $replace, $buffer);
});

register_shutdown_function(function() {
    if (ob_get_level() > 0) {
        ob_end_flush();
    }
});