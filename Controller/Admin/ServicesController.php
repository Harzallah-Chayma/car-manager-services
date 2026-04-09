<?php
namespace Controller\Admin;

use App\Auth;

use Model\Repository\ServiceRepository;
use Model\Entity\Service;

final class ServicesController
{
    private ServiceRepository $repo;

    public function __construct()
    {
        $this->repo = new ServiceRepository();
    }

    public function index(): void
    {
        $services = $this->repo->all(false);
        view('admin/services_index', ['title' => 'Services', 'services' => $services]);
    }
    public function create(): void
    {
        $service = new Service();
        view('admin/services_form', ['title' => 'Add Service', 'service' => $service, 'mode' => 'create']);
    }
    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $price = $_POST['price'] !== '' ? (float)$_POST['price'] : null;
        $active = isset($_POST['active']) ? true : false;

        if ($name === '') {
            $_SESSION['flash_error'] = 'Name is required';
            $tmp = (new Service())->setName($name)->setDescription($desc)->setPrice($price)->setActive($active);
            view('admin/services_form', ['title' => 'Add Service', 'service' => $tmp, 'mode' => 'create']);
            return;
        }
        $s = (new Service())->setName($name)->setDescription($desc ?: null)->setPrice($price)->setActive($active);
        $this->repo->save($s);
        redirect(url('admin/services'));
    }
    public function edit($id): void
    {
        $service = $this->repo->find((int)$id);
        if (!$service) { redirect(url('admin/services')); }
        view('admin/services_form', ['title' => 'Edit Service', 'service' => $service, 'mode' => 'edit']);
    }
    public function update($id): void
    {
        $service = $this->repo->find((int)$id);
        if (!$service) { redirect(url('admin/services')); }
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $price = $_POST['price'] !== '' ? (float)$_POST['price'] : null;
        $active = isset($_POST['active']) ? true : false;
        if ($name === '') {
            $_SESSION['flash_error'] = 'Name is required';
            $service->setName($name)->setDescription($desc)->setPrice($price)->setActive($active);
            view('admin/services_form', ['title' => 'Edit Service', 'service' => $service, 'mode' => 'edit']);
            return;
        }
        $service->setName($name)->setDescription($desc ?: null)->setPrice($price)->setActive($active);
        $this->repo->save($service);
        redirect(url('admin/services'));
    }
    public function destroy($id): void
    {
        $this->repo->delete((int)$id);
        redirect(url('admin/services'));
    }
}
