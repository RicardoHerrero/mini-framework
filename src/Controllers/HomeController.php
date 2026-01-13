<?php

namespace App\Controllers;

class HomeController
{
    public function index(): string
    {
        return '🏠 Home vinda do Controller';
    }

    public function sobre(): string
    {
        return '📄 Página Sobre vinda do Controller';
    }
}
