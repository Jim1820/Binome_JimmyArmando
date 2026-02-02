<?php
class AuthController
{

  public static function showRegister(int $t)
  {
    if ($t == 1) {
      Flight::render('auth/register', [
        'values' => ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''],
        'errors' => ['nom' => '', 'prenom' => '', 'email' => '', 'password' => '', 'confirm_password' => '', 'telephone' => ''],
        'success' => false
      ]);
    } else {
      Flight::render('auth/login', [
        'values' => ['nom' => '', 'prenom' => '', 'password' => ''],
        'errors' => ['prenom' => '', 'email' => '', 'password' => ''],
      ]);
    }
  }

  public static function validateRegisterAjax(int $type)
  {
    header('Content-Type: application/json; charset=utf-8');

    try {
      $pdo = Flight::db();
      $repo = new UserRepository($pdo);

      $req = Flight::request();

      $input = [
        'nom' => $req->data->nom,
        'prenom' => $req->data->prenom,
        'email' => $req->data->email,
        'password' => $req->data->password,
        'confirm_password' => $req->data->confirm_password,
        'telephone' => $req->data->telephone,
      ];

      $res = Validator::validateRegister($type, $input, $repo);

      Flight::json([
        'ok' => $res['ok'],
        'errors' => $res['errors'],
        'values' => $res['values'],
      ]);
    } catch (Throwable $e) {
      http_response_code(500);
      Flight::json([
        'ok' => false,
        'errors' => ['_global' => 'Erreur serveur lors de la validation.'],
        'values' => []
      ]);
    }
  }

  public static function postRegister(int $type)
  {
    $pdo = Flight::db();
    $repo = new UserRepository($pdo);
    $svc = new UserService($repo);

    $req = Flight::request();

    $input = [
      'nom' => $req->data->nom,
      'prenom' => $req->data->prenom,
      'email' => $req->data->email,
      'password' => $req->data->password,
      'confirm_password' => $req->data->confirm_password,
      'telephone' => $req->data->telephone,
    ];

    $res = Validator::validateRegister($type, $input, $repo);

    if ($res['ok']) {
      if ($type === 1) {
        $svc->register($res['values'], (string) $input['password']);
        // Stockage session AVANT render
        $_SESSION['user'] = [
          'prenom' => $res['user'],
          'email' => $res['email'] ?? null
        ];

        // Sécurité
        session_regenerate_id(true);

        // Render de la page register avec message succès
        Flight::render('pages/register', [
          'values' => [
            'nom' => '',
            'prenom' => '',
            'email' => '',
            'telephone' => ''
          ],
          'errors' => [
            'nom' => '',
            'prenom' => '',
            'email' => '',
            'password' => '',
            'confirm_password' => '',
            'telephone' => ''
          ],
          'success' => true
        ]);

        return;
      } 
      else if ($type === 2) {
        $svc->check_log($res['values'], (string) $input['password']);
        $_SESSION['user'] = [
          'prenom' => $res['user'],
          'email' => $res['email'] ?? null
        ];
        // Sécurité recommandée
        session_regenerate_id(true);

        // 🔁 Redirection vers /home
        Flight::redirect('/home');
        exit;
      }

    } else {
      if ($type === 1) {
        Flight::render('auth/register', [
          'values' => $res['values'],
          'errors' => $res['errors'],
          'success' => false
        ]);
        return;
      } else if ($type === 2) {
        Flight::render('auth/login', [
          'values' => $res['values'],
          'errors' => $res['errors'],
          'success' => false
        ]);
        return;
      }
    }
  }
}
