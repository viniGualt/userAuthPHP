<?php

require_once("./src/User.php");
require_once("./src/Validator.php");

class UserManager
{
    private array $userList = [];

    public function __construct()
    {
        $this->userList[] = new User(1, "João Silva", "joao@unimar.br", password_hash("Senha123", PASSWORD_DEFAULT));
        $this->userList[] = new User(2, "José Bezerra", "jose@unimar.br", password_hash("123Senha", PASSWORD_DEFAULT));
        $this->userList[] = new User(3, "Jonas Carlos", "jonas@unimar.br", password_hash("Unimar2025", PASSWORD_DEFAULT));
    }

    private function findUserByEmail(string $email): ?User
    {
        foreach ($this->userList as $user) {
            if ($user->getEmail() === $email) {
                return $user;
            }
        }
        return null;
    }

    private function findUserById(int $id): ?User
    {
        foreach ($this->userList as $user) {
            if ($user->getId() === $id) {
                return $user;
            }
        }
        return null;
    }

    public function createUser(string $name, string $email, string $password): string
    {
        $emailValidation = Validator::validateEmail($email);
        if ($emailValidation !== "success") {
            return $emailValidation;
        }

        if ($this->findUserByEmail($email)) {
            return "E-mail já está em uso";
        }

        $passwordValidation = Validator::validatePassword($password);
        if ($passwordValidation !== "success") {
            return $passwordValidation;
        }

        $id = count($this->userList) + 1;
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $this->userList[] = new User($id, $name, $email, $hashedPassword);

        return "Usuário cadastrado com sucesso";
    }

    public function login(string $email, string $password): string
    {
        $user = $this->findUserByEmail($email);

        if ($user && password_verify($password, $user->getPassword())) {
            return "Login realizado com sucesso. Bem-vindo, " . $user->getName();
        }

        return "E-mail ou senha inválidos";
    }

    public function resetPassword(int $id, string $newPassword): string
    {
        $passwordValidation = Validator::validatePassword($newPassword);
        if ($passwordValidation !== "success") {
            return $passwordValidation;
        }

        $user = $this->findUserById($id);
        if (!$user) {
            return "Usuário não encontrado";
        }

        $user->setPassword(password_hash($newPassword, PASSWORD_DEFAULT));
        return "Senha alterada com sucesso";
    }
}