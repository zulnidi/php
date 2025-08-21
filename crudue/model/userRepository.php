<?php
require_once( "./ConDB.php");
require_once("../entitys/users.php");

class UserRepository {
    private PDO $pdo;

    public function __construct() {
        $conDB = new ConDB();
        $this->pdo = $conDB->getConnection();
    }

    // CREATE
    public function create(User $user): bool {
        $stmt = $this->pdo->prepare("
            INSERT INTO users (use_email, use_password, use_location, use_language) 
            VALUES (:email, :password, :location, :language)
        ");
        
        return $stmt->execute([
            ':email' => $user->getEmail(),
            ':password' => password_hash($user->getPassword(), PASSWORD_DEFAULT),
            ':location' => $user->getLocation(),
            ':language' => $user->getLanguage()
        ]);
    }

    // READ (Single)
    public function getByEmail(string $email): ?User {
        $stmt = $this->pdo->prepare("
            SELECT * FROM users 
            WHERE use_email = :email
        ");
        $stmt->execute([':email' => $email]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) return null;

        $user = new User();
        $user->setEmail($data['use_email']);
        $user->setPassword($data['use_password']);
        $user->setLocation($data['use_location']);
        $user->setLanguage($data['use_language']);

        return $user;
    }

    // READ (All)
    public function getAll(): array {
        $stmt = $this->pdo->query("
            SELECT use_email, use_location, use_language 
            FROM users
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // UPDATE
    public function update(User $user, string $currentEmail): bool {
        $stmt = $this->pdo->prepare("
            UPDATE users 
            SET use_email = :new_email,
                use_password = :password,
                use_location = :location,
                use_language = :language
            WHERE use_email = :current_email
        ");
        
        return $stmt->execute([
            ':new_email' => $user->getEmail(),
            ':password' => password_hash($user->getPassword(), PASSWORD_DEFAULT),
            ':location' => $user->getLocation(),
            ':language' => $user->getLanguage(),
            ':current_email' => $currentEmail
        ]);
    }

    // DELETE
    public function delete(string $email): bool {
        $stmt = $this->pdo->prepare("
            DELETE FROM users 
            WHERE use_email = :email
        ");
        return $stmt->execute([':email' => $email]);
    }

    // Validación de credenciales
    public function validateCredentials(string $email, string $password): bool {
        $stmt = $this->pdo->prepare("
            SELECT use_password 
            FROM users 
            WHERE use_email = :email
        ");
        $stmt->execute([':email' => $email]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data && password_verify($password, $data['use_password']);
    }
}
?>