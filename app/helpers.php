<?php

if (! function_exists('demo_key')) {
    function demo_key(string $name): string
    {
        return config('demo.key_prefix').$name;
    }
}
