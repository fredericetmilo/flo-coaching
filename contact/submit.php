<?php
declare(strict_types=1);

function contact_session(): void {
    ini_set('display_errors', '0');
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true, 'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
}

function contact_input(array $data, string $key): string {
    return isset($data[$key]) && is_string($data[$key]) ? trim($data[$key]) : '';
}

function contact_email(string $value): bool {
    return strlen($value) <= 254 && !preg_match('/[\x00-\x20\x7f]/', $value)
        && filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
}

function contact_handle(array $config, array $motifs): array {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        return [[], ['general' => 'Cette action nécessite une soumission du formulaire.']];
    }

    $fields = ['motif', 'nom', 'email', 'telephone', 'message', 'parrain'];
    $limits = ['motif'=>20, 'nom'=>160, 'email'=>254, 'telephone'=>40, 'message'=>5000, 'parrain'=>160];
    $values = $errors = [];
    foreach ($fields as $key) {
        $value = contact_input($_POST, $key);
        if (strlen($value) > $limits[$key] || preg_match('//u', $value) !== 1
            || preg_match($key === 'message' ? '/[\x00-\x08\x0b\x0c\x0e-\x1f\x7f]/' : '/[\x00-\x1f\x7f]/', $value)) {
            $errors[$key] = 'Saisie invalide ou trop longue (limite : ' . $limits[$key] . ' octets).';
            $value = '';
        }
        $values[$key] = $value;
    }

    $token = contact_input($_POST, 'csrf');
    if (empty($_SESSION['contact_csrf']) || !hash_equals($_SESSION['contact_csrf'], $token)) {
        http_response_code(403);
        return [$values, ['general' => 'La session a expiré. Réessayez avec ce formulaire.']];
    }

    if (!isset($motifs[$values['motif']])) $errors['motif'] ??= 'Choisissez un motif.';
    if ($values['nom'] === '') $errors['nom'] ??= 'Indiquez votre nom et votre prénom.';
    if (!contact_email($values['email'])) $errors['email'] ??= 'Indiquez une adresse e-mail valide.';
    if ($values['message'] === '') $errors['message'] ??= 'Écrivez votre message.';
    if ($values['motif'] === 'parrainage') {
        if ($values['parrain'] === '') $errors['parrain'] ??= 'Indiquez le nom et le prénom de votre parrain.';
    } else {
        $values['parrain'] = '';
        unset($errors['parrain']);
    }
    if ($errors) {
        http_response_code(422);
        return [$values, $errors];
    }

    $now = time();
    $attempts = array_values(array_filter($_SESSION['contact_attempts'] ?? [], static fn($t) => $t > $now - 600));
    if (!empty($_POST['site_web']) || count($attempts) >= 5
        || ($attempts && $now - end($attempts) < 10)) {
        http_response_code(429);
        return [$values, ['general' => 'La demande n’a pas été traitée. Patientez avant de réessayer.']];
    }
    $attempts[] = $now;
    $_SESSION['contact_attempts'] = $attempts;

    $mode = $config['mode'];
    if ($mode !== 'simulation') {
        $to = $config['recipient'];
        $from = $config['sender'];
        $sent = false;
        if ($mode === 'production' && $to !== 'contact@exemple.fr' && contact_email($to) && contact_email($from)) {
            $body = "Motif : " . $motifs[$values['motif']] . "\nDate : "
                . (new DateTimeImmutable('now', new DateTimeZone('Europe/Paris')))->format('d/m/Y H:i T')
                . "\nNom : " . $values['nom'] . "\nE-mail : " . $values['email'];
            if ($values['telephone'] !== '') $body .= "\nTéléphone : " . $values['telephone'];
            if ($values['parrain'] !== '') $body .= "\nParrain : " . $values['parrain'];
            $body .= "\n\nMessage :\n" . $values['message'];
            try {
                $sent = @mail($to, 'Coach Flo - Demande de contact', $body, [
                    'From' => $from, 'Reply-To' => $values['email'],
                    'MIME-Version' => '1.0', 'Content-Type' => 'text/plain; charset=UTF-8',
                ]);
            } catch (Throwable $error) {
                $sent = false;
            }
        }
        if (!$sent) {
            http_response_code(503);
            return [$values, ['general' => 'L’envoi est indisponible. Votre demande n’a pas été confirmée. Réessayez plus tard.']];
        }
    }
    $_SESSION['contact_result'] = $mode;
    unset($_SESSION['contact_csrf']);
    header('Location: ./#resultat', true, 303);
    exit;
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}
