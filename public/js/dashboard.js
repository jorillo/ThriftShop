document.addEventListener('DOMContentLoaded', () => {
    // 1. Auto-active Sidebar Link
    const path = window.location.pathname.split('/').pop();
    document.querySelectorAll('.nav-item').forEach(link => {
        if (link.getAttribute('href') === path) link.classList.add('active');
    });

    // 2. Initialize Chart (if canvas exists)
    const ctx = document.getElementById('chartCanvas');
    if (ctx && typeof Chart !== 'undefined') {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Revenue (₱)',
                    data: [1200, 1900, 3000, 5000, 4000, 6000, 7000],
                    borderColor: '#ff19b9',
                    backgroundColor: 'rgba(255, 25, 185, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }
});