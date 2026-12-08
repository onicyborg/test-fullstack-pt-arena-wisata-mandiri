(() => {
    if (!('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver(entries => {
        entries.forEach(({ target, isIntersecting }) => {
            if (!isIntersecting) return;
            target.classList.add('fc-card-enter');
            observer.unobserve(target);
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.fc-card').forEach(card => observer.observe(card));
})();
