jQuery(document).ready(function($) {
    const mainContent = $('#control-main-content');
    const pageTitle = $('#control-page-title');

    function switchModule(moduleId) {
        // Instant active state change
        $('.nav-item').removeClass('active');
        $('.nav-item[data-id="' + moduleId + '"]').addClass('active');

        // Show loading state
        mainContent.css('opacity', 0.5);

        $.ajax({
            url: controlDashboard.rest_url + '/module/' + moduleId,
            method: 'GET',
            beforeSend: function(xhr) {
                xhr.setRequestHeader('X-WP-Nonce', controlDashboard.nonce);
            },
            success: function(response) {
                if (response.success) {
                    mainContent.html(response.html).css('opacity', 1);
                    pageTitle.text(response.label);
                    window.location.hash = moduleId;
                }
            },
            error: function() {
                mainContent.html('<div class="module-placeholder">Error loading module.</div>').css('opacity', 1);
            }
        });
    }

    $('.nav-item').on('click', function() {
        const moduleId = $(this).data('id');
        switchModule(moduleId);
    });

    // Handle initial load
    const initialHash = window.location.hash.substring(1);
    if (initialHash) {
        switchModule(initialHash);
    } else {
        const firstModule = $('.nav-item').first().data('id');
        if (firstModule) {
            switchModule(firstModule);
        }
    }
});
