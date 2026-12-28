// Initialise expensive widgets before they scroll into view, once per element.
(function () {
    const callbacks = new WeakMap();
    const observer = 'IntersectionObserver' in window ? new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            observer.unobserve(entry.target);
            const pending = callbacks.get(entry.target) || [];
            callbacks.delete(entry.target);
            pending.forEach(callback => callback());
        });
    }, { rootMargin: '250px' }) : null;
    window.waWhenNear = function (element, callback) {
        if (!element) return;
        if (!observer || element.getBoundingClientRect().top < innerHeight + 250) callback();
        else {
            const pending = callbacks.get(element) || [];
            pending.push(callback);
            callbacks.set(element, pending);
            observer.observe(element);
        }
    };
})();
