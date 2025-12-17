<?php
/**
 * Template for displaying search forms
 *
 * @package StarterKit
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="sr-only">
		<span class="screen-reader-text"><?php echo _x( 'Search for:', 'label', 'starterkit' ); ?></span>
	</label>
	<div class="flex gap-2">
		<input type="search" class="search-field flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder', 'starterkit' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
		<button type="submit" class="search-submit bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
			<span class="screen-reader-text"><?php echo _x( 'Search', 'submit button', 'starterkit' ); ?></span>
			<?php esc_html_e( 'Search', 'starterkit' ); ?>
		</button>
	</div>
</form>

