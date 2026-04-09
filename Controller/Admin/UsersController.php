<?php
namespace Controller\Admin;

use App\Auth;

use Model\Repository\UserRepository;
use Model\Entity\User;

final class UsersController
{
    private UserRepository $repo;

    public function __construct()
    {
        $this->repo = new UserRepository();
    }

    public function index(): void
    {
        $users = $this->repo->all();
        view('admin/users_index', ['title' => 'Users', 'users' => $users]);
    }
    public function create(): void
    {
        $user = new User();
        view('admin/users_form', ['title' => 'Add User', 'user' => $user, 'mode' => 'create']);
    }
    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $role  = trim($_POST['role'] ?? 'client');
        $password = $_POST['password'] ?? '';

        if ($name === '' || $email === '' || ($password === '')) {
            $_SESSION['flash_error'] = 'Name, email, and password are required.';
            $u = (new User())->setName($name)->setEmail($email)->setPhone($phone ?: null)->setRole($role);
            view('admin/users_form', ['title' => 'Add User', 'user' => $u, 'mode' => 'create']);
            return;
        }

        $u = (new User())->setName($name)->setEmail($email)->setPhone($phone ?: null)->setRole($role);
        $u->setPasswordHash(password_hash($password, PASSWORD_DEFAULT));
        $this->repo->save($u);
        redirect(url('admin/users'));
    }
    public function edit($id): void
    {
        $user = $this->repo->find((int)$id);
        if (!$user) { redirect(url('admin/users')); }
        view('admin/users_form', ['title' => 'Edit User', 'user' => $user, 'mode' => 'edit']);
    }
    public function update($id): void
    {
        $user = $this->repo->find((int)$id);
        if (!$user) { redirect(url('admin/users')); }
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $role  = trim($_POST['role'] ?? 'client');
        $password = $_POST['password'] ?? '';
        if ($name === '' || $email === '') {
            $_SESSION['flash_error'] = 'Name and email are required.';
            $user->setName($name)->setEmail($email)->setPhone($phone ?: null)->setRole($role);
            view('admin/users_form', ['title' => 'Edit User', 'user' => $user, 'mode' => 'edit']);
            return;
        }
        $user->setName($name)->setEmail($email)->setPhone($phone ?: null)->setRole($role);
        if ($password !== '') {
            $user->setPasswordHash(password_hash($password, PASSWORD_DEFAULT));
        }
        $this->repo->save($user);
        redirect(url('admin/users'));
    }
    public function destroy($id): void
    {
        $this->repo->delete((int)$id);
        redirect(url('admin/users'));
    }
}
