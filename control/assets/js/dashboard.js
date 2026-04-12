jQuery(document).ready(function($) {
    function switchModule(moduleId) {
        $('.control-module-section').hide();
        $('#module-' + moduleId).fadeIn();

        $('.nav-item').removeClass('active');
        $('.nav-item[data-id="' + moduleId + '"]').addClass('active');

        const label = $('.nav-item[data-id="' + moduleId + '"] .nav-label').text();
        $('#control-page-title').text(label);

        window.location.hash = moduleId;
    }

    $('.nav-item').on('click', function() {
        const moduleId = $(this).data('id');
        switchModule(moduleId);
    });

    // Handle initial load
    const initialHash = window.location.hash.substring(1);
    if (initialHash && $('#module-' + initialHash).length) {
        switchModule(initialHash);
    } else {
        const firstModule = $('.nav-item').first().data('id');
        if (firstModule) {
            switchModule(firstModule);
        }
    }
});
