<?php

require_once("../model/ConDB.php");
class User {
    private string $email;
    private string $password;
    private string $location;
    private string $language;

    // Getters
    public function getEmail(): string {
        return $this->email;
    }

    public function getPassword(): string {
        return $this->password;
    }

    public function getLocation(): string {
        return $this->location;
    }

    public function getLanguage(): string {
        return $this->language;
    }

    // Setters con validación
    public function setEmail(string $email): void {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Formato de email inválido");
        }
        $this->email = $email;
    }

    public function setPassword(string $password): void {
        if (strlen($password) < 8) {
            throw new InvalidArgumentException("La contraseña debe tener al menos 8 caracteres");
        }
        $this->password = $password;
    }

    public function setLocation(string $location): void {
        $this->location = htmlspecialchars($location);
    }

    public function setLanguage(string $language): void {
        $validLanguages = ['es', 'ind', 'pict'];
        if (!in_array($language, $validLanguages)) {
            throw new InvalidArgumentException("Idioma no soportado");
        }
        $this->language = $language;
    }
}
?>