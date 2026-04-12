jQuery(document).ready(function($) {
    let searchTimer;
    const usersTable = $('#users-table-container');
    const paginationContainer = $('#users-pagination-container');

    function fetchUsers(page = 1) {
        const data = {
            action: 'control_fetch_users',
            nonce: controlUsers.nonce,
            paged: page,
            search: $('#user-search-input').val(),
            role: $('#filter-role').val(),
            status: $('#filter-status').val(),
            date_start: $('#filter-date-start').val(),
            date_end: $('#filter-date-end').val(),
        };

        usersTable.css('opacity', 0.5);

        $.post(controlUsers.ajaxurl, data, function(response) {
            if (response.success) {
                usersTable.html(response.data.table);
                paginationContainer.html(response.data.pagination);
            }
            usersTable.css('opacity', 1);
        });
    }

    // Real-time search with debounce
    $('#user-search-input').on('keyup', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(fetchUsers, 500);
    });

    // Filters
    $('#filter-role, #filter-status, #filter-date-start, #filter-date-end').on('change', function() {
        fetchUsers();
    });

    // Add User Modal
    $('#add-user-btn').on('click', function() {
        const data = {
            action: 'control_get_create_form',
            nonce: controlUsers.nonce
        };

        $.post(controlUsers.ajaxurl, data, function(response) {
            if (response.success) {
                $('#user-modal-container').html(response.data).fadeIn();
            }
        });
    });

    // Import Users (Simple triggered click for demo/foundation)
    $('#import-users-btn').on('click', function() {
        alert('يرجى رفع ملف CSV يحتوي على: Username, Email, Role, Status');
        // In a full implementation, this would open a file upload modal.
    });

    // Export Users
    $('#export-users-btn').on('click', function() {
        const params = new URLSearchParams({
            action: 'control_export_users',
            nonce: controlUsers.export_nonce,
            search: $('#user-search-input').val(),
            role: $('#filter-role').val(),
            status: $('#filter-status').val()
        });
        window.location.href = controlUsers.posturl + '?' + params.toString();
    });

    $(document).on('click', '.cancel-modal', function() {
        $('#user-modal-container').fadeOut();
    });

    $(document).on('submit', '#create-user-form', function(e) {
        e.preventDefault();
        const formData = $(this).serialize();
        const data = formData + '&action=control_create_user&nonce=' + controlUsers.nonce;

        $.post(controlUsers.ajaxurl, data, function(response) {
            if (response.success) {
                $('#user-modal-container').fadeOut();
                fetchUsers();
            } else {
                alert(response.data);
            }
        });
    });

    // Pagination
    $(document).on('click', '.page-numbers:not(.disabled, .current)', function() {
        const page = $(this).data('page');
        fetchUsers(page);
    });

    // Page jump
    $(document).on('change', '#page-jump-input', function() {
        const page = $(this).val();
        fetchUsers(page);
    });

    // User Actions
    $(document).on('click', '.action-delete', function() {
        const userId = $(this).closest('tr').data('user-id');
        if (confirm(controlUsers.labels.confirm_delete)) {
            performUserAction(userId, 'delete');
        }
    });

    $(document).on('click', '.action-restrict', function() {
        const userId = $(this).closest('tr').data('user-id');
        if (confirm(controlUsers.labels.confirm_restrict)) {
            performUserAction(userId, 'restrict');
        }
    });

    function performUserAction(userId, action) {
        const data = {
            action: 'control_user_action',
            nonce: controlUsers.nonce,
            user_id: userId,
            user_action: action
        };

        $.post(controlUsers.ajaxurl, data, function(response) {
            if (response.success) {
                fetchUsers();
            } else {
                alert(response.data);
            }
        });
    }
});
