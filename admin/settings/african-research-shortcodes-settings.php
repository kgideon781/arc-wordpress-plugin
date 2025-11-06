<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/admin
 */

class AR_Shortcodes
{

	public function shortcodes_callback()
	{
		if (isset($_GET['settings-updated'])) {
			add_settings_error('ar_success_msg', 'ar_message', __('Settings Saved', 'african-research'), 'updated');
		}
		settings_errors('ar_success_msg'); ?>

		<div class="wrap">
			<h2><?php esc_html_e('Shortcodes', 'african-research'); ?></h2>
			<form method="post" action="options.php" class="ar-shortcodes-form mt-3">
				<?php settings_fields('african_research_shortcodes_group'); ?>
				<div class="ar-shortcodes-form-box">
					<div class="row">
						<div class="col-12">
							<div class="ar-list-group-content-wp">
								<div class="scrollspy-example" >
									
									<div id="list-item-1" class="bg-white border px-4 py-5 mb-4">
										<?php do_settings_sections('ar-bibliometrics-shortcode'); ?>
										<div class="ar-list-group-btn">
											<?php submit_button(); ?>
										</div>
									</div>

									<div id="list-item-2" class="bg-white border px-4 py-5 mb-4">
										<?php do_settings_sections('ar-author-metrics'); ?>
										<div class="ar-list-group-btn">
											<?php submit_button(); ?>
										</div>
									</div>

									<div id="list-item-3" class="bg-white border px-4 py-5 mb-4">
										<?php do_settings_sections('ar-institute-metrics'); ?>
										<div class="ar-list-group-btn">
											<?php submit_button(); ?>
										</div>
									</div>

									<div id="list-item-4" class="bg-white border px-4 py-5 mb-4">
										<?php do_settings_sections('ar-get-sponsor'); ?>
										<div class="ar-list-group-btn">
											<?php submit_button(); ?>
										</div>
									</div>
									
									<div id="list-item-5" class="bg-white border px-4 py-5 mb-4">
										<?php do_settings_sections('ar-paper-content'); ?>
									</div>

									<div id="list-item-6" class="bg-white border px-4 py-5 mb-4">
										<?php do_settings_sections('ar-summary-content'); ?>
									</div>

									<div id="list-item-7" class="bg-white border px-4 py-5 mb-4">
										<?php do_settings_sections('ar-summaries-list'); ?>
									</div>
									
									<div id="list-item-7b" class="bg-white border px-4 py-5 mb-4">
										<?php do_settings_sections('ar-entity-list'); ?>
									</div>

									<div id="list-item-15" class="bg-white border px-4 py-5 mb-4">
										<?php do_settings_sections('ar-institutions-list-directory'); ?>
									</div>
									
								</div>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
		<?php
	}

