{{-- Rendered as scripts.js for advertisement #{{ $ad->id }}. --}}
(function () {
    'use strict';

    var AD_ID = {{ $ad->id }};
    var TRACK_URL = @json($trackUrl);
    var TARGET_URL = @json($ad->target_url);

    function track(type) {
        var url = TRACK_URL + '/' + type;
        try {
            if (navigator.sendBeacon && navigator.sendBeacon(url)) {
                return;
            }
        } catch (e) { /* fall through */ }

        fetch(url, { method: 'POST', mode: 'no-cors', keepalive: true })
            .catch(function () { /* tracking must never break the page */ });
    }

    function init() {
        var root = document.getElementById('ad-' + AD_ID);
        if (!root) {
            return;
        }

        var impressionTracked = false;
        function trackImpression() {
            if (impressionTracked) {
                return;
            }
            impressionTracked = true;
            track('impression');
        }

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        trackImpression();
                        observer.disconnect();
                    }
                });
            }, { threshold: 0.5 });
            observer.observe(root);
        } else {
            trackImpression();
        }

        var image = root.querySelector('[data-ad-image]');
        if (image) {
            image.addEventListener('click', function () {
                track('click');
                if (TARGET_URL) {
                    window.open(TARGET_URL, '_blank', 'noopener');
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
