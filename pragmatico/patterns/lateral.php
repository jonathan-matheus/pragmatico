<?php
/**
 * Title: Lateral
 * Slug: pragmatico/lateral
 * Categories: pragmatico
 * Inserter: no
 */
?>
<!-- wp:group {"className":"apresentacao","layout":{"type":"default"}} -->
<div class="wp-block-group apresentacao"><!-- wp:site-title {"level":0,"className":"marca"} /-->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"foto"} -->
<figure class="wp-block-image size-full foto"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/jonathan-matheus.jpg' ) ); ?>" alt="Foto de Jonathan Matheus"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"nome"} -->
<p class="nome">Jonathan Matheus</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cargo"} -->
<p class="cargo">Engenheiro de software full stack em Maceió</p>
<!-- /wp:paragraph -->

<!-- wp:navigation {"overlayMenu":"never","className":"menu","ariaLabel":"Principal"} -->
<!-- wp:navigation-link {"label":"Projetos","url":"<?php echo esc_url( home_url( '/#projetos' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Experiência","url":"<?php echo esc_url( home_url( '/#experiencia' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Posts","url":"<?php echo esc_url( home_url( '/posts/' ) ); ?>","kind":"custom"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"contato","layout":{"type":"default"}} -->
<div class="wp-block-group contato"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:john@pragmatico.dev?subject=Contato%20pelo%20site">Falar comigo</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"email"} -->
<p class="email"><a href="mailto:john@pragmatico.dev">john@pragmatico.dev</a></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"redes"} -->
<ul class="wp-block-list redes"><!-- wp:list-item -->
<li><a href="https://github.com/jonathan-matheus">GitHub</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="https://www.linkedin.com/in/jonathanmatheussilva/">LinkedIn</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="https://www.instagram.com/pragmatico.john/">Instagram</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