	public function register_shortcodes_settings()
	{
		register_setting('african_research_shortcodes_group', 'african_research_shortcodes_settings', array($this, 'sanitize_shortcodes_settings'));

		$section_array = array(		
			'ar-bibliometrics-shortcode' => array(
				array(
					'id' => 'ar_bibliometrics_shortcode',
					'title' => __('Bibliometrics Page', 'african-research'),
					'fields' => array(
						array('type' => 'shortcode', 'id' => 'shortcode', 'title' => __('Shortcode', 'african-research'), 'callback' => 'shortcode_field', 'args' => array('label_for' => 'ar_get_general_metrics_shortcode', 'shortcode' => array('[ar_get_bibliometrics]'))),
						array('type' => 'drag_metrics', 'id' => 'general_metrics', 'title' => __('Manage Widgets', 'african-research'), 'callback' => 'bibliometrics_drag_metrics_field', 'args' => array('label_for' => 'ar_get_bibliometrics')),
					)
				)
			),
			'ar-author-metrics' => array(
				array(
					'id' => 'author_shortcode',
					'title' => __('Single Author Page', 'african-research'),
					'fields' => array(
						array('type' => 'shortcode', 'id' => 'page_title_name', 'title' => __('Shortcode', 'african-research'), 'callback' => 'shortcode_field', 'args' => array('label_for' => 'ar_get_author_page_title_name', 'shortcode' => array('[ar_get_single_author_page]'))),
						array('type' => 'drag_metrics', 'id' => 'general_metrics', 'title' => __('Manage Widgets', 'african-research'), 'callback' => 'author_drag_metrics_field', 'args' => array('label_for' => 'ar_get_author_general_metrics')),
					)
				)
			),
			'ar-institute-metrics' => array(
				array(
					'id' => 'institute_shortcode',
					'title' => __('Single Institution Page', 'african-research'),
					'fields' => array(
						array('type' => 'shortcode', 'id' => 'page_title_name', 'title' => __('Shortcode', 'african-research'), 'callback' => 'shortcode_field', 'args' => array('label_for' => 'ar_get_institution_page_title_name', 'shortcode' => array('[ar_get_single_institution_page]'))),
						array('type' => 'drag_metrics', 'id' => 'general_metrics', 'title' => __('Manage Widgets', 'african-research'), 'callback' => 'institution_drag_metrics_field', 'args' => array('label_for' => 'ar_get_institution_general_metrics')),
					)
				)
			),
			'ar-get-sponsor' => array(
				array(
					'id' => 'get_sponsor_shortcode',
					'title' => __('Single Sponsor Page', 'african-research'),
					'fields' => array(
						array('type' => 'shortcode', 'id' => 'shortcode', 'title' => __('Shortcode', 'african-research'), 'callback' => 'shortcode_field', 'args' => array('label_for' => 'get_sponsor_shortcode', 'shortcode' => array('[ar_get_single_sponsor_page]'))),
						array('type' => 'drag_metrics', 'id' => 'general_metrics', 'title' => __('Manage Widgets', 'african-research'), 'callback' => 'get_sponsor_drag_metrics_field', 'args' => array('label_for' => 'ar_get_sponsor_metrics')),
					)
				)
			),
			'ar-paper-content' => array(
				array(
					'id' => 'paper_content_shortcode',
					'title' => __('Single Paper Page', 'african-research'),
					'fields' => array(
						array('type' => 'shortcode', 'id' => 'ar_get_single_paper_page', 'title' => __('Shortcode', 'african-research'), 'callback' => 'shortcode_field', 'args' => array('label_for' => 'ar_get_single_paper_page', 'shortcode' => array('[ar_get_single_paper_page]')))
					)
				)
			),
			'ar-summary-content' => array(
				array(
					'id' => 'ai_generated_summary_shortcode',
					'title' => __('Single AI Summary Page', 'african-research'),
					'fields' => array(
						array('type' => 'shortcode', 'id' => 'ar_get_single_ai_summary_page', 'title' => __('Shortcode', 'african-research'), 'callback' => 'shortcode_field', 'args' => array('label_for' => 'ar_get_single_ai_summary_page', 'shortcode' => array('[ar_get_single_ai_summary_page]')))
					)
				)
			),
			'ar-summaries-list' => array(
				array(
					'id' => 'summaries_list_shortcode',
					'title' => __('Publications Search Page', 'african-research'),
					'fields' => array(
						array('type' => 'shortcode', 'id' => 'ar_get_publications_search', 'title' => __('Shortcode', 'african-research'), 'callback' => 'shortcode_field', 'args' => array('label_for' => 'ar_get_publications_search', 'shortcode' => array('[ar_get_publications_search]'))),
					)
				)
			),
			'ar-entity-list' => array(
				array(
					'id' => 'entity_list_shortcode',
					'title' => __('Entities Search Page', 'african-research'),
					'fields' => array(
						array('type' => 'shortcode', 'id' => 'ar_get_entity_search', 'title' => __('Shortcode', 'african-research'), 'callback' => 'shortcode_field', 'args' => array('label_for' => 'ar_get_entity_search', 'shortcode' => array('[ar_get_entity_search]'))),
					)
				)
			),
			'ar-institutions-list-directory' => array(
				array(
					'id' => 'institutions_directory',
					'title' => __('Institutions Directory', 'african-research'),
					'fields' => array(
						array('type' => 'shortcode', 'id' => 'ar_get_institutions_directory_page', 'title' => __('Shortcode', 'african-research'), 'callback' => 'shortcode_field', 'args' => array('label_for' => 'ar_get_institutions_directory_page', 'shortcode' => array('[ar_get_institutions_directory_page]')))
					)
				),
			)
		);

		foreach ($section_array as $grp_key => $grp_value) {

			foreach ($grp_value as $sec_key => $sec_value) {

				add_settings_section($sec_value['id'], $sec_value['title'], array(), $grp_key);

				foreach ($sec_value['fields'] as $field_key => $field_value) {
					$field_args = array(
						'label_for' => $field_value['args']['label_for']
					);
					if (isset($field_value['args']['shortcode'])) {
						$field_args['shortcode'] = $field_value['args']['shortcode'];
						$field_args['class'] = 'ar-shortcode-row';
					}
					if (isset($field_value['args']['exclude_metrics']))	$field_args['exclude_metrics'] = $field_value['args']['exclude_metrics'];

					add_settings_field(
						$field_value['args']['label_for'],
						$field_value['title'],
						array($this, $field_value['callback']),
						$grp_key,
						$sec_value['id'],
						$field_args
					);
				}
			}
		}
	}

