document.querySelectorAll('.filter-btn').forEach(button => {
    button.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(other => {
            other.classList.toggle('btn-primary', other === button);
            other.classList.toggle('btn-outline-primary', other !== button);
        });
        document.querySelectorAll('.event-item').forEach(item => {
            item.classList.toggle('d-none', button.dataset.filter !== 'all' && item.dataset.category !== button.dataset.filter);
        });
    });
});
