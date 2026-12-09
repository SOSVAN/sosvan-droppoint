<?php

namespace App\Traits;

trait AdminEmailTrait 
{
    public function getAdminEmail() 
    {
        // Visada naudoti oficialų admin el. paštą
        return 'sosvanltd@gmail.com';
    }
}