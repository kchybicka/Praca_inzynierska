document.addEventListener('DOMContentLoaded', () => {
    initAvailabilityToggle();
});

function initAvailabilityToggle() {
    const btn = document.getElementById('availability-toggle');
    if (!btn) return;

    btn.addEventListener('click', () => {
        fetch('/strazak/dostepnosc/zmien', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(r => r.json())
            .then(data => {
                if (!data.success) return;
                btn.dataset.available = data.dostepnosc ? 'true' : 'false';
                btn.textContent = data.dostepnosc ? '✓ Dyspozycyjny' : '✗ Niedyspozycyjny';
            });
    });
}
