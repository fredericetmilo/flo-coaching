<?php
declare(strict_types=1);
ini_set('display_errors', '0');
require __DIR__ . '/submit.php';
contact_session();
$config = require __DIR__ . '/config.php';
$motifs = [
    'bilan' => 'Réserver un bilan offert',
    'information' => 'Demander des renseignements',
    'parrainage' => 'Profiter du parrainage',
];
$labels = [
    'motif'=>'Motif', 'nom'=>'Nom et prénom', 'email'=>'Adresse e-mail',
    'telephone'=>'Téléphone', 'message'=>'Message',
    'parrain'=>'Nom et prénom de la personne qui vous recommande Florence',
];
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$values = $errors = [];
$result = null;
if ($method === 'POST' || !in_array($method, ['GET', 'HEAD'], true)) {
    [$values, $errors] = contact_handle($config, $motifs);
} else {
    $motif = contact_input($_GET, 'motif');
    if (isset($motifs[$motif])) $values['motif'] = $motif;
    $result = $_SESSION['contact_result'] ?? null;
    unset($_SESSION['contact_result']);
}
$_SESSION['contact_csrf'] ??= bin2hex(random_bytes(32));
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function error_attrs(string $field, array $errors, string $hint = ''): string {
    $ids = trim($hint . (isset($errors[$field]) ? ' erreur-' . $field : ''));
    return ($ids !== '' ? ' aria-describedby="' . e($ids) . '"' : '')
        . (isset($errors[$field]) ? ' aria-invalid="true"' : '');
}
function field_error(string $field, array $errors): void {
    if (isset($errors[$field])) echo '<p class="contact-error" id="erreur-' . e($field) . '">' . e($errors[$field]) . '</p>';
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Contact | Coach Flo</title>
  <link rel="stylesheet" href="../assets/styles.css">
  <link rel="stylesheet" href="contact.css">
  <script src="contact.js" defer></script>
  <link rel="stylesheet" href="../assets/footer.css">
  <link rel="stylesheet" href="../assets/sap.css">
  <script src="../assets/back-to-top.js" defer></script>
  <link rel="stylesheet" href="../assets/navigation.css">
  <link rel="stylesheet" href="../assets/motion.css">
  <script src="../assets/motion.js" defer></script>
</head>
<body>
  <a class="skip-link" href="#contenu">Aller au contenu</a>
  <header class="site-header" id="haut-de-page" tabindex="-1">
    <div class="container header-inner">
      <a class="wordmark" href="../#accueil" aria-label="Coach Flo, accueil">coach <span>flo</span></a>
      <button class="menu-toggle" type="button" aria-controls="navigation" aria-expanded="false" hidden>
        <span class="menu-label">Menu</span>
        <span class="menu-icon" aria-hidden="true"><span></span><span></span></span>
      </button>
      <nav id="navigation" class="navigation" aria-label="Navigation principale">
        <a href="../#accueil">Accueil</a>
        <a href="../#coaching">Coaching sportif</a>
        <a href="../#florence">À propos</a>
        <a href="../accompagnements/">Bien-être</a>
        <a href="../#temoignages">Témoignages</a>
        <a class="button button-small" aria-current="page" href="./">Contact</a>
      </nav>
    </div>
  </header>
  <main id="contenu" class="contact-page" tabindex="-1">
    <div class="container contact-page-layout">
      <div class="contact-page-intro">
        <p class="eyebrow">Contact</p>
        <h1>Parlons de votre projet.</h1>
        <p>Vous souhaitez commencer un accompagnement, poser une question ou profiter du programme de parrainage ?</p>
        <p>Expliquez votre demande à Florence. Elle pourra revenir vers vous pour échanger sur vos besoins.</p>
      </div>
      <div class="contact-card">
        <?php if ($result !== null): ?>
          <div id="resultat" tabindex="-1" role="status" class="contact-feedback">
            <h2><?= $result === 'simulation' ? 'Simulation réussie' : 'Votre demande a bien été envoyée.' ?></h2>
            <p><?= $result === 'simulation' ? 'Le formulaire a été validé. Aucun e-mail n’a été envoyé.' : 'Florence reviendra vers vous dès que possible.' ?></p>
          </div>
        <?php endif; ?>
        <h2 id="formulaire">Votre demande</h2>
        <?php if ($config['mode'] === 'simulation'): ?>
          <p class="contact-help">Mode simulation : aucun e-mail ne sera envoyé. Utilisez des données fictives.</p>
        <?php endif; ?>
        <?php if ($errors): ?>
          <div class="contact-feedback contact-error" id="resultat" tabindex="-1" role="alert">
            <h3>Votre demande n’a pas été envoyée.</h3>
            <?php if (isset($errors['general'])): ?><p><?= e($errors['general']) ?></p><?php endif; ?>
            <?php if (array_diff_key($errors, ['general'=>true])): ?>
              <ul>
                <?php foreach ($errors as $key => $error): if ($key === 'general') continue; ?>
                  <li><a href="#<?= e($key) ?>"><?= e($labels[$key]) ?> : <?= e($error) ?></a></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
        <?php endif; ?>
        <p class="contact-help">Tous les champs sont obligatoires, sauf le téléphone. Le nom du parrain est requis uniquement pour le parrainage.</p>
        <form method="post" action="./#resultat" aria-labelledby="formulaire">
          <input type="hidden" name="csrf" value="<?= e($_SESSION['contact_csrf']) ?>">
          <div hidden><label for="site_web">Laisser vide</label><input id="site_web" name="site_web" type="text" tabindex="-1" autocomplete="off"></div>
          <div class="contact-field">
            <label for="motif">Motif</label>
            <select name="motif" id="motif" required<?= error_attrs('motif', $errors) ?>>
              <option value="">Choisissez un motif</option>
              <?php foreach ($motifs as $key => $label): ?>
                <option value="<?= e($key) ?>"<?= ($values['motif'] ?? '') === $key ? ' selected' : '' ?>><?= e($label) ?></option>
              <?php endforeach; ?>
            </select>
            <?php field_error('motif', $errors); ?>
          </div>
          <div class="contact-field" id="champ-parrain">
            <label for="parrain"><?= e($labels['parrain']) ?></label>
            <p class="contact-help" id="parrain-aide">Uniquement pour le parrainage. La personne recommandée remplit elle-même ce formulaire, sans indiquer les coordonnées de son parrain.</p>
            <input id="parrain" name="parrain" maxlength="160" value="<?= e($values['parrain'] ?? '') ?>"<?= error_attrs('parrain', $errors, 'parrain-aide') ?>>
            <?php field_error('parrain', $errors); ?>
          </div>
          <?php foreach ([
              'nom'=>['text','name',160,true],
              'email'=>['email','email',254,true],
              'telephone'=>['tel','tel',40,false],
          ] as $key => [$type,$auto,$max,$required]): ?>
            <div class="contact-field">
              <label for="<?= $key ?>"><?= e($labels[$key]) ?><?= $required ? '' : ' (facultatif)' ?></label>
              <input type="<?= $type ?>" id="<?= $key ?>" name="<?= $key ?>" autocomplete="<?= $auto ?>" maxlength="<?= $max ?>" value="<?= e($values[$key] ?? '') ?>"<?= $required ? ' required' : '' ?><?= error_attrs($key, $errors) ?>>
              <?php field_error($key, $errors); ?>
            </div>
          <?php endforeach; ?>
          <div class="contact-field">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" maxlength="5000" required<?= error_attrs('message', $errors) ?>><?= e($values['message'] ?? '') ?></textarea>
            <?php field_error('message', $errors); ?>
          </div>
          <p class="contact-help">Florence reçoit les informations saisies pour traiter votre demande et vous répondre. Pour exercer vos droits concernant vos données, contactez Florence en précisant l’objet de votre demande.</p>
          <?php if ($config['privacy_url'] !== ''): ?>
            <p class="contact-help"><a href="<?= e($config['privacy_url']) ?>">Informations de confidentialité</a></p>
          <?php else: ?>
            <p class="contact-help">La notice de confidentialité et le contact dédié aux droits seront précisés avant la mise en ligne.</p>
          <?php endif; ?>
          <button class="button" type="submit"><?= $config['mode'] === 'simulation' ? 'Tester ma demande' : 'Envoyer ma demande' ?></button>
        </form>
      </div>
    </div>
  </main>
  <footer class="site-footer">
    <div class="container site-footer-grid">
      <div>
        <h2>Coach Flo</h2>
        <p>Coaching sportif et Sport-Santé à Lyon et dans l'Ouest lyonnais. Un accompagnement adapté à vos besoins et à votre rythme.</p>
            <div class="footer-sap-visuals">
              <img src="../assets/images/services-a-la-personne.webp" width="300" height="222" loading="lazy" decoding="async" alt="Services à la personne.">
              <img src="../assets/images/avance-immediate-urssaf.webp" width="930" height="460" loading="lazy" decoding="async" alt="Urssaf : mon crédit d’impôt pour les services à la personne. Renseignez-vous sur l’Avance immédiate de crédit d’impôt.">
            </div>
      <p class="footer-sap-note">Services à la personne — Déclaration de la coopérative : SAP943371484.</p>
      </div>
      <nav aria-label="Navigation de pied de page">
        <h2>Navigation</h2>
        <ul>
          <li><a href="../#accueil">Accueil</a></li>
          <li><a href="../#coaching">Coaching sportif</a></li>
          <li><a href="../#florence">À propos</a></li>
          <li><a href="../accompagnements/">Bien-être</a></li>
          <li><a href="../#temoignages">Témoignages</a></li>
          <li><a href="./">Contact</a></li>
        </ul>
      </nav>
      <div>
        <h2>Informations pratiques</h2>
        <p>Lyon et l'Ouest lyonnais.</p>
        <ul>
          <li><a href="./">Contacter Florence</a></li>
          <li><a href="https://www.coachflo-sportsante.fr/mentions-legales/">Mentions légales</a></li>
          <!-- Emplacement de la future politique de confidentialité. -->
        </ul>
      </div>
    </div>
    <p class="container site-footer-copyright">© 2026 Coach Flo. Tous droits réservés.</p>
  </footer>
  <a class="back-to-top" href="#haut-de-page" aria-label="Retour en haut de page" hidden><span aria-hidden="true">↑</span></a>
</body>
</html>
