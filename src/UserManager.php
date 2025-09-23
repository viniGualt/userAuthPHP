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

    private function findUser(string $field, string | int $value): ?User
    {
        foreach ($this->userList as $user) {
            if ($field === "email" && $user->getEmail() === $value) {
                return $user;
            }
            if ($field === "id" && $user->getId() === $value) {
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

        if ($this->findUser('email',$email)) {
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
        $user = $this->findUser('email', $email);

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

        $user = $this->findUser('id', $id);
        if (!$user) {
            return "Usuário não encontrado";
        }

        $user->setPassword(password_hash($newPassword, PASSWORD_DEFAULT));
        return "Senha alterada com sucesso";
    }

    public function listUsers(): string
    {
        if (empty($this->userList)) {
            return "Nenhum usuário encontrado";
        }

        $users = "";

        foreach ($this->userList as $user) {
            $users .= "<p>" . "ID: " . $user->getId() .
                " | Nome: " . $user->getName() .
                " | Email: " . $user->getEmail() . "</p>";
        }

        return $users;
    }

    public function deleteUser(int $id): string
    {
        foreach ($this->userList as $index => $user) {
            if ($user->getId() === $id) {
                unset($this->userList[$index]);
                return "Usuário removido com sucesso";
            }
        }
        return "Usuário não encontrado";
    }
}