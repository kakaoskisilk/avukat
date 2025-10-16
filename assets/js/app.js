document.addEventListener('DOMContentLoaded', () => {
    const autoSubmitFilters = document.querySelectorAll('[data-auto-submit]');
    autoSubmitFilters.forEach(filter => {
        filter.addEventListener('change', () => {
            const form = filter.closest('form');
            if (form) {
                form.submit();
            }
        });
    });

    document.querySelectorAll('[data-toggle="favorite"]').forEach(button => {
        button.addEventListener('click', async (event) => {
            event.preventDefault();
            const url = button.getAttribute('href');
            const response = await fetch(url, { method: 'POST', headers: {'X-Requested-With': 'XMLHttpRequest'} });
            const data = await response.json();
            if (data.status === 'added') {
                button.classList.add('btn-success');
                button.classList.remove('btn-outline-primary');
                button.textContent = 'Favorilerden Çıkar';
            } else if (data.status === 'removed') {
                button.classList.add('btn-outline-primary');
                button.classList.remove('btn-success');
                button.textContent = 'Favorilere Ekle';
            }
        });
    });
});
