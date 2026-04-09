<?php
namespace Controller\Client;

final class ServicesController
{
    public function index(): void
    {
        $services = [
            ['name' => 'Oil & Filter',         'desc' => 'Engine oil + OEM filter change.'],
            ['name' => 'Brakes',               'desc' => 'Pads & discs inspection/replacement.'],
            ['name' => 'Battery',              'desc' => 'Test, charge, replacement if needed.'],
            ['name' => 'Air Conditioning',     'desc' => 'Leak check, refill, cabin filter.'],
            ['name' => 'Tyres',                'desc' => 'Rotation, balancing, replacement.'],
            ['name' => 'General Inspection',   'desc' => 'Multi-point inspection & quote.'],
        ];

        view('client/services', compact('services'));
    }
}
