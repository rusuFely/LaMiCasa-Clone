<?php

// Service - Logica aplicației și validarea datelor.

class UserService
{
    private User $userModel;

    public function __construct(User $userModel)
    {
        $this->userModel = $userModel;
    }

    // Înregistrare
    public function register(string $name, string $email, string $password): int
    {
        $name = trim($name);
        $email = trim($email);

        if (empty($name)) {
            throw new Exception("Introduceți numele.");
        }

        if (!preg_match('/^\p{Lu}/u', $name)) {
            throw new Exception("Numele trebuie să înceapă cu o literă mare.");
        }

        if (empty($email)) {
            throw new Exception("Introduceți adresa de email.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Introduceți o adresă de email validă.");
        }

        if (strlen($email) > 255) {
            throw new Exception("Adresa de email este prea lungă.");
        }

        if ($password === "") {
            throw new Exception("Introduceți parola.");
        }

        if (strlen($password) < 8) {
            throw new Exception("Parola trebuie să conțină minimum 8 caractere.");
        }

        if (preg_match('/^.{1,100}$/us', $name) !== 1) {
            throw new Exception("Numele poate conține maximum 100 de caractere.");
        }

        if ($this->userModel->findByEmail($email)) {
            throw new Exception("Există deja un cont cu această adresă de email.");
        }

        return $this->userModel->create($name, $email, $password);
    }

    // Autentificare
    public function login(string $email, string $password): array
    {
        if (empty($email) || $password === "") {
            throw new Exception("Introduceți adresa de email și parola.");
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['user_password'])) {
            throw new Exception("Adresa de email sau parola este incorectă.");
        }

        return [
            "id" => (int) $user["id"],
            "name" => $user["name"],
            "email" => $user["email"],
            "user_type" => $user["user_type"]
        ];
    }

    // Obținerea utilizatorului după ID
    public function getById(int $id): array
    {
        $user = $this->userModel->findById($id);

        if (!$user) {
            throw new Exception("Utilizatorul nu a fost găsit.");
        }

        return $user;
    }
}
