<?php

require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/form-security.php';

$pageTitle = 'Contact | Premier Auto Motors';
$activePage = 'contact';
$escape = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$errors = array();
$values = array(
    'name' => '',
    'email' => '',
    'phone' => '',
    'subject' => '',
    'message' => '',
);
$successMessage = public_form_take_flash('contact');
$readPost = function ($name) {
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim($_POST[$name]) : '';
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($_GET['subject']) && is_string($_GET['subject'])) {
    $subject = trim($_GET['subject']);
    if (strlen($subject) <= 150) {
        $values['subject'] = $subject;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $name => $unusedValue) {
        $values[$name] = $readPost($name);
    }

    if (isset($_POST['phone']) && !is_string($_POST['phone'])) {
        $errors[] = 'Enter a valid phone number.';
    }

    if (!public_form_verify_csrf_token('contact')) {
        http_response_code(400);
        $errors[] = 'The form expired. Reload the page and try again.';
    }

    if ($values['name'] === '' || strlen($values['name']) > 120) {
        $errors[] = 'Full name is required and must be 120 characters or fewer.';
    }

    if (strlen($values['email']) > 120 || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address (maximum 120 characters).';
    }

    if ($values['phone'] !== '' && (strlen($values['phone']) > 30 || !preg_match('/^[0-9+(). -]+$/D', $values['phone']))) {
        $errors[] = 'Phone number must be 30 characters or fewer and contain only phone number characters.';
    }

    if ($values['subject'] === '' || strlen($values['subject']) > 150) {
        $errors[] = 'Subject is required and must be 150 characters or fewer.';
    }

    if ($values['message'] === '' || strlen($values['message']) > 5000) {
        $errors[] = 'Message is required and must be 5,000 characters or fewer.';
    }

    if (!$errors) {
        $statement = $pdo->prepare(
            'INSERT INTO messages (name, email, phone, subject, message)
            VALUES (:name, :email, :phone, :subject, :message)'
        );
        $statement->execute(array(
            ':name' => $values['name'],
            ':email' => $values['email'],
            ':phone' => $values['phone'] === '' ? null : $values['phone'],
            ':subject' => $values['subject'],
            ':message' => $values['message'],
        ));

        public_form_set_flash('contact', 'Thank you. Your message has been sent to the showroom.');
        header('Location: contact.php');
        exit;
    }
}

$csrfToken = public_form_csrf_token('contact');
include __DIR__ . '/includes/header.php';
?>

<main class="public-form-page">
    <section class="page-top">
        <div class="container">
            <nav class="page-breadcrumb" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Contact</span>
            </nav>
            <p class="eyebrow"><span></span> We’re here to help</p>
            <h1>Contact the <span>Showroom</span></h1>
            <p class="page-top-copy">Ask us about a vehicle, our services, or planning your next visit.</p>
        </div>
    </section>

    <div class="container public-form-content">
        <div class="public-form-layout">
            <aside class="public-form-note">
                <p class="eyebrow"><span></span> Get in touch</p>
                <h2>Let’s find the right car for you.</h2>
                <p>Send a message and our showroom team will be happy to help with vehicle details and your next steps.</p>
                <a class="public-contact-phone" href="tel:+21673456780">+216 73 456 780</a>
                <p class="public-form-note-help">Your message is saved for the showroom team to review.</p>
            </aside>

            <section class="public-form-card" aria-label="Contact form">
                <?php if ($successMessage !== ''): ?>
                    <div class="public-form-feedback public-form-success" role="status"><?= $escape($successMessage) ?></div>
                <?php endif; ?>

                <?php if ($errors): ?>
                    <div class="public-form-feedback public-form-errors" role="alert">
                        <strong>Please review your message:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= $escape($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form class="public-form" action="contact.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                    <div class="public-form-grid">
                        <label class="public-form-field">
                            <span>Full Name *</span>
                            <input type="text" name="name" required maxlength="120" autocomplete="name" value="<?= $escape($values['name']) ?>">
                        </label>
                        <label class="public-form-field">
                            <span>Email *</span>
                            <input type="email" name="email" required maxlength="120" autocomplete="email" value="<?= $escape($values['email']) ?>">
                        </label>
                        <label class="public-form-field">
                            <span>Phone</span>
                            <input type="tel" name="phone" maxlength="30" autocomplete="tel" value="<?= $escape($values['phone']) ?>">
                        </label>
                        <label class="public-form-field">
                            <span>Subject *</span>
                            <input type="text" name="subject" required maxlength="150" value="<?= $escape($values['subject']) ?>">
                        </label>
                        <label class="public-form-field public-form-field-wide">
                            <span>Message *</span>
                            <textarea name="message" rows="6" required maxlength="5000"><?= $escape($values['message']) ?></textarea>
                        </label>
                    </div>
                    <div class="public-form-actions">
                        <button class="button button-primary" type="submit">Send Message</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