	public function shortcode_field($args)
	{
		$shortcodes = (is_array($args['shortcode']) && isset($args['shortcode'])) ? $args['shortcode'] : array(); ?>
		<div class="ar-shortcodes-wrap">
			<?php
			foreach ($shortcodes as $key => $value) { ?>
				<div class="ar-shortcode-wp">
					<b class="ar_shortcode_copy" data-balloon="Click to copy"><?php esc_attr_e($value); ?></b>
				</div>
				<?php
			} ?>
		</div>
		<p><?php echo esc_html__('Insert these shortcodes on any page to display this page.', 'african-research'); ?></p>
		<?php
	}

	public function bibliometrics_drag_metrics_field($args)
	{
		$shortcode_settings = african_research_shortcodes_settings();
		$bibliometrics_metrics = array(
			'common_bibliometrics_stats' => 'General Statistics',
			'common_institutions_cloud' => 'Top Institutions Cloud',
			'common_authors_cloud' => 'Top Authors Cloud',
			'common_research_locations' => 'Research Locations', 
			'common_top_sponsors' => 'Sponsorship Trends',
			'common_top_publications' => 'Most Cited Papers',
			'common_yearly' => 'Yearly Insights',
			'common_study_sustainable_goals' => 'Sustainable Goals',
			'common_study_research_areas' => 'Research Areas Dispersion',
			'common_top_journals' => 'Top Journals'			
		);
		$value = (isset($shortcode_settings[$args['label_for']])) ? array_map('sanitize_text_field', $shortcode_settings[$args['label_for']]) : array();
		?>
		<div class="ar-metrics-field-box" id="<?php esc_attr_e($args['label_for']); ?>">
			<div class="ar-metrics-list">
				<div class="ar-metrics-section ar-disabled">
					<div class="ar-box">
						<input type="checkbox" class="ar-metrics-input ar-check-all"><span class="ar-metrics fw-bold"><?php esc_html_e('Widgets','african-research'); ?></span>
					</div>
				</div>
				<?php
				if (isset($value) && !empty($value)) {
					foreach ($value as $key => $metrics_key) {
						if(isset($bibliometrics_metrics[$metrics_key])) { ?>
							<div class="ar-metrics-section">
								<div class="ar-box">
									<input type="checkbox" class="ar-metrics-input"
										name="african_research_shortcodes_settings[<?php esc_attr_e($args['label_for']); ?>][]"
										value="<?php esc_attr_e($metrics_key); ?>" <?php checked(in_array($metrics_key, $value)); ?>><span
										class="ar-metrics"><?php esc_attr_e($bibliometrics_metrics[$metrics_key]); ?></span>
								</div>
							</div>
							<?php
						}
					}
				}
				foreach ($bibliometrics_metrics as $metrics_key => $metrics_label) {
					if (!in_array($metrics_key, $value)) { ?>
						<div class="ar-metrics-section">
							<div class="ar-box">
								<input type="checkbox" class="ar-metrics-input"
									name="african_research_shortcodes_settings[<?php esc_attr_e($args['label_for']); ?>][]"
									value="<?php esc_attr_e($metrics_key); ?>"><span
									class="ar-metrics"><?php esc_attr_e($metrics_label); ?></span>
							</div>
						</div>
						<?php
					}
				} ?>
			</div>
		</div>
		<?php
	}

