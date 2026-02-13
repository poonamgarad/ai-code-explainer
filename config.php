<?php

function getApiKey() {
    $env = parse_ini_file('.env');
    return $env['OPENROUTER_API_KEY'];
}
