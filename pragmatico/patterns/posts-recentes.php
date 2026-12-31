<?php
/**
 * Title: Posts recentes
 * Slug: pragmatico/posts-recentes
 * Categories: pragmatico
 */
?>
<!-- wp:group {"tagName":"section","anchor":"posts","className":"secao","layout":{"type":"default"}} -->
<section id="posts" class="wp-block-group secao"><!-- wp:group {"className":"titulo-com-link","layout":{"type":"default"}} -->
<div class="wp-block-group titulo-com-link"><!-- wp:heading -->
<h2 class="wp-block-heading">Posts recentes</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/posts/' ) ); ?>">Ver todos</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":1,"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"lista-posts"} -->
<div class="wp-block-query lista-posts"><!-- wp:post-template -->
<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-date {"format":"j M Y"} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Nenhum post encontrado.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
