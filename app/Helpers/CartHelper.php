<?php

if (! function_exists('cartSessionKey')) {
    function cartSessionKey()
    {
        return auth()->check() ? auth()->id() : session()->getId();
    }
}
?>