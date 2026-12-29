document.querySelectorAll('.faq-chip').forEach(function (chip) {
    chip.addEventListener('click', function () {
        var filter = chip.dataset.filter;

        document.querySelectorAll('.faq-chip').forEach(function (c) {
            c.classList.toggle('active', c === chip);
        });

        document.querySelectorAll('.faq-group').forEach(function (group) {
            group.style.display =
                filter === 'all' || group.dataset.group === filter ? '' : 'none';
        });
    });
});