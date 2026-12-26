document.addEventListener('DOMContentLoaded', function () {
    var menuToggle = document.querySelector('.menu-toggle');
    var mainNav = document.querySelector('.main-nav');

    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function () {
            var isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', String(!isOpen));
            menuToggle.setAttribute('aria-label', isOpen ? 'Open navigation menu' : 'Close navigation menu');
            mainNav.classList.toggle('is-open', !isOpen);
        });
    }

    var conditionInput = document.getElementById('vehicle-condition');
    var conditionTabs = document.querySelectorAll('.finder-tab');

    conditionTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            conditionTabs.forEach(function (item) {
                item.classList.remove('is-active');
            });
            tab.classList.add('is-active');

            if (conditionInput) {
                conditionInput.value = tab.getAttribute('data-condition') || '';
            }
        });
    });

    var financeForm = document.getElementById('finance-calculator');
    var paymentResult = document.getElementById('monthly-payment');

    if (financeForm && paymentResult) {
        financeForm.addEventListener('submit', function (event) {
            event.preventDefault();

            var price = financeForm.elements.price.valueAsNumber;
            var deposit = financeForm.elements.deposit.valueAsNumber;
            var annualRate = financeForm.elements.apr.valueAsNumber;
            var term = financeForm.elements.term.valueAsNumber;

            if (
                !Number.isFinite(price)
                || !Number.isFinite(deposit)
                || !Number.isFinite(annualRate)
                || !Number.isInteger(term)
                || price <= 0
                || deposit < 0
                || deposit >= price
                || annualRate < 0
                || annualRate > 100
                || term < 1
                || term > 360
            ) {
                paymentResult.textContent = 'Enter a vehicle price above zero, a lower deposit, a valid annual rate, and a term from 1 to 360 months.';
                return;
            }

            var principal = price - deposit;
            var monthlyRate = annualRate / 1200;
            var payment = monthlyRate === 0
                ? principal / term
                : principal * monthlyRate / (1 - Math.pow(1 + monthlyRate, -term));

            paymentResult.textContent = new Intl.NumberFormat('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            }).format(payment) + ' DT estimated per month';
        });
    }
});
