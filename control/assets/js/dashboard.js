jQuery(document).ready(function($) {
    /**
     * Navigation Logic
     */
    function switchToModule(moduleId, updateState = true) {
        var $target = $('#module-' + moduleId);
        var $allModules = $('.control-module-section, #control-welcome-screen');
        
        if ($target.length === 0 && moduleId !== 'welcome') return;
        if (moduleId === 'welcome') $target = $('#control-welcome-screen');
        if ($target.is(':visible')) return;

        // Update Sidebar
        $('.control-sidebar-item').removeClass('active');
        $('.control-sidebar-item[data-module="' + moduleId + '"]').addClass('active');

        // Smooth transition - using promise().done() to execute once
        $allModules.fadeOut(150).promise().done(function() {
            $target.fadeIn(200);

            // Dispatch event for module-specific initialization
            $(document).trigger('control:module_switched', [moduleId]);

            // Update URL hash without jumping, ONLY if not from popstate
            if (updateState) {
                history.pushState({ module: moduleId }, null, '#module-' + moduleId);
            }
        });
    }

    // Handle Sidebar Clicks
    $('.control-sidebar-item').on('click', function() {
        var moduleId = $(this).data('module');
        switchToModule(moduleId);
    });

    // Handle Browser Back/Forward
    $(window).on('popstate', function(e) {
        var state = e.originalEvent.state;
        var hash = window.location.hash.replace('#module-', '');
        
        if (state && state.module) {
            switchToModule(state.module, false);
        } else if (hash) {
            switchToModule(hash, false);
        } else {
            switchToModule('welcome', false);
        }
    });

    // Initial Load
    var initialHash = window.location.hash.replace('#module-', '');
    if (initialHash && $('#module-' + initialHash).length) {
        switchToModule(initialHash, false);
    }

    /**
     * Tab Switching Logic
     */
    $(document).on('click', '.tab-btn', function() {
        var tabId = $(this).data('tab');
        var $moduleContainer = $(this).closest('.control-module-section');

        $moduleContainer.find('.tab-btn').removeClass('active');
        $(this).addClass('active');

        $moduleContainer.find('.tab-content').hide();
        $moduleContainer.find('#tab-' + tabId).fadeIn(150);
    });

    /**
     * Users Module Logic
     */
    function fetchUsers(page = 1) {
        var $container = $('#module-users .users-list-container');
        if (!$container.length) return;

        $container.css('opacity', 0.5);

        var data = {
            action: 'control_fetch_users',
            nonce: controlData.nonce,
            page: page,
            search: $('#user-search-input').val(),
            role: $('#user-role-filter').val(),
            status: $('#user-status-filter').val()
        };

        $.post(controlData.ajaxUrl, data, function(response) {
            if (response.success) {
                $container.html(response.data.html).css('opacity', 1);
            }
        });
    }

    var searchTimeout;
    $(document).on('input', '#user-search-input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            fetchUsers(1);
        }, 300);
    });

    $(document).on('change', '#user-role-filter, #user-status-filter', function() {
        fetchUsers(1);
    });

    $(document).on('click', '#apply-user-filters', function() {
        fetchUsers(1);
    });

    $(document).on('click', '.pagination-btn', function() {
        fetchUsers($(this).data('page'));
    });

    /**
     * Modal Handling
     */
    function openModal(content) {
        $('#user-modal-body').html(content);
        $('#user-modal').fadeIn(200);
    }

    function closeModal() {
        $('#user-modal').fadeOut(200);
    }

    $(document).on('click', '.view-user, .edit-user', function() {
        var userId = $(this).closest('tr').data('user-id');
        var type   = $(this).hasClass('edit-user') ? 'edit' : 'view';
        var data = {
            action: 'control_get_user_info',
            nonce: controlData.nonce,
            user_id: userId,
            type: type
        };

        $.post(controlData.ajaxUrl, data, function(response) {
            if (response.success) {
                openModal(response.data.html);
            }
        });
    });

    $(document).on('submit', '#control-edit-user-form', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        formData += '&action=control_update_user&nonce=' + controlData.nonce;

        $.post(controlData.ajaxUrl, formData, function(response) {
            if (response.success) {
                closeModal();
                fetchUsers();
            } else {
                alert('خطأ: ' + response.data);
            }
        });
    });

    $(document).on('click', '.close-modal', closeModal);

    $(window).on('click', function(event) {
        if ($(event.target).is('#user-modal')) {
            closeModal();
        }
    });

    $(document).on('click', '.delete-user', function() {
        if (!confirm(controlData.confirmDelete)) return;
        
        var userId = $(this).closest('tr').data('user-id');
        var data = {
            action: 'control_delete_user',
            nonce: controlData.nonce,
            user_id: userId
        };

        $.post(controlData.ajaxUrl, data, function(response) {
            if (response.success) {
                fetchUsers();
            }
        });
    });

    $(document).on('click', '.restrict-user', function() {
        var userId = $(this).closest('tr').data('user-id');
        var data = {
            action: 'control_restrict_user',
            nonce: controlData.nonce,
            user_id: userId
        };

        $.post(controlData.ajaxUrl, data, function(response) {
            if (response.success) {
                fetchUsers();
            }
        });
    });

    $(document).on('submit', '#control-create-user-form', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        formData += '&action=control_create_user';

        $.post(controlData.ajaxUrl, formData, function(response) {
            if (response.success) {
                alert('تم إنشاء المستخدم بنجاح');
                $('#control-create-user-form')[0].reset();
                fetchUsers();
            } else {
                alert('خطأ: ' + response.data);
            }
        });
    });

    $(document).on('click', '#export-users-csv', function() {
        var url = controlData.ajaxUrl + '?action=control_export_users&nonce=' + controlData.nonce;
        window.location.href = url;
    });

    $(document).on('submit', '#import-users-form', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        formData.append('action', 'control_import_users');
        formData.append('nonce', controlData.nonce);

        $.ajax({
            url: controlData.ajaxUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alert('تم الاستيراد بنجاح');
                    fetchUsers();
                } else {
                    alert('خطأ أثناء الاستيراد');
                }
            }
        });
    });

    $(document).on('click', '#system-export-btn', function() {
        var url = controlData.ajaxUrl + '?action=control_system_export&nonce=' + controlData.nonce;
        window.location.href = url;
    });

    $(document).on('submit', '#system-import-form', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        formData.append('action', 'control_system_import');
        formData.append('nonce', controlData.nonce);

        $.ajax({
            url: controlData.ajaxUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alert('تم استيراد الإعدادات بنجاح');
                    location.reload();
                } else {
                    alert('خطأ أثناء الاستيراد');
                }
            }
        });
    });
});
