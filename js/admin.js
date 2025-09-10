jQuery(document).ready(function($) {
    // Logo upload functionality
    var file_frame;
    
    $('#upload-logo').on('click', function(e) {
        e.preventDefault();
        
        if (file_frame) {
            file_frame.open();
            return;
        }
        
        file_frame = wp.media.frames.file_frame = wp.media({
            title: 'Vælg Logo',
            button: {
                text: 'Brug som logo'
            },
            multiple: false
        });
        
        file_frame.on('select', function() {
            var attachment = file_frame.state().get('selection').first().toJSON();
            $('#logo_id').val(attachment.id);
            $('#logo-container img').attr('src', attachment.url);
            $('#upload-logo').hide();
            $('#remove-logo').show();
        });
        
        file_frame.open();
    });
    
    $('#remove-logo').on('click', function(e) {
        e.preventDefault();
        $('#logo_id').val('');
        $('#logo-container img').attr('src', '');
        $('#upload-logo').show();
        $('#remove-logo').hide();
    });
    
    // Datepicker for contact dates
    if ($('.kontaktdato').length) {
        $('.kontaktdato').datepicker({
            dateFormat: 'dd-mm-yy',
            changeMonth: true,
            changeYear: true,
            yearRange: '2020:2030'
        });
    }
});
