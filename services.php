<?php

$pageTitle = 'Showroom Services | Premier Auto Motors';
$activePage = 'services';
include __DIR__ . '/includes/header.php';
?>

<main class="information-page">
    <section class="page-top">
        <div class="container">
            <nav class="page-breadcrumb" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Services</span>
            </nav>
            <p class="eyebrow"><span></span> Here for your journey</p>
            <h1>Showroom <span>Services</span></h1>
            <p class="page-top-copy">Get support with finding, evaluating, and enjoying your next vehicle.</p>
        </div>
    </section>

    <div class="container info-page-content">
        <div class="section-heading info-section-heading">
            <div>
                <p class="eyebrow"><span></span> How we can help</p>
                <h2>Support at every <span>step</span></h2>
            </div>
            <p>Talk with our team about what you need, and we’ll help you understand the available next steps.</p>
        </div>

        <div class="info-card-grid">
            <article class="info-card service-card">
                <span class="info-card-icon" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="m4 20 2-7h20l2 7v7h-3v-3H7v3H4v-7ZM7 19h18M10 13l1.5-4h9l1.5 4M9 16h.01M23 16h.01"/></svg></span>
                <h3>Car Selling</h3>
                <p>Explore vehicles listed by the showroom and ask our team for details about a car that interests you.</p>
            </article>
            <article class="info-card service-card">
                <span class="info-card-icon" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M5 8h22M5 16h22M5 24h22M10 5v6M21 13v6M14 21v6"/></svg></span>
                <h3>Car Buying</h3>
                <p>Tell us what you are looking for and browse the available inventory to find a suitable match.</p>
            </article>
            <article class="info-card service-card">
                <span class="info-card-icon" aria-hidden="true"><svg viewBox="0 0 32 32"><circle cx="16" cy="16" r="12"/><path d="m13 10 9 6-9 6v-12Z"/></svg></span>
                <h3>Test Drive</h3>
                <p>Request a time to experience an available vehicle. The showroom will contact you to confirm.</p>
            </article>
            <article class="info-card service-card">
                <span class="info-card-icon" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M16 3 27 7v8c0 7-4.7 11.6-11 14-6.3-2.4-11-7-11-14V7l11-4Z"/><path d="m11 16 3.2 3.2L21 12"/></svg></span>
                <h3>Vehicle Inspection</h3>
                <p>Ask about a vehicle’s condition and the information available before arranging your visit.</p>
            </article>
            <article class="info-card service-card">
                <span class="info-card-icon" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M5 18v-3a11 11 0 0 1 22 0v3M5 17H3v7h5v-7H5ZM27 17h2v7h-5v-7h3ZM24 25c-1.6 2-4 3-7 3"/><path d="M15 28h3"/></svg></span>
                <h3>Customer Assistance</h3>
                <p>Contact the showroom with questions about inventory, services, or arranging a test drive.</p>
            </article>
        </div>

        <div class="info-page-cta">
            <div>
                <p class="eyebrow"><span></span> Need a hand?</p>
                <h2>We’re happy to help.</h2>
            </div>
            <a class="button button-primary" href="contact.php">Contact the Showroom</a>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
