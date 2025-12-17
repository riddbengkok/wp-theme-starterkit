<?php
/**
 * The sidebar containing the main widget area
 *
 * @package StarterKit
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside id="secondary" class="widget-area w-full md:w-80">
	<div class="sticky top-8">
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	</div>
</aside><!-- #secondary -->

