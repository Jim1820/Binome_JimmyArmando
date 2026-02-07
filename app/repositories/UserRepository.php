<?php
class UserRepository {
  private $pdo;
  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  public function emailExists($email) {
    $st = $this->pdo->prepare("SELECT 1 FROM users WHERE email=? LIMIT 1");
    $st->execute([(string)$email]);
    return (bool)$st->fetchColumn();
  }

  public function create($nom, $prenom, $email){
    
    $st = $this->pdo->prepare("
      INSERT INTO users(nom, prenom, email)
      VALUES(?,?,?)
    ");
    $st->execute([ (string) $nom, (string) $prenom, (string) $email ]);
    return $this->pdo->lastInsertId();
  }

  /// 
  public function log(string $nom, string $prenom, string $email): string|bool
{
    $st = $this->pdo->prepare(
        "SELECT id,nom,prenom FROM users WHERE email=? LIMIT 1"
    );

    $st->execute([(string) $email]);
    $user = $st->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $this->create($nom, $prenom, $email);
    }

    // if (!password_verify($password, $user['password_hash'])) {
    //     return "Mot de passe incorrect";
    // }
    return true;
}

}
