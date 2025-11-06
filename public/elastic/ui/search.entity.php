<?php

	# Retrieve and sanitize GET parameters
	$params = array(
		'src' => isset($_GET['src']) ? sanitize_text_field(trim($_GET['src'])) : 'kwd',
		'types' => isset($_GET['types']) ? sanitize_text_field(trim($_GET['types'])) : '',
		'search' => isset($_GET['search']) ? wp_unslash(sanitize_text_field(trim(wp_specialchars_decode($_GET['search'], ENT_QUOTES)))) : '',
		'offset' => isset($_GET['offset']) ? intval($_GET['offset']) : 0,
		'limit' => isset($_GET['limit']) ? intval($_GET['limit']) : 25,
		'sort' => isset($_GET['sort']) ? sanitize_text_field(trim($_GET['sort'])) : '',
	);
	
	# capture html
	ob_start();
?>

<form id="ar-search" method="get" action="<?php echo esc_url(strtok($_SERVER['REQUEST_URI'], '?')); ?>">
	<div class="row g-3 my-4 ar-search-box ">
		<div class="col-12 col-md-auto">
            <div class="input-group">
                <span class="input-group-text entity-search-label find-what"><?php _e('Find', 'african-research'); ?></span>
                <select class="form-select form-select-lg" id="entity-types" name="types">
                    <option value="authors" <?php echo $params['types'] === 'authors' ? 'selected' : ''; ?>><?php _e('an author', 'african-research'); ?></option>
                    <option value="institutions" <?php echo $params['types'] === 'institutions' ? 'selected' : ''; ?>><?php _e('an institution', 'african-research'); ?></option>
                    <option value="sponsors" <?php echo $params['types'] === 'sponsors' ? 'selected' : ''; ?>><?php _e('a sponsor', 'african-research'); ?></option>
                </select>
            </div>
        </div>
        <div class="col-12 col-md-auto">
            <div class="input-group">
                <span class="input-group-text entity-search-label"><?php _e('by', 'african-research'); ?></span>
                <select class="form-select form-select-lg" id="entity-src" name="src">
                    <option value="name" <?php echo $params['src'] === 'name' ? 'selected' : ''; ?>><?php _e('name', 'african-research'); ?></option>
                    <option value="kwd" <?php echo $params['src'] === 'kwd' ? 'selected' : ''; ?>><?php _e('keywords', 'african-research'); ?></option>
                </select>
            </div>
        </div>
        <div class="col-12 col-md">
			<div class="input-group">
				<span class="input-group-text entity-search-label"><?php _e('and', 'african-research'); ?></span>
				<input type="text" id="search" name="search" class="shadow-none form-control form-control-lg ar-search-input" placeholder="<?php _e('search...', 'african-research'); ?>" minlength="3" value="<?php echo esc_attr($params['search']); ?>">
				<button id="btn_search" type="submit" class="btn search-bar-search-btn btn-light btn_search" title="<?php _e('Search', 'african-research'); ?>"><i class="fas fa-search"></i></button>
			</div>
        </div>
		
		<!-- filters -->
		<input type="hidden" id="limit" name="limit" value="<?php echo esc_attr($params['limit']); ?>">		
		<input type="hidden" id="sort" name="sort" value="<?php echo esc_attr($params['sort']); ?>">
		
		
	</div>
</form>

	
<?php

# get html to variable
$form_html = ob_get_clean();
