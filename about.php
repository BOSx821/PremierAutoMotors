<?php

$pageTitle = 'About Us | Premier Auto Motors';
$activePage = 'about';
include __DIR__ . '/includes/header.php';
?>

<main class="information-page">
    <section class="page-top">
        <div class="container">
            <nav class="page-breadcrumb" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">About Us</span>
            </nav>
            <p class="eyebrow"><span></span> Premier Auto Motors</p>
            <h1>About <span>Us</span></h1>
            <p class="page-top-copy">A straightforward place to explore vehicles and plan your next drive.</p>
        </div>
    </section>

    <div class="container info-page-content">
        <section class="about-overview">
            <div class="about-copy">
                <p class="eyebrow"><span></span> Our showroom</p>
                <h2>Helping drivers find a car that feels right.</h2>
                <p>Premier Auto Motors brings vehicle discovery and showroom assistance together in one place. Visitors can explore available cars, compare key details, and contact the team with questions.</p>
                <p>Whether you are considering a new or used vehicle, our goal is to make it easier to understand your options and arrange a visit or test drive.</p>
                <a class="button button-primary" href="inventory.php">Browse Inventory</a>
            </div>

            <aside class="about-principles" aria-label="Our objectives">
                <p class="eyebrow"><span></span> Our objectives</p>
                <article>
                    <strong>Clear information</strong>
                    <p>Present vehicle specifications and availability so visitors can compare listings.</p>
                </article>
                <article>
                    <strong>Helpful guidance</strong>
                    <p>Make it easy to ask questions and request assistance from the showroom.</p>
                </article>
                <article>
                    <strong>A simple next step</strong>
                    <p>Support visitors who are ready to arrange a test drive or learn more.</p>
                </article>
            </aside>
        </section>

        <section class="info-page-cta">
            <div>
                <p class="eyebrow"><span></span> Start exploring</p>
                <h2>Your next drive starts here.</h2>
            </div>
            <a class="button button-primary" href="contact.php">Talk to Our Team</a>
        </section>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
