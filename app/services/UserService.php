<?php
class UserService
{
  private $repo;
  public function __construct(UserRepository $repo)
  {
    $this->repo = $repo;
  }

  public function register(array $values)
  {
    // $hash = password_hash((string) $plainPassword, PASSWORD_DEFAULT);
    return $this->repo->create(
      $values['nom'],
      $values['prenom'],
      $values['email']
    );
  }
  public function check_log(array $values)
  {
    // $hash = password_hash((string) $plainPassword, PASSWORD_DEFAULT);
    return $this->repo->log($values['nom'],$values['prenom'], $values['email']);
  }
}
