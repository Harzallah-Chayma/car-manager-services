<?php
namespace Controller\Client;

final class HomeController
{
    public function index(): void
    {
        view('client/home', ['title' => 'Welcome']);
    }
}
