/**
 * Admin JavaScript for GH2 Resources
 */
(function ($) {
    'use strict';

    // Media Library Handler
    $(document).ready(function () {
        var mediaFrame;

        // Upload/Select File Button
        $('#gh2-upload-file-btn, #gh2-select-from-library-btn').on('click', function (e) {
            e.preventDefault();

            if (mediaFrame) {
                mediaFrame.open();
                return;
            }

            mediaFrame = wp.media({
                title: gh2Admin.strings.select_file,
                button: {
                    text: gh2Admin.strings.use_file
                },
                multiple: false
            });

            mediaFrame.on('select', function () {
                var attachment = mediaFrame.state().get('selection').first().toJSON();

                $('#gh2_file_id').val(attachment.id);
                $('#gh2-file-name').text(attachment.filename);
                $('#gh2-file-preview').show();
                $('#gh2-file-upload-buttons').hide();

                // Update file size field
                if (attachment.filesizeHumanReadable) {
                    $('#gh2_file_size').val(attachment.filesizeHumanReadable);
                }
            });

            mediaFrame.open();
        });

        // Remove File Button
        $('#gh2-remove-file').on('click', function (e) {
            e.preventDefault();

            $('#gh2_file_id').val('');
            $('#gh2-file-name').text('');
            $('#gh2-file-preview').hide();
            $('#gh2-file-upload-buttons').show();
        });

        // Access Type Toggle
        $('#gh2_access_type').on('change', function () {
            if ($(this).val() === 'role_based') {
                $('#gh2-role-select-wrapper').show();
            } else {
                $('#gh2-role-select-wrapper').hide();
            }
        });

        // Reset Stats Button
        $('.gh2-reset-stats').on('click', function (e) {
            e.preventDefault();

            if (!confirm('Are you sure you want to reset all statistics for this resource?')) {
                return;
            }

            var $btn = $(this);
            var postId = $btn.data('post-id');

            $.ajax({
                url: gh2Admin.ajax_url,
                type: 'POST',
                data: {
                    action: 'gh2_reset_stats',
                    nonce: gh2Admin.nonce,
                    post_id: postId
                },
                beforeSend: function () {
                    $btn.prop('disabled', true).text('Resetting...');
                },
                success: function (response) {
                    if (response.success) {
                        $('.gh2-stat-value').text('0');
                        $('.gh2-last-download').remove();
                        $btn.text('Reset Complete');
                        setTimeout(function () {
                            $btn.prop('disabled', false).text('Reset Statistics');
                        }, 2000);
                    }
                },
                error: function () {
                    $btn.prop('disabled', false).text('Reset Statistics');
                    alert('Failed to reset statistics');
                }
            });
        });
    });

})(jQuery);
