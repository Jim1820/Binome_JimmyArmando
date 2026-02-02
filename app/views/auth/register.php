<?php
function e($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function cls_invalid($errors, $field){ return ($errors[$field] ?? '') !== '' ? 'is-invalid' : ''; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription</title>
  <link rel="stylesheet" href="/flight-mvc-validation-skeleton/public/css/bootstrap.min.css">
  <?php include __DIR__ . '/../partials/head-assets.php'; ?> 
</head>
<body class="bg-light">

<div class="row g-4 mb-5" style="margin-top: 150px; margin-left: 50px; margin-right: 50px;">
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        Inscription utilisateur
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($success)): ?>
                                    <div class="alert alert-success">
                                        Inscription réussie ✅
                                    </div>
                                      <?php redirectWithDelay('/home', 3); ?>
                                   <?php endif; ?>
                                    <form x-data="contactForm()" method="post" action="/register" novalidate>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="form-group floating-label">
                                                    <input type="text" class="form-control <?= cls_invalid($errors,'nom') ?>" value="<?= e($values['nom'] ?? '') ?>" name="nom" >
                                                    <label class="form-label">Nom</label>
                                                    <div class="invalid-feedback" id="nomError"><?= e($errors['nom'] ?? '') ?></div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group floating-label">
                                                    <input type="text" class="form-control <?= cls_invalid($errors,'prenom') ?>" value="<?= e($values['prenom'] ?? '') ?>" name="prenom" >
                                                    <label class="form-label">Prenom</label>
                                                    <div class="invalid-feedback" id="prenomError"><?= e($errors['prenom'] ?? '') ?></div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group floating-label">
                                                    <input type="email" class="form-control <?= cls_invalid($errors,'email') ?>" value="<?= e($values['email'] ?? '') ?>" name="email">
                                                    <label class="form-label">Email Address</label>
                                                    <div class="invalid-feedback" id="emailError"><?= e($errors['email'] ?? '') ?></div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group floating-label">
                                                    <input type="password" class="form-control <?= cls_invalid($errors,'password') ?>" name="password" >
                                                    <label class="form-label">Mot de Passe</label>
                                                    <div class="invalid-feedback" id="passwordError" <?= e($errors['password'] ?? '') ?>></div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group floating-label">
                                                    <input type="text" class="form-control <?= cls_invalid($errors,'confirm_password') ?>" name="confirm_password" >
                                                    <label class="form-label">Confirmation</label>
                                                    <div class="invalid-feedback" id="confirmPasswordError"><?= e($errors['confirm_password'] ?? '') ?></div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group floating-label">
                                                    <input type="text" class="form-control <?= cls_invalid($errors,'telephone') ?>" value="<?= e($values['telephone'] ?? '') ?>" name="telephone" >
                                                    <label class="form-label">Telephone</label>
                                                    <div class="invalid-feedback" id="telephoneError"><?= e($errors['telephone'] ?? '') ?></div>
                                                </div>
                                    </div>
                            
                                        </div>
                                        <button class="btn btn-primary w-100" type="submit">S'inscrire</button>
                                    </form>
                                    <script src="/flight-mvc-validation-skeleton/public/js/validation-ajax.js" defer></script>
                                </div>
                            </div>
                             
                        </div>

                        <div class="col-lg-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6 class="card-title">Contact Information</h6>
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="bi bi-geo-alt text-primary me-3"></i>
                                        <div>
                                            <strong>Address</strong><br>
                                            <small class="text-muted">123 Business St, Suite 100<br>City, State 12345</small>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="bi bi-telephone text-primary me-3"></i>
                                        <div>
                                            <strong>Phone</strong><br>
                                            <small class="text-muted">+1 (555) 123-4567</small>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-envelope text-primary me-3"></i>
                                        <div>
                                            <strong>Email</strong><br>
                                            <small class="text-muted">support@company.com</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

<!-- <div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header text-center"><h4>Inscription utilisateur</h4></div>
        <div class="card-body">

          <?php if (!empty($success)): ?>
            <div class="alert alert-success">Inscription réussie ✅</div>
          <?php endif; ?>

          <form id="registerForm" method="post" action="/register" novalidate>
            <div id="formStatus" class="alert d-none"></div>

            <div class="mb-3">
              <label for="nom" class="form-label">Nom</label>
              <input id="nom" name="nom" class="form-control <?= cls_invalid($errors,'nom') ?>" value="<?= e($values['nom'] ?? '') ?>">
              <div class="invalid-feedback" id="nomError"><?= e($errors['nom'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="prenom" class="form-label">Prénom</label>
              <input id="prenom" name="prenom" class="form-control <?= cls_invalid($errors,'prenom') ?>" value="<?= e($values['prenom'] ?? '') ?>">
              <div class="invalid-feedback" id="prenomError"><?= e($errors['prenom'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input id="email" name="email" class="form-control <?= cls_invalid($errors,'email') ?>" value="<?= e($values['email'] ?? '') ?>">
              <div class="invalid-feedback" id="emailError"><?= e($errors['email'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Mot de passe</label>
              <input id="password" name="password" type="password" class="form-control <?= cls_invalid($errors,'password') ?>">
              <div class="invalid-feedback" id="passwordError"><?= e($errors['password'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="confirm_password" class="form-label">Confirmation</label>
              <input id="confirm_password" name="confirm_password" type="password" class="form-control <?= cls_invalid($errors,'confirm_password') ?>">
              <div class="invalid-feedback" id="confirmPasswordError"><?= e($errors['confirm_password'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="telephone" class="form-label">Téléphone</label>
              <input id="telephone" name="telephone" class="form-control <?= cls_invalid($errors,'telephone') ?>" value="<?= e($values['telephone'] ?? '') ?>">
              <div class="invalid-feedback" id="telephoneError"><?= e($errors['telephone'] ?? '') ?></div>
            </div>

            <button class="btn btn-primary w-100" type="submit">S'inscrire</button>
          </form>

          <script src="/flight-mvc-validation-skeleton/public/js/validation-ajax.js" defer></script>
        </div>
      </div>
    </div>
  </div>
</div> -->
<?php include __DIR__ . '/../partials/scripts.php'; ?>
</body>
</html>
