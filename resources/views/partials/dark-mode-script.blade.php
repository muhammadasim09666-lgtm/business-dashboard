{{-- Dark mode: apply the saved theme (or the OS preference) before first
     paint so the page never flashes light, and expose toggleDarkMode(). --}}
<script>
    (function () {
        var stored = null;
        try { stored = localStorage.getItem('theme'); } catch (e) {}
        var dark = stored === 'dark' || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.classList.toggle('dark', dark);
        window.toggleDarkMode = function () {
            var nowDark = !document.documentElement.classList.contains('dark');
            document.documentElement.classList.toggle('dark', nowDark);
            try { localStorage.setItem('theme', nowDark ? 'dark' : 'light'); } catch (e) {}
            document.querySelectorAll('[data-dark-toggle]').forEach(function (btn) {
                btn.querySelector('.icon-sun').classList.toggle('hidden', !nowDark);
                btn.querySelector('.icon-moon').classList.toggle('hidden', nowDark);
            });
        };
        document.addEventListener('DOMContentLoaded', function () {
            var isDark = document.documentElement.classList.contains('dark');
            document.querySelectorAll('[data-dark-toggle]').forEach(function (btn) {
                btn.querySelector('.icon-sun').classList.toggle('hidden', !isDark);
                btn.querySelector('.icon-moon').classList.toggle('hidden', isDark);
            });
        });
    })();
</script>
