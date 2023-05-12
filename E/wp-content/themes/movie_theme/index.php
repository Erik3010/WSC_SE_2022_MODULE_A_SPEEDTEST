<?= get_header() ?>

<main>
    <div class="container">
        <?= do_shortcode('[speedtest_calendar]') ?>
    </div>

    <div class="container">
        <div class="app-container">
            <h1 class="title">Movie List</h1>
            <div class="search-area">
                <form method="GET" autocomplete="off">
                    <input type="text" name="search" id="search" value="<?= $_GET['search'] ?>">
                    <button>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#fff" class="bi bi-search" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" />
                        </svg>
                    </button>
                </form>
            </div>
            <div class="movie-container">
                <?php
                $query = new WP_Query([
                    'posts_per_page' => -1,
                    'post_type' => 'movie',
                    'orderby' => 'meta_value_num',
                    'metakey' => 'popularity',
                    'order' => 'desc',
                    's' => $_GET['search'],
                ]);
                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post(); ?>
                        <div class="card">
                            <div class="card-img">
                                <img src="https://image.tmdb.org/t/p/w500/<?= get_post_meta(get_the_ID(), 'image_path', true) ?>" alt="<?= get_the_title() ?>">
                            </div>
                            <div class="card-content">
                                <h4><?= get_the_title() ?></h4>
                                <div class="item">
                                    <div class="item-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="#242424" class="bi bi-fire" viewBox="0 0 16 16">
                                            <path d="M8 16c3.314 0 6-2 6-5.5 0-1.5-.5-4-2.5-6 .25 1.5-1.25 2-1.25 2C11 4 9 .5 6 0c.357 2 .5 4-2 6-1.25 1-2 2.729-2 4.5C2 14 4.686 16 8 16Zm0-1c-1.657 0-3-1-3-2.75 0-.75.25-2 1.25-3C6.125 10 7 10.5 7 10.5c-.375-1.25.5-3.25 2-3.5-.179 1-.25 2 1 3 .625.5 1 1.364 1 2.25C11 14 9.657 15 8 15Z" />
                                        </svg>
                                    </div>
                                    <span><?= get_post_meta(get_the_ID(), 'popularity', true) ?></span>
                                </div>
                                <div class="item">
                                    <div class="item-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
                                            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z" />
                                        </svg>
                                    </div>
                                    <span><?= get_post_meta(get_the_ID(), 'release_date', true) ?></span>
                                </div>
                                <div class="item">
                                    <div class="item-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-alarm" viewBox="0 0 16 16">
                                            <path d="M8.5 5.5a.5.5 0 0 0-1 0v3.362l-1.429 2.38a.5.5 0 1 0 .858.515l1.5-2.5A.5.5 0 0 0 8.5 9V5.5z" />
                                            <path d="M6.5 0a.5.5 0 0 0 0 1H7v1.07a7.001 7.001 0 0 0-3.273 12.474l-.602.602a.5.5 0 0 0 .707.708l.746-.746A6.97 6.97 0 0 0 8 16a6.97 6.97 0 0 0 3.422-.892l.746.746a.5.5 0 0 0 .707-.708l-.601-.602A7.001 7.001 0 0 0 9 2.07V1h.5a.5.5 0 0 0 0-1h-3zm1.038 3.018a6.093 6.093 0 0 1 .924 0 6 6 0 1 1-.924 0zM0 3.5c0 .753.333 1.429.86 1.887A8.035 8.035 0 0 1 4.387 1.86 2.5 2.5 0 0 0 0 3.5zM13.5 1c-.753 0-1.429.333-1.887.86a8.035 8.035 0 0 1 3.527 3.527A2.5 2.5 0 0 0 13.5 1z" />
                                        </svg>
                                    </div>
                                    <span><?= get_post_meta(get_the_ID(), 'runtime', true) ?></span>
                                </div>
                                <div class="item">
                                    <div class="item-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-star" viewBox="0 0 16 16">
                                            <path d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 3.522-3.356c.33-.314.16-.888-.282-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73zm4.905-2.767-3.686 1.894.694-3.957a.565.565 0 0 0-.163-.505L1.71 6.745l4.052-.576a.525.525 0 0 0 .393-.288L8 2.223l1.847 3.658a.525.525 0 0 0 .393.288l4.052.575-2.906 2.77a.565.565 0 0 0-.163.506l.694 3.957-3.686-1.894a.503.503 0 0 0-.461 0z" />
                                        </svg>
                                    </div>
                                    <span><?= get_post_meta(get_the_ID(), 'vote_average', true) ?></span>
                                </div>
                                <div class="genres">
                                    <?php
                                    $terms = get_the_terms(get_the_ID(), 'genre');
                                    foreach ($terms as $term) : ?>
                                        <span class="badge"><?= $term->name ?></span>
                                    <?php endforeach ?>
                                </div>
                            </div>
                        </div>
                <?php
                    endwhile;
                endif;
                wp_reset_postdata()  ?>
            </div>
        </div>

        <aside>
            <h1 class="sidebar-title">Sidebar</h1>
            <?php if (is_active_sidebar('sidebar-widget')) : ?>
                <div class="sidebar-widget">
                    <?php dynamic_sidebar('sidebar-widget'); ?>
                </div>
            <?php endif; ?>
        </aside>

        <header>
            <?php if (get_theme_mod('wsc_image')) : ?>
                <img src="<?= get_theme_mod('wsc_image', 'https://placehold.co/600x400') ?>" alt="<?= get_theme_mod('wsc_header_title') ?>">
            <?php else :  ?>
                <div></div>
            <?php endif  ?>
            <div class="header-content">
                <h1><?= get_theme_mod('wsc_header_title', '') ?></h1>
                <p><?= get_theme_mod('wsc_header_desc', '') ?></p>
                <button class="btn btn-primary">View Post</button>
            </div>
        </header>
        <div class="post-container">
            <?php
            $query = new WP_Query(['posts_per_page' => -1,]);
            if ($query->have_posts()) :
                while ($query->have_posts()) : $query->the_post()
            ?>
                    <div class="post-card">
                        <h2><?= get_the_title() ?></h2>
                        <p><?= get_the_excerpt() ?></p>
                        <div class="hidden-content" id="content-<?= get_the_ID() ?>"><?= get_the_content() ?></div>
                        <button class="btn btn-primary btn-modal" data-id="<?= get_the_ID() ?>" data-title="<?= get_the_title() ?>">View Post</button>
                    </div>
            <?php endwhile;
            endif;
            wp_reset_postdata(); ?>
        </div>

        <div class="modal-overlay">
            <div class="modal">
                <div class="modal-header">
                    <h3>ModalHeader</h3>
                </div>
                <div class="modal-content">
                    content
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary btn-close">Close</button>
                </div>
            </div>
        </div>
    </div>
</main>

<?= get_footer() ?>