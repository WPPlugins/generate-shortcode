<?php
/*
Plugin Name: Generate Shortcode
Plugin URI: https://wp-plugins.in/generate-shortcode
Description: Create and Generate your Shortcodes easily, create google adsense shortcodes, unlimited shortcodes, no options and easy to use.
Version: 1.0.0
Author: Alobaidi
Author URI: https://wp-plugins.in
License: GPLv2 or later
*/

/*  Copyright 2016 Alobaidi (email: wp-plugins@outlook.com)

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License, version 2, as 
    published by the Free Software Foundation.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/


defined( 'ABSPATH' ) or die( 'No script kiddies please!' );


function generate_shortcode_plugin_row_meta( $links, $file ) {
	if ( $file == plugin_basename(__FILE__) ) {
		$new_links = array(
							'<a href="https://wp-plugins.in/generate-shortcode" target="_blank">Explanation of Use</a>',
							'<a href="https://wordpress.org/plugins/video-popup/" target="_blank" style="font-weight:700;">Video Popup</a>',
							'<a href="https://wordpress.org/plugins/the-preloader/" target="_blank" style="font-weight:700;">Preloader</a>'
						);
		$links = array_merge( $links, $new_links );
	}
	
	return $links;
}
add_filter( 'plugin_row_meta', 'generate_shortcode_plugin_row_meta', 10, 2 );


function generate_shortcode_the_shortcodes($atts){
	if( !empty($atts['id']) ){

		$post_id = $atts['id'];

		if ( !preg_match('/^[0-9]+$/', $post_id) ) {
			return false;
		}

		$post_status = get_post_field('post_status', $post_id);

		$post_content = get_post_field('post_content', $post_id);

		if( !empty($post_content) and $post_status == 'publish' ){
			ob_start();
			echo do_shortcode($post_content);
			return ob_get_clean();
		}

	}
}
add_shortcode('gen_shortcode', 'generate_shortcode_the_shortcodes');


function generate_shortcode_register_post_type() {
	$labels = array(
					'name'                => _x('Generate Shortcode', 'Generate Shortcode', 'default'),
					'singular_name'       => _x('Generate Shortcode', 'Generate Shortcode', 'default'),
					'menu_name'           => __('Gen Shortcode', 'default'),
					'parent_item_colon'   => __('Parent Shortcode', 'default'),
					'all_items'           => __('All Shortcodes', 'default'),
					'view_item'           => __('View Shortcode', 'default'),
					'add_new_item'        => __('Add New Shortcode', 'default'),
					'add_new'             => __('Add New', 'default'),
					'edit_item'           => __('Edit Shortcode', 'default'),
					'update_item'         => __('Update Shortcode', 'default'),
					'search_items'        => __('Search Shortcode', 'default'),
					'not_found'           => __('Not Found', 'default'),
					'not_found_in_trash'  => __('Not found in Trash', 'default')
				);
	
	$args = array(
				'label'               		=> 'generate_shortcode',
				'description'         		=> 'Create and Generate your Shortcode easily.',
				'labels'              		=> $labels,
				'supports'            		=> array( 'title', 'editor' ),
				'register_meta_box_cb' 		=> 'generate_shortcode_add_custom_post_meta',
				'hierarchical'        		=> false,
				'public'              		=> false,
				'show_ui'             		=> true,
				'show_in_menu'        		=> true,
				'show_in_nav_menus'   		=> true,
				'show_in_admin_bar'   		=> true,
				'can_export'          		=> true,
				'has_archive'         		=> false,
				'exclude_from_search' 		=> true,
				'publicly_queryable'  		=> false,
				'capability_type'     		=> 'post',
				'menu_icon' 				=> 'dashicons-editor-code',
				'rewrite'            		=> array( 'slug' => 'generate_shortcode' ),
				'query_var' 				=> false
			);

	register_post_type( 'generate_shortcode', $args );
}
add_action( 'init', 'generate_shortcode_register_post_type');


function generate_shortcode_add_custom_post_meta() {
    add_meta_box( 'generate_shortcode_meta_box', 'Shortcode', 'generate_shortcode_custom_post_meta_callback', 'generate_shortcode', 'side', 'high', null );
}


function generate_shortcode_custom_post_meta_callback($post){
	$post_id = $post->ID;

	$post_content = get_post_field('post_content', $post_id);

	if( !empty($post_content) ){
		$label = 'Copy this shortcode and paste it into your post, page, or text widget content:';
		$get_the_title = get_the_title($post_id);
		$value = '[gen_shortcode id="'.$post_id .'" title="'.$get_the_title.'"]';
		$color = '#008ec2';
	}else{
		$label = 'Shortcode will be here after the content added:';
		$value = 'Enter shortcode content in the editor.';
		$color = '#d54e21';
	}

    ?>
    	<p><label for="generate_shortcode_input"><?php echo $label; ?><input onClick="this.select();" id="generate_shortcode_input" style="width: 100% !important; cursor: text !important; color: <?php echo $color; ?> !important;" type="text" value="<?php echo esc_attr( $value ); ?>" autocomplete="off"></label></p>
	<?php
}


function generate_shortcode_add_shortcode_column( $columns ) {
	$columns = array(
                    'cb' => true,
                    'title' => 'Title',
                    'generate_shortcode_column' => 'Shortcode'
                );
	return $columns;
}
add_filter( 'manage_edit-generate_shortcode_columns' , 'generate_shortcode_add_shortcode_column' );


function generate_shortcode_add_shortcode_column_content( $column, $post_id ) {
    if ( $column == 'generate_shortcode_column' ){
    	$get_the_title = get_the_title($post_id);
		$value = '[gen_shortcode id="'.$post_id .'" title="'.$get_the_title.'"]';
    	echo '<input onClick="this.select();" style="width: 100% !important; cursor: text !important; color: #008ec2;" type="text" value="'.esc_attr($value).'">';
    }
}
add_action( 'manage_generate_shortcode_posts_custom_column' , 'generate_shortcode_add_shortcode_column_content', 10, 2 );