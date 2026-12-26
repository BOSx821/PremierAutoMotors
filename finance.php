<?php

$pageTitle = 'Finance | Premier Auto Motors';
$activePage = 'finance';
include __DIR__ . '/includes/header.php';
?>

<main class="information-page">
    <section class="page-top">
        <div class="container">
            <nav class="page-breadcrumb" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Finance</span>
            </nav>
            <p class="eyebrow"><span></span> Plan your next drive</p>
            <h1>Vehicle <span>Finance</span></h1>
            <p class="page-top-copy">Explore an estimated monthly payment and prepare questions for our showroom team.</p>
        </div>
    </section>

    <div class="container info-page-content">
        <div class="finance-layout">
            <section class="info-card finance-copy">
                <p class="eyebrow"><span></span> Financing made clearer</p>
                <h2>Understand the numbers before you visit.</h2>
                <p>Vehicle financing can spread the amount you borrow across an agreed term. The calculator gives a basic estimate using the price, deposit, interest rate, and term you enter.</p>
                <h3>What to consider</h3>
                <ul class="info-list">
                    <li>Compare the total amount paid as well as the monthly estimate.</li>
                    <li>Remember that taxes, fees, insurance, and lender terms can affect your costs.</li>
                    <li>Ask the showroom team about the information you may need for a finance application.</li>
                </ul>
                <a class="text-link" href="contact.php">Ask the showroom a question</a>
            </section>

            <section class="public-form-card finance-calculator-card" aria-labelledby="calculator-title">
                <p class="eyebrow"><span></span> Payment estimator</p>
                <h2 id="calculator-title">Monthly Payment Calculator</h2>
                <form class="public-form finance-calculator" id="finance-calculator">
                    <div class="public-form-grid">
                        <label class="public-form-field public-form-field-wide">
                            <span>Vehicle Price (DT)</span>
                            <input type="number" name="price" required min="0.01" step="0.01" inputmode="decimal" placeholder="Enter vehicle price">
                        </label>
                        <label class="public-form-field">
                            <span>Down Payment (DT)</span>
                            <input type="number" name="deposit" required min="0" step="0.01" inputmode="decimal" placeholder="Enter down payment">
                        </label>
                        <label class="public-form-field">
                            <span>Annual Interest Rate (%)</span>
                            <input type="number" name="apr" required min="0" max="100" step="0.01" inputmode="decimal" placeholder="Enter annual rate">
                        </label>
                        <label class="public-form-field public-form-field-wide">
                            <span>Loan Term (months)</span>
                            <input type="number" name="term" required min="1" max="360" step="1" inputmode="numeric" placeholder="Enter term in months">
                        </label>
                    </div>
                    <div class="public-form-actions">
                        <button class="button button-primary" type="submit">Calculate Payment</button>
                    </div>
                </form>
                <p class="calculator-result" id="monthly-payment" role="status" aria-live="polite">Enter your details to see an estimated monthly payment.</p>
                <p class="finance-disclaimer">Estimate only; it is not a loan offer or approval. Actual terms, fees, and payments depend on the lender and your circumstances.</p>
            </section>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
