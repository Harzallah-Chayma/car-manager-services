<?php
namespace Controller\Client;

use App\Auth;
use Model\Entity\User;
use Model\Repository\UserRepository;

final class AuthController
{
    private UserRepository $repo;
    public function __construct() { $this->repo = new UserRepository(); }

    public function login(): void {
        $next = $_GET['next'] ?? url('client');
        view('client/login', ['next' => $next]);
    }
    public function doLogin(): void {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $next = $_POST['next'] ?? url('client');
        $user = $this->repo->findByEmail($email);
        if (!$user || !password_verify($password, $user->passwordHash())) {
            view('client/login', ['email'=>$email,'next'=>$next,'error'=>'Invalid email or password']); return;
        }
        Auth::login(['id'=>$user->id(),'name'=>$user->name(),'email'=>$user->email(),'role'=>$user->role()]);
        if ($user->role()==='admin') redirect(url('admin'));
        elseif ($user->role()==='staff') redirect(url('admin')); else redirect($next ?: url('client'));
    }
    public function register(): void { view('client/register'); }
    public function doRegister(): void {
        $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? ''); $password = $_POST['password'] ?? '';
        if ($name===''||$email===''||$password==='') { view('client/register',['error'=>'All fields are required.','name'=>$name,'email'=>$email]); return; }
        if ($this->repo->findByEmail($email)) { view('client/register',['error'=>'Email already registered.','name'=>$name,'email'=>$email]); return; }
        $u = (new User())->setName($name)->setEmail($email)->setPasswordHash(password_hash($password, PASSWORD_DEFAULT))->setRole('client');
        $id = $this->repo->save($u); $u->setId($id);
        Auth::login(['id'=>$u->id(),'name'=>$u->name(),'email'=>$u->email(),'role'=>$u->role()]); redirect(url('client'));
    }
    public function logout(): void { Auth::logout(); redirect(url('client')); }
}
