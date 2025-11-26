import $ from 'jquery';

/**
 * Stats Cards jQuery Component
 * 
 * This is intentionally written in jQuery to demonstrate
 * legacy code that the candidate should migrate to Vue.js
 */

$(document).ready(function () {
    // Flip card animation on click
    $('.stat-card').on('click', function () {
        const $card = $(this);

        // Toggle flipped class
        $card.toggleClass('flipped');

        // Optional: Add a rotation animation
        $card.css('transform', 'rotateY(180deg)');
        setTimeout(() => {
            $card.css('transform', '');
        }, 600);
    });

    // Animate numbers on page load
    animateValue();

    // Refresh data every 30 seconds (simulated)
    setInterval(refreshStats, 30000);
});

/**
 * Animate counter from 0 to target value
 */
function animateValue() {
    $('.stat-value[data-value]').each(function () {
        const $this = $(this);
        const targetValue = parseFloat($this.data('value'));
        const duration = 1500; // ms
        const steps = 60;
        const stepValue = targetValue / steps;
        const stepDuration = duration / steps;
        let currentValue = 0;

        const counter = setInterval(() => {
            currentValue += stepValue;

            if (currentValue >= targetValue) {
                currentValue = targetValue;
                clearInterval(counter);
            }

            // Format based on data type
            const formatted = formatStatValue(currentValue, $this.data('format'));
            $this.text(formatted);
        }, stepDuration);
    });
}

/**
 * Format stat value based on type
 */
function formatStatValue(value, format) {
    switch (format) {
        case 'currency':
            return '€' + Math.round(value).toLocaleString('fr-FR');
        case 'percent':
            return Math.round(value) + '%';
        case 'number':
        default:
            return Math.round(value).toLocaleString('fr-FR');
    }
}

/**
 * Refresh stats data via AJAX
 * (Simulated for demo purposes)
 */
function refreshStats() {
    // In real app, this would fetch from API
    // $.get('/api/dashboard-stats', function(data) { ... });

    // Simulated data update
    $('.stat-card').each(function () {
        const $card = $(this);
        const $value = $card.find('.stat-value');
        const currentValue = parseFloat($value.data('value'));

        // Random variation ±10%
        const variation = (Math.random() - 0.5) * 0.2;
        const newValue = currentValue * (1 + variation);

        $value.data('value', newValue);

        // Animate to new value
        const formatted = formatStatValue(newValue, $value.data('format'));
        $value.fadeOut(200, function () {
            $(this).text(formatted).fadeIn(200);
        });
    });

    console.log('Stats refreshed');
}

// Export for potential use in other modules
export { animateValue, refreshStats, formatStatValue };
