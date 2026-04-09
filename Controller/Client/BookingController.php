<?php
namespace Controller\Client;

use App\Auth;
use Model\Entity\Reservation;
use Model\Repository\ReservationRepository;

final class BookingController
{
    private ReservationRepository $repo;

    public function __construct()
    {
        $this->repo = new ReservationRepository();
    }

    // GET /client/booking
    public function create(): void
    {
        Auth::requireUser(); // must be logged in
        $service = isset($_GET['service']) ? trim((string)$_GET['service']) : '';
        view('client/booking_create', ['service' => $service]);
    }

    // POST /client/booking
    public function store(): void
    {
        Auth::requireUser(); // must be logged in

        $r = new Reservation();
        $r->setCustomerName(trim($_POST['customer_name'] ?? ''));
        $r->setPhone(trim($_POST['phone'] ?? ''));
        $r->setServiceType(trim($_POST['service_type'] ?? ''));
        $r->setStartAt(trim($_POST['start_at'] ?? ''));
        $r->setStatus('pending');

        try {
            $this->repo->save($r);
        } catch (\InvalidArgumentException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
            view('client/booking_create', ['service' => $r->serviceType()]);
            return;
        }

        redirect(url('client/my-bookings'));
    }

    // GET /client/my-bookings
    public function mine(): void
    {
        Auth::requireUser(); // must be logged in
        $u = Auth::user();
        $bookings = $this->repo->byUser((int)$u['id']);
        view('client/booking_mine', ['bookings' => $bookings]);
    }
}
