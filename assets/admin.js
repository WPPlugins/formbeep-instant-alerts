/**
 * FormBeep Admin Scripts
 *
 * Loads usage stats on the FormBeep settings page.
 *
 * @package FormBeep
 * @since 1.1.0
 */

(function ($) {
    'use strict';

    $(document).ready(function () {
        loadStats();
    });

    function loadStats() {
        if (!formbeepAdmin.apiKey) {
            return;
        }

        $('.formbeep-stats-loading').show();

        $.post(formbeepAdmin.ajaxUrl, {
            action: 'formbeep_get_stats',
            nonce: formbeepAdmin.nonce
        })
        .done(function (response) {
            if (response.success) {
                displayStats(response.data);
            } else {
                showError('Unable to load stats. Please try again.');
            }
        })
        .fail(function () {
            showError('Network error. Could not reach FormBeep.');
        })
        .always(function () {
            $('.formbeep-stats-loading').hide();
        });
    }

    function displayStats(data) {
        var sent      = data.messagesThisMonth || 0;
        var remaining = data.messagesRemaining || 0;
        var total     = data.messagesPerMonth  || 50;
        var pct       = total > 0 ? Math.round((sent / total) * 100) : 0;

        $('#formbeep-messages-sent').text(sent);
        $('#formbeep-messages-remaining').text(remaining);
        $('#formbeep-reset-date').text(formatResetDate(data.nextResetAt));

        // Progress bar
        $('#formbeep-progress-fill').css('width', Math.min(pct, 100) + '%');
        if (pct >= 90) {
            $('#formbeep-progress-fill').addClass('formbeep-progress-danger');
        } else if (pct >= 70) {
            $('#formbeep-progress-fill').addClass('formbeep-progress-warning');
        }
        $('#formbeep-progress-label').text(sent + ' of ' + total + ' used');

        $('.formbeep-stats-content').show();

        // Warnings
        if (!data.notificationsEnabled) {
            $('.formbeep-notif-warning').show();
        }
        if (remaining === 0) {
            $('.formbeep-limit-warning').show();
        }
    }

    function formatResetDate(timestampMs) {
        if (!timestampMs) {
            return '—';
        }
        var d = new Date(timestampMs);
        return d.toLocaleDateString(undefined, { month: 'short', day: 'numeric' });
    }

    function showError(message) {
        $('.formbeep-stats-error').text(message).show();
    }

})(jQuery);
