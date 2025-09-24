jQuery(document).ready(function($){
    $('.upload-logo').click(function(e){
        e.preventDefault();
        var target = $(this).data('target');
        var frame = wp.media({
            title: 'Logo Seç',
            button: { text: 'Kullan' },
            multiple: false
        });
        frame.on('select', function(){
            var attachment = frame.state().get('selection').first().toJSON();
            $('#'+target).val(attachment.url);
        });
        frame.open();
    });
});
