<?php

namespace Docs\controllers;

use flight\Engine;

class HomeController
{

    /**
     * Engine Flight
     * @var Engine
     */
    protected Engine $app;


    /**
     * Summary of __construct
     * @param Engine $app
     */
    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    /**
     * Landing page that presents the library (GET /).
     * @return void
     */
    public function welcome()
    {
        $this->app->render("welcome");
    }

    /**
     * Documentation home page (GET /docs).
     * @return void
     */
    public function index()
    {
        $this->app->render("home");
    }


    public function components(string $component)
    {
        $this->app->render("components.{$component}");
    }
}
