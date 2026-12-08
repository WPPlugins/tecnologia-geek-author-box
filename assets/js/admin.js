jQuery(function ($) {
	var frame;
	$(document).on('click', '.autor-geek-photo-upload', function (e) {
		e.preventDefault();
		if (frame) { frame.open(); return; }
		frame = wp.media({ title: 'Tecnologia Geek Author Box', button: { text: 'Use this photo' }, multiple: false });
		frame.on('select', function () {
			var att = frame.state().get('selection').first().toJSON();
			$('#ag_foto_id').val(att.id);
			var url = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;
			$('#ag_foto_preview').attr('src', url).show();
		});
		frame.open();
	});
	$(document).on('click', '.autor-geek-photo-remove', function (e) {
		e.preventDefault();
		$('#ag_foto_id').val(0);
		$('#ag_foto_preview').hide();
	});
});
