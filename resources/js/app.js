
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;

Alpine.start();

// Charts on the users page (bundled Chart.js — no CDN).
// The view provides the data in a <script type="application/json" id="chart-data"> tag.
const chartDataEl = document.getElementById('chart-data');
if (chartDataEl) {
    const chartData = JSON.parse(chartDataEl.textContent);
    const monthEl = document.getElementById('chart-month');
    if (monthEl) {
        new Chart(monthEl, {
            type: 'bar',
            data: { labels: chartData.months, datasets: [{ label: 'Users', data: chartData.monthTotals, backgroundColor: '#dc2626' }] },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
        });
    }
    const roleEl = document.getElementById('chart-role');
    if (roleEl) {
        new Chart(roleEl, {
            type: 'doughnut',
            data: { labels: chartData.roles, datasets: [{ data: chartData.roleTotals, backgroundColor: ['#4f46e5', '#16a34a'] }] },
            options: { responsive: true, maintainAspectRatio: false },
        });
    }
}

// Search feedback on the users page (plain JS — replaces the old Vue hint).
const searchInput = document.querySelector('#search-form input[name="search"]');
const searchHint = document.getElementById('search-hint');
if (searchInput && searchHint) {
    const updateHint = () => {
        const text = searchInput.value;
        if (!text) searchHint.textContent = 'Tip: search by name or email, then press Search.';
        else if (text.length < 3) searchHint.textContent = 'Keep typing — ' + text.length + ' character(s) so far.';
        else searchHint.textContent = 'Ready to search for “' + text + '”.';
    };
    searchInput.addEventListener('input', updateHint);
    updateHint();
}

// Search submit loading state (was an inline script on the users page).
const searchForm = document.getElementById('search-form');
if (searchForm) {
    searchForm.addEventListener('submit', function () {
        const btn = this.querySelector('button[type="submit"]');
        if (btn) { btn.disabled = true; btn.textContent = 'Searching…'; }
    });
}

// Auto-hide the success toast after 5 seconds (was an inline script).
const toast = document.getElementById('toast');
if (toast) { setTimeout(function () { toast.remove(); }, 5000); }

// Live form feedback on the create/edit user pages (plain JS — replaces Vue).
const emailInput = document.getElementById('email');
const emailHint = document.getElementById('email-hint');
if (emailInput && emailHint) {
    const updateEmail = () => {
        emailHint.textContent = emailInput.value && emailInput.value.indexOf('@') === -1
            ? 'That email is missing @.'
            : 'We will check this email is unique when you submit.';
    };
    emailInput.addEventListener('input', updateEmail);
    updateEmail();
}

const passwordInput = document.getElementById('password');
const passwordHint = document.getElementById('password-hint');
const strengthBar = document.getElementById('strength-bar');
if (passwordInput && passwordHint) {
    const emptyHint = passwordHint.dataset.emptyHint || 'Password must be at least 8 characters.';
    const updatePassword = () => {
        const len = passwordInput.value.length;
        if (!len) passwordHint.textContent = emptyHint;
        else if (len < 8) passwordHint.textContent = 'Too short — ' + len + '/8 characters.';
        else passwordHint.textContent = 'Good length — ' + len + ' characters.';
        if (strengthBar) strengthBar.style.width = Math.min(100, len * 12) + '%';
    };
    passwordInput.addEventListener('input', updatePassword);
    updatePassword();
}
