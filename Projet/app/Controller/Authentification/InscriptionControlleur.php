<?php

namespace App\Controller\Authentification;

use flight\Engine;

class InscriptionControlleur
{
    private $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        $this->app->render('Authentification/inscription');
    }
}