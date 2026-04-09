<?php
namespace Controller\Admin;

use App\Auth;

final class DashboardController
{
    public function __construct() { Auth::requireAny(['staff','admin']); }
    public function index(): void
    {
        view('admin/dashboard', ['title' => 'Admin Dashboard']);
    }
}
