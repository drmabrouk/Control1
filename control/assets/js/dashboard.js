jQuery(document).ready(function($) {
    // Sidebar Navigation
    $('.control-sidebar-item').on('click', function() {
        var moduleId = $(this).data('module');
        
        $('.control-sidebar-item').removeClass('active');
        $(this).addClass('active');
        
        $('#control-welcome-screen').hide();
        $('.control-module-section').hide();
        $('#module-' + moduleId).show();
    });

    // Tab Switching
    $(document).on('click', '.tab-btn', function() {
        var tabId = $(this).data('tab');
        $('.tab-btn').removeClass('active');
        $(this).addClass('active');
        $('.tab-content').hide();
        $('#tab-' + tabId).show();
    });

    // Users Module Logic
    function fetchUsers(page = 1) {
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
                $('#module-users .users-list-container').html(response.data.html);
            }
        });
    }

    var searchTimeout;
    $(document).on('input', '#user-search-input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            fetchUsers(1);
        }, 500); // 500ms debounce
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

    // View/Edit User Modal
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
                $('#user-modal-body').html(response.data.html);
                $('#user-modal').show();
            }
        });
    });

    $(document).on('submit', '#control-edit-user-form', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        formData += '&action=control_update_user&nonce=' + controlData.nonce;

        $.post(controlData.ajaxUrl, formData, function(response) {
            if (response.success) {
                alert('تم تحديث بيانات المستخدم بنجاح');
                $('#user-modal').hide();
                fetchUsers();
            } else {
                alert('خطأ: ' + response.data);
            }
        });
    });

    $(document).on('click', '.close-modal', function() {
        $('#user-modal').hide();
    });

    $(window).on('click', function(event) {
        if ($(event.target).is('#user-modal')) {
            $('#user-modal').hide();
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
                    alert('تم الاستيراد بنجاح: ' + response.data.success + ' مستخدمين');
                    fetchUsers();
                } else {
                    alert('خطأ أثناء الاستيراد');
                }
            }
        });
    });

    // System Import/Export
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
