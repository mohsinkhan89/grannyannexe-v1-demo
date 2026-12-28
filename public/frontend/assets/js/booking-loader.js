// Booking assets are needed only when a visitor opens the scheduler.
(function () {
    let loading;
    window.Calendly = {
        initPopupWidget: function (options) {
            if (!loading) {
                loading = new Promise(function (resolve, reject) {
                    const style = document.createElement('link');
                    style.rel = 'stylesheet';
                    style.href = 'https://assets.calendly.com/assets/external/widget.css';
                    document.head.appendChild(style);
                    const script = document.createElement('script');
                    script.src = 'https://assets.calendly.com/assets/external/widget.js';
                    script.onload = resolve;
                    script.onerror = reject;
                    document.head.appendChild(script);
                });
            }
            loading.then(function () {
                window.Calendly.initPopupWidget(options);
            }).catch(function () {
                // A blocked widget must not prevent booking.
                window.location.assign(options.url);
            });
        }
    };
})();