	public function author_drag_metrics_field($args)
	{
		$shortcode_settings = african_research_shortcodes_settings();
		$authors_metrics = array(
			'common_bibliometrics_stats' => 'General Statistics',
			'common_profile' => 'Profile Description', 
			'common_top_publications' => 'Most Cited Papers',
			'common_yearly' => 'Yearly Insights',
			'common_author_institutional_spectrum' => 'Institutional Spectrum', 
			'common_study_sustainable_goals' => 'Sustainable Goals',
			'common_study_research_areas' => 'Research Areas Dispersion',
			'common_research_locations' => 'Research Locations',
			'common_top_journals' => 'Top Journals',
			'common_top_sponsors' => 'Sponsorship Trends',
			'linkages_and_clusters' => 'Co-authorships linkages and clusters'
		);
		$value = (isset($shortcode_settings[$args['label_for']])) ? array_map('sanitize_text_field', $shortcode_settings[$args['label_for']]) : array();
		?>
		<div class="ar-metrics-field-box" id="<?php esc_attr_e($args['label_for']); ?>">
			<div class="ar-metrics-list">
				<div class="ar-metrics-section ar-disabled">
					<div class="ar-box">
						<input type="checkbox" class="ar-metrics-input ar-check-all"><span class="ar-metrics fw-bold"><?php esc_html_e('Widgets','african-research'); ?></span>
					</div>
				</div>
				<?php
				if (isset($value) && !empty($value)) {
					foreach ($value as $key => $metrics_key) {
						if(isset($authors_metrics[$metrics_key])) { ?>
							<div class="ar-metrics-section">
								<div class="ar-box">
									<input type="checkbox" class="ar-metrics-input"
										name="african_research_shortcodes_settings[<?php esc_attr_e($args['label_for']); ?>][]"
										value="<?php esc_attr_e($metrics_key); ?>" <?php checked(in_array($metrics_key, $value)); ?>><span
										class="ar-metrics"><?php esc_attr_e($authors_metrics[$metrics_key]); ?></span>
								</div>
							</div>
							<?php
						}
					}
				}
				foreach ($authors_metrics as $metrics_key => $metrics_label) {
					if (!in_array($metrics_key, $value)) { ?>
						<div class="ar-metrics-section">
							<div class="ar-box">
								<input type="checkbox" class="ar-metrics-input"
									name="african_research_shortcodes_settings[<?php esc_attr_e($args['label_for']); ?>][]"
									value="<?php esc_attr_e($metrics_key); ?>"><span
									class="ar-metrics"><?php esc_attr_e($metrics_label); ?></span>
							</div>
						</div>
						<?php
					}
				} ?>
			</div>
		</div>
		<?php
	}

	public function institution_drag_metrics_field($args)
	{
		$shortcode_settings = african_research_shortcodes_settings();
		$institutions_metrics = array(
			'common_bibliometrics_stats' => 'General Statistics',
			'common_profile' => 'Profile Description', 
			'common_authors_cloud' => 'Top Authors Cloud',
			'common_top_publications' => 'Most Cited Papers',
			'common_yearly' => 'Yearly Insights',
			'common_study_sustainable_goals' => 'Sustainable Goals',
			'common_study_research_areas' => 'Research Areas Dispersion',
			'common_research_locations' => 'Research Locations',
			'common_top_journals' => 'Top Journals',
			'common_top_sponsors' => 'Sponsorship Trends'
		);
		$value = (isset($shortcode_settings[$args['label_for']])) ? array_map('sanitize_text_field', $shortcode_settings[$args['label_for']]) : array();
		?>
		<div class="ar-metrics-field-box" id="<?php esc_attr_e($args['label_for']); ?>">
			<div class="ar-metrics-list">
				<div class="ar-metrics-section ar-disabled">
					<div class="ar-box">
						<input type="checkbox" class="ar-metrics-input ar-check-all"><span class="ar-metrics fw-bold"><?php esc_html_e('Widgets','african-research'); ?></span>
					</div>
				</div>
				<?php
				if (isset($value) && !empty($value)) {
					foreach ($value as $key => $metrics_key) {
						if(isset($institutions_metrics[$metrics_key])) { ?>
							<div class="ar-metrics-section">
								<div class="ar-box">
									<input type="checkbox" class="ar-metrics-input"
										name="african_research_shortcodes_settings[<?php esc_attr_e($args['label_for']); ?>][]"
										value="<?php esc_attr_e($metrics_key); ?>" <?php checked(in_array($metrics_key, $value)); ?>><span
										class="ar-metrics"><?php esc_attr_e($institutions_metrics[$metrics_key]); ?></span>
								</div>
							</div>
							<?php
						}
					}
				}
				foreach ($institutions_metrics as $metrics_key => $metrics_label) {
					if (!in_array($metrics_key, $value)) { ?>
						<div class="ar-metrics-section">
							<div class="ar-box">
								<input type="checkbox" class="ar-metrics-input"
									name="african_research_shortcodes_settings[<?php esc_attr_e($args['label_for']); ?>][]"
									value="<?php esc_attr_e($metrics_key); ?>"><span
									class="ar-metrics"><?php esc_attr_e($metrics_label); ?></span>
							</div>
						</div>
						<?php
					}
				} ?>
			</div>
		</div>
		<?php
	}

