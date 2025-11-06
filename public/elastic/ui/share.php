<?php

# share and export
$export_url = esc_url(home_url($_SERVER['REQUEST_URI']));

# share labels
$label_cp = ' <span class="label">'.__('Copy URL', 'african-research').'</span>';
$label_fb = ' <span class="label">'.__('Facebook', 'african-research').'</span>';
$label_tw = ' <span class="label">'.__('Twitter', 'african-research').'</span>';
$label_li = ' <span class="label">'.__('LinkedIn', 'african-research').'</span>';
$label_wa = ' <span class="label">'.__('WhatsApp', 'african-research').'</span>';
$label_em = ' <span class="label">'.__('E-mail', 'african-research').'</span>';

# html
$share_html = '
	<div class="row gx-0 text-center top-share">
		<div class="col share">
			<div class="btn-group flex-wrap share-group" role="group" aria-label="Share & Export">
				<a target="_blank" class="btn btn-outline-ui" onclick="copyAndToast();">
				  <span class="dc-font-share"><i class="fas fa-share-alt fa-fw"></i>'.$label_cp.'</span>
				</a>				
				<a href="https://www.facebook.com/sharer.php?u='.$export_url.'" target="_blank" class="btn btn-outline-ui">
				  <span class="dc-font-share"><i class="fa-brands fa-facebook-f fa-fw"></i>'.$label_fb.'</span>
				</a>
				<a href="https://twitter.com/intent/tweet?url='.$export_url.'" target="_blank" class="btn btn-outline-ui">
				  <span class="dc-font-share"><i class="fa-brands fa-twitter fa-fw"></i>'.$label_tw.'</span>
				</a>
				<a href="https://www.linkedin.com/shareArticle?url='.$export_url.'" target="_blank" class="btn btn-outline-ui">
				  <span class="dc-font-share"><i class="fa-brands fa-linkedin fa-fw"></i>'.$label_li.'</span>
				</a>
				<a href="https://wa.me/?text=Check%20out%20this%20URL:%20'.$export_url.'" target="_blank" class="btn btn-outline-ui">
					<span class="dc-font-share"><i class="fa-brands fa-whatsapp fa-fw"></i>'.$label_wa.'</span>
				</a>
				<a href="mailto:?subject=Check%20out%20this%20URL&body=I%20found%20this%20interesting%20URL:%20'.$export_url.'" class="btn btn-outline-ui">
				  <span class="dc-font-share"><i class="fa-solid fa-envelope fa-fw"></i>'.$label_em.'</span>
				</a>
			</div>
		
		</div>
	</div>
				
	<div class="toast-container">
	 <div class="toast" id="share-url-toast" role="alert" aria-live="assertive" aria-atomic="true">
	  <div class="toast-header">
		<span class="toast-icon share-icon"><i class="fas fa-share-alt fa-fw"></i></span>
		<strong class="me-auto">'. __('Notification', 'african-research') .'</strong>
		<button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
	  </div>
	  <div class="toast-body">'. __('URL copied to clipboard!', 'african-research') .'</div>
	 </div>
	</div>
				
	<script>
	function copyAndToast() {
		let content = "'.$export_url.'";
		let tempInput = document.createElement("textarea");
		tempInput.value = content;
		document.body.appendChild(tempInput);
		tempInput.select();
		document.execCommand("copy");
		document.body.removeChild(tempInput);
		let sharetoast = document.getElementById("share-url-toast");
		let toast = new bootstrap.Toast(sharetoast, { autohide: true });
		toast.show();
	}
	</script>
';