<?php

function base64_url_encode($string) {
    return str_replace(['+','/','='], ['-','_',''], base64_encode($string));
}

function base64_url_decode($string) {
    return base64_decode(str_replace(['-','_'], ['+','/'], $string));
}