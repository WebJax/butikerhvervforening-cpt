jQuery(document).ready(function($) {
    // Datepicker
    $('.kontaktdato').datepicker({
        dateFormat: 'd. M yy',
        showOn: 'button',
        buttonImage: 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABAAAAAQCAYAAAAf8/9hAAAABHNCSVQICAgIfAhkiAAAAAlwSFlzAAAAdgAAAHYBTnsmCAAAABl0RVh0U29mdHdhcmUAd3d3Lmlua3NjYXBlLm9yZ5vuPBoAAAFYSURBVDiNpZM9SwNBEIafgwQLwcJCG1sLwcJCG9vYaGOjjY02NjZaGxtb2djYaGNjY6ONjTY22mhjY6ONNjba2GhjY6ONjTbaaKONjTY2NjbaGBsb',
        buttonImageOnly: true,
        numberOfMonths: 1
    });

    // Logo upload
    let frame;
    
    $('#upload-logo').on('click', function(e) {
        e.preventDefault();
        
        if (frame) {
            frame.open();
            return;
        }
        
        frame = wp.media({
            title: 'Vælg Logo',
            button: { text: 'Brug dette billede' },
            multiple: false
        });
        
        frame.on('select', function() {
            const attachment = frame.state().get('selection').first().toJSON();
            $('#logo_id').val(attachment.id);
            $('#logo-container').html('<img src="' + attachment.url + '" style="max-width: 100%; height: auto;" />');
            
            if (!$('#remove-logo').length) {
                $('#upload-logo').after(' <button type="button" class="button" id="remove-logo">Fjern Logo</button>');
            }
        });
        
        frame.open();
    });
    
    // Remove logo
    $(document).on('click', '#remove-logo', function(e) {
        e.preventDefault();
        $('#logo_id').val('');
        $('#logo-container').html('');
        $(this).remove();
    });
});