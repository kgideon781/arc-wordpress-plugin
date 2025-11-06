(function( $ ) {
	'use strict';

	/**
	 * All of the code for your admin-facing JavaScript source
	 */

	$( window ).load(function() {

		// sortable metrics JS
		if ($('.ar-metrics-list').length) {
			$(".ar-metrics-list").sortable({
				cancel: ".ar-disabled",
    			items: ".ar-metrics-section:not(.ar-disabled)"
			});
		}

		if ($('.ar-colorpicker').length) {
			$('.ar-colorpicker').wpColorPicker();
		}

		$('.ar-check-all').click(function () {
			$(this).closest('.ar-metrics-list').find('.ar-metrics-input').prop('checked', this.checked);
		});
	
		$('.ar-metrics-input').not('.ar-check-all').change(function () {
			var check = ($(this).closest('.ar-metrics-list').find('.ar-metrics-input').filter(":checked").length == $(this).closest('.ar-metrics-list').find('.ar-metrics-input').length);
			$(this).closest('.ar-metrics-list').find('.ar-check-all').prop("checked", check);
		});

		$(".ar_shortcode_copy").click(function (event) {
			event.preventDefault();
			var text = $(this).text();
			arCopyToClipboard($(this), text, true, "Copied");
		});
	  

		if(window.location.hash) {
			if($(window.location.hash).length > 0) {
				$('#list-example a[href='+window.location.hash+']').trigger('click');
			}
		}

		if ($('#ar_custom_css').length) {
			var editorSettings = wp.codeEditor.defaultSettings ? _.clone(wp.codeEditor.defaultSettings) : {};
			editorSettings.codemirror = _.extend(
				{},
				editorSettings.codemirror,
				{
					indentUnit: 2,
					tabSize: 2,
					mode: 'text/css',
					lint: true,
					autoCloseBrackets: true,
					matchBrackets: true
				}
			);
			var editor = wp.codeEditor.initialize($('#ar_custom_css'), editorSettings);
		}

		if ($('#ar_custom_js').length) {
			var editorSettings = wp.codeEditor.defaultSettings ? _.clone(wp.codeEditor.defaultSettings) : {};
			editorSettings.codemirror = _.extend(
				{},
				editorSettings.codemirror,
				{
					indentUnit: 2,
					tabSize: 2,
					mode: 'text/javascript',
					lint: true,
					autoCloseBrackets: true,
					matchBrackets: true
				}
			);
			var editor = wp.codeEditor.initialize($('#ar_custom_js'), editorSettings);
		}

		if ($('#ar_custom_code_embed').length) {
			var editorSettings = wp.codeEditor.defaultSettings ? _.clone(wp.codeEditor.defaultSettings) : {};
			editorSettings.codemirror = _.extend(
				{},
				editorSettings.codemirror,
				{
					indentUnit: 2,
					tabSize: 4
				}
			);
			var editor = wp.codeEditor.initialize($('#ar_custom_code_embed'), editorSettings);
		}
	});

})( jQuery );

function arCopyToClipboard($this, value, showNotification, notificationText) {
	var $temp = jQuery("<input>");
	jQuery("body").append($temp);
	$temp.val(value).select();
	document.execCommand("copy");
	$temp.remove();
  
	if (typeof showNotification === "undefined") {
	  showNotification = true;
	}
	if (typeof notificationText === "undefined") {
	  notificationText = "Copied to clipboard";
	}
  
	if (showNotification) {
	  $this.attr("data-balloon", notificationText);
  
	  setTimeout(function () {
		$this.attr("data-balloon", "Click to copy");
	  }, 1000);
	}
}