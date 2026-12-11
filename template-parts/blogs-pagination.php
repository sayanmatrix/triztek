<?php
/**
 * Blogs page: page numbers, and buttons for the previous and next pages.
 *
 * @package triztek
 */

global $wp_query;

$previous = '<span class="pagination__text">' . esc_html__( 'Previous', 'triztek' ) . '</span>';
$next     = '<span class="pagination__text">' . esc_html__( 'Next', 'triztek' ) . '</span>';

// WordPress works out the links, such as /blogs/page/2/, and marks the page you're on.
$links = paginate_links(
	array(
		'mid_size'           => 1,
		'prev_text'          => $previous,
		'next_text'          => $next,
		'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Page', 'triztek' ) . ' </span>',
		'type'               => 'array',
	)
);

// When all the articles fit on one page, there's nothing to show.
if ( ! $links ) {
	return;
}

$current_page = max( 1, (int) get_query_var( 'paged' ) );

// On the first and last pages, the button with nowhere to go stays in its place, grayed out. Screen readers skip it.
if ( 1 === $current_page ) {
	array_unshift( $links, '<span class="prev page-numbers" aria-hidden="true">' . $previous . '</span>' );
}

if ( $current_page >= $wp_query->max_num_pages ) {
	$links[] = '<span class="next page-numbers" aria-hidden="true">' . $next . '</span>';
}
?>
<nav class="pagination" aria-label="<?php esc_attr_e( 'Blog pages', 'triztek' ); ?>">
	<?php echo wp_kses_post( implode( "\n\t", $links ) . "\n" ); ?>
</nav>
