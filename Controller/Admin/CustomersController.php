<?php
namespace Controller\Admin;

use App\Auth;

final class CustomersController
{
    public function __construct() { Auth::requireAny(['staff','admin']); }
    public function index(): void
    {
        view('admin/customers', ['title' => 'Customers']);
    }
}
