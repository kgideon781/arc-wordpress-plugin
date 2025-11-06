<?php
/**
 * The file that defines the common plugin functions
 *
 * A common definition that includes functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://research-nexus.net/
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/includes
 */

# Get Connection options
function african_research_api_settings( $key = '' ) {
    $ar_api_settings = get_option( 'african_research_api_settings', array() );

    if(isset($key) && !empty($key)) {
        if(isset($ar_api_settings[$key])) {
            return sanitize_text_field($ar_api_settings[$key]);
        }
    }

    return $ar_api_settings;
}

# Get Visual options
function african_research_visual_settings( $key = '' ) {
    
	$defaults = array(
		'main_color_accent' => '#88DC4B',
        'main_color_link' => '#1a0dab',
        'main_color_linkhover' => '#1e73be',
        'color_chart_01' => '#643DC8',
        'color_chart_02' => '#C70039',
        'color_chart_03' => '#900C3F',
        'color_chart_04' => '#581845',
        'color_chart_05' => '#DAF7A6',
        'color_chart_06' => '#FFC300',
        'color_chart_07' => '#44D7B6',
        'color_chart_08' => '#4A235A',
        'color_chart_09' => '#154360',
        'color_chart_10' => '#1ABC9C',
        'widget_size_title' => '42',
        'widget_color_title' => '#000000',
        'widget_size_subtitle' => '24',
        'widget_color_subtitle' => '#000000',
    );
    $ar_visual_settings = get_option( 'african_research_visual_settings', $defaults );
	$ar_visual_settings = array_merge($ar_visual_settings, array_diff_key($defaults, $ar_visual_settings));

    if(isset($key) && !empty($key)) {
        if(isset($ar_visual_settings[$key])) {
            return sanitize_text_field($ar_visual_settings[$key]);
        }
    }

    return $ar_visual_settings;
}


# get charts colors
function ar_get_charts_colors_array() {
    
    # defaults    
    $defaults = array(
        'color_chart_01' => '#FF4560',
        'color_chart_02' => '#4CAF50',
        'color_chart_03' => '#F86624',
        'color_chart_04' => '#5A2A27',
        'color_chart_05' => '#000000',
        'color_chart_06' => '#3F51B5',
        'color_chart_07' => '#2B908F',
        'color_chart_08' => '#00E396',
        'color_chart_09' => '#A300D6',
        'color_chart_10' => '#2E294E',
    );
	
    $ar_visual_settings = get_option( 'african_research_visual_settings', $defaults );
    
    # charts colors
    $chart_color_prefix = 'color_chart_';
    $chart_colors = array_filter($ar_visual_settings, function($key) use ($chart_color_prefix) {
        return strncmp($key, $chart_color_prefix, strlen($chart_color_prefix)) === 0;
    }, ARRAY_FILTER_USE_KEY);
    
    # extract only the color values
    $color_values = array_values($chart_colors);
	    
    # return array
    if(is_array($color_values) && count($color_values) > 0) {
        return $color_values;
    }
}



# Shortcodes options
function african_research_shortcodes_settings( $key = '' ) {
    $defaults = array('ar_get_bibliometrics' => array('common_bibliometrics_stats'));
    $ar_shortcodes_settings = get_option( 'african_research_shortcodes_settings', $defaults );

    if(isset($key) && !empty($key)) {
        if(isset($ar_shortcodes_settings[$key])) {
            if(is_array($ar_shortcodes_settings[$key])) {
                return array_map( 'sanitize_text_field', $ar_shortcodes_settings[$key] );
            } else {
                return sanitize_text_field($ar_shortcodes_settings[$key]);
            }
        } else {
            return array();
        }
    }
    return $ar_shortcodes_settings;
}

# Custom CSS options
function african_research_custom_css() {
    return get_option( 'african_research_custom_css', array() );
}

# Custom JS options
function african_research_custom_js() {
    return get_option( 'african_research_custom_js', array() );
}

# Code Embed options
function african_research_code_embed() {
    return get_option( 'african_research_code_embed', array() );
}

# get page url by specifying a slug
function ar_get_page_link_by_slug($slug) {
    $args = array(
        'name'        => $slug,
        'post_type'   => 'page',
        'numberposts' => 1,
        'post_status' => 'publish',
    );

    $posts = get_posts($args);
    if ($posts) { return get_page_link($posts[0]->ID); }
    return null;
}

# sanitize array
function ar_sanitize_array($arr) {
	if(is_array($arr)) {
		foreach($arr as $k=>$v) {
			$arr[$k] = sanitize_text_field($v);
		}
	}
	return $arr;
}

# enqueue styles & scritps on specific shortcodes response
