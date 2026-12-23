/* La Brévinoise — champ « Événements » des newsletters : ajouter un événement ou un festival, choisir une image, retirer. */
jQuery(function ($) {
	'use strict';
	$('.brev-events').each(function () {
		var box = $(this), list = box.find('.brev-ev-list'), next = parseInt(box.data('next'), 10) || 0;

		box.on('click', '.brev-ev-add', function () {
			/* Chaque nouvelle ligne reçoit un numéro inédit : ses champs restent groupés à l'enregistrement. */
			var html = box.find('.brev-ev-tpl-' + $(this).data('type')).html().replace(/__i__/g, String(next++));
			var row = $(html).appendTo(list);
			row.find('select, input[type=text]').first().trigger('focus');
		});

		box.on('click', '.brev-ev-del', function () {
			var row = $(this).closest('.brev-ev'), after = row.next('.brev-ev').length ? row.next('.brev-ev') : row.prev('.brev-ev');
			row.remove();
			(after.length ? after.find('.brev-ev-del') : box.find('.brev-ev-add').first()).trigger('focus');
		});

		box.on('click', '.brev-ev-pick', function () {
			var row = $(this).closest('.brev-ev');
			var frame = wp.media({ title: 'Image de l’événement', button: { text: 'Utiliser cette image' }, library: { type: 'image' }, multiple: false });
			frame.on('select', function () {
				var a = frame.state().get('selection').first().toJSON();
				var s = a.sizes && (a.sizes.medium || a.sizes.thumbnail);
				row.find('.brev-ev-image').val(a.id);
				row.find('.brev-ev-thumb').empty().append($('<img alt="">').attr('src', s ? s.url : a.url));
				row.find('.brev-ev-unpick').prop('hidden', false);
			});
			frame.open();
		});

		box.on('click', '.brev-ev-unpick', function () {
			var row = $(this).closest('.brev-ev');
			row.find('.brev-ev-image').val('');
			row.find('.brev-ev-thumb').text('Pas d’image');
			$(this).prop('hidden', true);
			row.find('.brev-ev-pick').trigger('focus');
		});
	});
});
