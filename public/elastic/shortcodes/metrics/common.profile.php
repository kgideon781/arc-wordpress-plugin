<?php

# Author Profile

# capture html
ob_start();
?>
		
<div id="widget-common-profile" class="d-none">
    <div class="row m-0 mb-4 p-3 border rounded">
        <div class="col-lg-3 p-4 pt-4 text-center">
            <div class="profile-avatar"></div>
            <h3 class="profile-name"></h3>
            <p class="profile-id"></p>
        </div>
        <div class="col-lg-9 p-4 pt-4">
            <h4><?php echo esc_html(__('Profile Description', 'african-research')); ?></h4>
            <p class="profile-description"></p>
        </div>
    </div>
</div>
		
<script>
    function metrics_common_profile(api_response) {
        jQuery(document).ready(function($) {
            if (api_response && api_response.status && parseInt(api_response.status, 10) === 200 && api_response.result && api_response.result.metadata ) {
            
                // from metadata
                if (api_response.result && api_response.result.metadata) { 
                    
                    // ID
                    if (api_response.result.metadata.id) { 
                        let url = window.location.href;
                        $(".profile-id").html('<?php echo esc_js(__('ID:', 'african-research')); ?> <a href="' + url +'" target="_blank" rel="noopener noreferrer">' + api_response.result.metadata.id +'</a>');
                    }
                    
                    // name
                    if (api_response.result.metadata.name && api_response.result.metadata.name.length > 0) { 
                        $(".profile-name").text(api_response.result.metadata.name); 
                    }
                                            
                    // orcid
                    if (api_response.result.metadata.orcid_id && api_response.result.metadata.orcid_id.length > 0) { 
                        let url = 'https://orcid.org/' + api_response.result.metadata.orcid_id;
                        $(".profile-id").html('<a href="' + url +'" target="_blank" rel="noopener noreferrer">' + url +'</a>'); 
                    }
                    
                    // image or flag fallback
                    if (api_response.result.metadata.image && api_response.result.metadata.image.length > 0) { 
                        let image = '<img width="150" height="50" src="' + api_response.result.metadata.image +'&size=300" alt="..." class="img-fluid rounded-circle mb-2 logo">';                        
                        $(".profile-avatar").html(image);
                    } else {
                        if (!api_response.result.metadata.cc || (api_response.result.metadata.cc && api_response.result.metadata.cc.length !== 2)) { api_response.result.metadata.cc = 'xx'; }
                        $(".profile-avatar").html('<span class="img-fluid rounded-circle m-0 mb-4 p-0 fi fi-' + api_response.result.metadata.cc +' fis" title="<?php echo esc_js(__('Country:', 'african-research')); ?> ' + api_response.result.metadata.cc.toUpperCase() +'"></span>');
                    }
                    
                    // profile
                    if (api_response.result.metadata.profile && api_response.result.metadata.profile.length > 0) { 
                        $(".profile-description").html(api_response.result.metadata.profile.replace(/\n/g, '<br>'));
                    } else {
                        
                        // temporary notice
                        $(".profile-description").html('<?php echo esc_js(__('This profile description is currently being updated.', 'african-research')); ?> <br /><?php echo esc_js(__('Please', 'african-research')); ?> <a href="javascript:window.location.reload(true)"><?php echo esc_js(__('refresh', 'african-research')); ?></a> <?php echo esc_js(__('the page in a couple of minutes to view the update.', 'african-research')); ?>'); 
                        
                        // send api request to request an update
                        if (api_response.result.metadata.id && api_response.result.metadata.type) { 
                            
                            // define
                            let entity_type = api_response.result.metadata.type;
                            let entity_id = api_response.result.metadata.id;
                            let entity_field = 'profile';
                            
                        }
                        
                    }
                    
                }
                                
                // reveal
                $("#widget-common-profile").removeClass("d-none");
            
            } else {
                $("#widget-common-profile").remove();
            }
            
        });
    }
</script>

<?php

	# get html to variable
	$widgets_html .= ob_get_clean();

