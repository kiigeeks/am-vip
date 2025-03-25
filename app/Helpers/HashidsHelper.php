<?php

use Hashids\Hashids;

function encode_id($id)
{
    $hashids = new Hashids(env('APP_KEY'), 20); 
    return $hashids->encode($id);
}

function decode_id($hash)
{
    $hashids = new Hashids(env('APP_KEY'), 20);
    $decoded = $hashids->decode($hash);
    return count($decoded) > 0 ? $decoded[0] : null;
}
