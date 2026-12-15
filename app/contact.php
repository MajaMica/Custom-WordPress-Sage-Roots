<?php

namespace App;

add_action('wp_ajax_oaza_contact', __NAMESPACE__ . '\\handleContact');
add_action('wp_ajax_nopriv_oaza_contact', __NAMESPACE__ . '\\handleContact');

function handleContact(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        wp_send_json_error(['message' => 'Nedozvoljen zahtev.'], 405);
    }

    if (! check_ajax_referer('oaza_contact', 'nonce', false)) {
        wp_send_json_error([
            'message' => 'Sesija je istekla. Osvežite stranicu i pokušajte ponovo.',
        ], 403);
    }

    $fields = ['name', 'email', 'date', 'phone', 'message', 'website'];
    $data = [];

    foreach ($fields as $field) {
        $value = $_POST[$field] ?? '';

        if (! is_string($value)) {
            wp_send_json_error(['message' => 'Neispravni podaci.'], 422);
        }

        $data[$field] = trim(wp_unslash($value));
    }

    if ($data['website'] !== '') {
        wp_send_json_error(['message' => 'Zahtev nije prihvaćen.'], 422);
    }

    $name = sanitize_text_field($data['name']);
    $email = sanitize_email($data['email']);
    $date = sanitize_text_field($data['date']);
    $phone = sanitize_text_field($data['phone']);
    $message = sanitize_textarea_field($data['message']);

    if (
        $name === '' ||
        mb_strlen($name) > 120 ||
        ! is_email($data['email']) ||
        ! is_email($email) ||
        mb_strlen($email) > 254 ||
        mb_strlen($phone) > 40 ||
        mb_strlen($message) > 3000
    ) {
        wp_send_json_error([
            'message' => 'Proverite unete podatke i pokušajte ponovo.',
        ], 422);
    }

    if ($date !== '') {
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        if (! $parsed || $parsed->format('Y-m-d') !== $date) {
            wp_send_json_error(['message' => 'Datum nije ispravan.'], 422);
        }
    }

    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $key = 'oaza_contact_' . hash_hmac('sha256', $ip, wp_salt('nonce'));

    $attempts = (int) get_transient($key);

    if ($attempts >= 5) {
        wp_send_json_error([
            'message' => 'Previše zahteva. Pokušajte ponovo kasnije.',
        ], 429);
    }

    set_transient($key, $attempts + 1, 15 * MINUTE_IN_SECONDS);

    $body = implode("\n", [
        'Novi upit sa sajta Lipovačka Oaza',
        '',
        'Ime i prezime: ' . $name,
        'Email: ' . $email,
        'Telefon: ' . ($phone ?: 'Nije naveden'),
        'Datum: ' . ($date ?: 'Nije naveden'),
        '',
        'Poruka:',
        $message ?: 'Nije navedena',
    ]);

    $sent = wp_mail(
        'lipovackaoaza@gmail.com',
        'Lipovačka Oaza — novi upit',
        $body,
        [
            'Content-Type: text/plain; charset=UTF-8',
            'Reply-To: ' . $email,
        ]
    );

    if (! $sent) {
        wp_send_json_error([
            'message' => 'Slanje trenutno nije moguće. Pokušajte ponovo ili nas kontaktirajte telefonom.',
        ], 500);
    }

    wp_send_json_success([
        'message' => 'Hvala vam! Vaš upit je uspešno poslat.',
    ]);
}
