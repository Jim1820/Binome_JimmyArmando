<?php
class UserRepository {
  private $pdo;
  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  public function emailExists($email) {
    $st = $this->pdo->prepare("SELECT 1 FROM users WHERE email=? LIMIT 1");
    $st->execute([(string)$email]);
    return (bool)$st->fetchColumn();
  }

  public function create($nom, $prenom, $email, $hash, $telephone){
    $st = $this->pdo->prepare("
      INSERT INTO users(nom, prenom, email, password_hash, telephone)
      VALUES(?,?,?,?,?)
    ");
    $st->execute([(string)$nom, (string)$prenom, (string)$email, (string)$hash, (string)$telephone]);
    return $this->pdo->lastInsertId();
  }
  public function log(string $prenom, string $email, string $password): string|bool
{
    $st = $this->pdo->prepare(
        "SELECT password_hash FROM users WHERE prenom = ? AND email = ? LIMIT 1"
    );

    $st->execute([$prenom, $email]);
    $user = $st->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        return "Utilisateur introuvable";
    }

    if (!password_verify($password, $user['password_hash'])) {
        return "Mot de passe incorrect";
    }

    return true;
}

}
