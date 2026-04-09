<?php
namespace Controller\Admin;

use App\Auth;

final class BookingsController
{
    public function __construct() { Auth::requireAny(['staff','admin']); }
    public function index(): void
    {
        view('admin/bookings', ['title' => 'Bookings']);
    }
}