	public function get_sponsor_drag_metrics_field($args)
	{
		$shortcode_settings = african_research_shortcodes_settings();
		$sponsors_metrics = array(
			'common_bibliometrics_stats' => 'General Statistics',
			'common_profile' => 'Profile Description', 
			'common_authors_cloud' => 'Top Authors Cloud',
			'common_institutions_cloud' => 'Top Institutions Cloud',
			'common_top_publications' => 'Most Cited Papers',
			'common_yearly' => 'Papers per Year',
			'common_study_sustainable_goals' => 'Sustainable Goals',
			'common_study_research_areas' => 'Research Areas Dispersion',
			'common_research_locations' => 'Research Locations',
			'common_top_journals' => 'Top Journals'
		);
		$value = (isset($shortcode_settings[$args['label_for']])) ? array_map('sanitize_text_field', $shortcode_settings[$args['label_for']]) : array();
		?>
		<div class="ar-metrics-field-box" id="<?php esc_attr_e($args['label_for']); ?>">
			<div class="ar-metrics-list">
				<div class="ar-metrics-section ar-disabled">
					<div class="ar-box">
						<input type="checkbox" class="ar-metrics-input ar-check-all"><span class="ar-metrics fw-bold"><?php esc_html_e('Widgets','african-research'); ?></span>
					</div>
				</div>
				<?php
				if (isset($value) && !empty($value)) {
					foreach ($value as $key => $metrics_key) {
						if(isset($sponsors_metrics[$metrics_key])) { ?>
							<div class="ar-metrics-section">
								<div class="ar-box">
									<input type="checkbox" class="ar-metrics-input"
										name="african_research_shortcodes_settings[<?php esc_attr_e($args['label_for']); ?>][]"
										value="<?php esc_attr_e($metrics_key); ?>" <?php checked(in_array($metrics_key, $value)); ?>><span
										class="ar-metrics"><?php esc_attr_e($sponsors_metrics[$metrics_key]); ?></span>
								</div>
							</div>
							<?php
						}
					}
				}
				foreach ($sponsors_metrics as $metrics_key => $metrics_label) {
					if (!in_array($metrics_key, $value)) { ?>
						<div class="ar-metrics-section">
							<div class="ar-box">
								<input type="checkbox" class="ar-metrics-input"
									name="african_research_shortcodes_settings[<?php esc_attr_e($args['label_for']); ?>][]"
									value="<?php esc_attr_e($metrics_key); ?>"><span
									class="ar-metrics"><?php esc_attr_e($metrics_label); ?></span>
							</div>
						</div>
						<?php
					}
				} ?>
			</div>
		</div>
		<?php
	}

	public function sanitize_shortcodes_settings($input)
	{
		$new_input = array();

		if (isset($_REQUEST['_wpnonce']) && wp_verify_nonce($_REQUEST['_wpnonce'], 'african_research_shortcodes_group-options')) {
			foreach ($input as $key => $value) {
				// field name $key
				if (isset($value) && !empty($value)) {
					if (is_array($value)) {
						$new_input[$key] = array_map('sanitize_text_field', $value);
					} else {
						$new_input[$key] = sanitize_text_field($value);
					}
				}
			}
		}

		return $new_input;
	}
}