<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="cata-container">
        <?php
        while ( have_posts() ) :
            the_post();
            
            // Recuperar metadatos
            $duracion = get_post_meta(get_the_ID(), 'Duración', true);
            $precio   = get_post_meta(get_the_ID(), 'Precio', true);
            $lugar    = get_post_meta(get_the_ID(), 'Lugar de Encuentro', true);
            ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class('cata-card'); ?>>
                
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="cata-image">
                        <?php the_post_thumbnail('full'); ?>
                    </div>
                <?php endif; ?>

                <header class="entry-header">
                    <h1><?php the_title(); ?></h1>
                </header>

                <div class="cata-description">
                    <?php the_content(); ?>
                </div>

                <ul class="cata-details">
                    <li>
                        <strong>Duración</strong>
                        <span><?php echo esc_html($duracion ?: 'Consultar'); ?></span>
                    </li>
                    <li class="precio">
                        <strong>Inversión</strong>
                        <span><?php echo esc_html($precio); ?>€</span>
                    </li>
                    <li>
                        <strong>Lugar de encuentro</strong>
                        <span><?php echo esc_html($lugar ?: 'Por confirmar'); ?></span>
                    </li>
                </ul>

                <div class="cata-footer">
                    <a href="#reservar" class="cata-cta">Reservar experiencia</a>
                </div>

            </article>

        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
