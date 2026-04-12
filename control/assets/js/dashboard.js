jQuery(document).ready(function($) {
    function loadModule(module) {
        $('#module-container').html('<div class="loader-container"><div class="spinner"></div></div>');

        $.post(control_dashboard.ajax_url, {
            action: 'control_load_module',
            module: module,
            nonce: control_dashboard.nonce
        }, function(res) {
            $('#module-container').html(res);
            window.location.hash = module;
        });
    }

    $('.sidebar-nav a').click(function(e) {
        e.preventDefault();
        const module = $(this).data('module');

        $('.sidebar-nav a').removeClass('active');
        $(this).addClass('active');

        loadModule(module);
    });

    // Initial load based on hash
    const initialModule = window.location.hash.replace('#', '') || 'overview';
    $(`.sidebar-nav a[data-module="${initialModule}"]`).click();

    // User Management Events
    $(document).on('input', '#user-search', function() {
        filterUsers();
    });

    $(document).on('change', '#user-status-filter', function() {
        filterUsers();
    });

    function filterUsers() {
        const search = $('#user-search').val();
        const status = $('#user-status-filter').val();

        $.post(control_dashboard.ajax_url, {
            action: 'control_get_users',
            search: search,
            status: status,
            nonce: control_dashboard.nonce
        }, function(res) {
            if (res.success) {
                $('#user-table-body').html(res.data.html);
            }
        });
    }

    $(document).on('change', '.change-status', function() {
        const userId = $(this).data('id');
        const status = $(this).val();

        $.post(control_dashboard.ajax_url, {
            action: 'control_update_user_status',
            user_id: userId,
            status: status,
            nonce: control_dashboard.nonce
        }, function(res) {
            if (res.success) {
                alert(res.data.message || control_dashboard.strings.success);
                filterUsers();
            }
        });
    });

    // Settings Events
    $(document).on('submit', '#system-settings-form', function(e) {
        e.preventDefault();
        const data = $(this).serialize() + '&action=control_save_settings&nonce=' + control_dashboard.nonce;

        $.post(control_dashboard.ajax_url, data, function(res) {
            if (res.success) {
                alert(res.data.message || control_dashboard.strings.success);
            }
        });
    });

    // Import/Export Events
    $(document).on('click', '#export-data', function() {
        $.post(control_dashboard.ajax_url, {
            action: 'control_export_settings',
            nonce: control_dashboard.nonce
        }, function(res) {
            if (res.success) {
                const blob = new Blob([JSON.stringify(res.data, null, 2)], { type: 'application/json' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'control-settings.json';
                a.click();
            }
        });
    });

    $(document).on('click', '#import-data', function() {
        const fileInput = $('#import-file')[0];
        if (fileInput.files.length === 0) {
            alert(control_dashboard.strings.select_file);
            return;
        }

        if (!confirm(control_dashboard.strings.confirm_import)) {
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            const importData = e.target.result;
            $.post(control_dashboard.ajax_url, {
                action: 'control_import_settings',
                import_data: importData,
                nonce: control_dashboard.nonce
            }, function(res) {
                if (res.success) {
                    alert(res.data.message || control_dashboard.strings.success);
                    location.reload();
                } else {
                    alert(res.data.message || control_dashboard.strings.error);
                }
            });
        };
        reader.readAsText(fileInput.files[0]);
    });
});
