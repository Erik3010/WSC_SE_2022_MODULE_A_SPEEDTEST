<?php

/**
 * Plugin Name: E5. Get Movie Data
 * Author: Erik
 * Version: 1.0
 */

$file_path = plugin_dir_path(__FILE__) . '/movies.json';

add_action('init', function () {
    register_post_type('movie', [
        'label' => 'Movie',
        'public' => true,
        'supports' => ['title', 'thumbnail', 'custom-fields'],
        'menu_icon' => 'dashicons-video-alt2'
    ]);

    register_taxonomy('genre', 'movie', [
        'hierarchical' => true,
        'labels' => ['name' => 'Genres', 'singular_name' => 'Genre'],
    ]);
});

add_action('add_meta_boxes', function () {
    add_meta_box('movie_meta_data', 'Movie Meta Data', 'movie_meta_box_html_cb', 'movie');
});

function movie_meta_box_html_cb($post)
{
    $popularity = get_post_meta($post->ID, 'popularity', true);
    $release_date = get_post_meta($post->ID, 'release_date', true);
    $runtime = get_post_meta($post->ID, 'runtime', true);
    $vote_average = get_post_meta($post->ID, 'vote_average', true);
    $image_path = get_post_meta($post->ID, 'image_path', true);

?>
    <p>
        <label for="popularity">Popularity</label>
        <input type="text" name="popularity" id="popularity" class="widefat" value="<?= $popularity ?>">
    </p>
    <p>
        <label for="release_date">Release Data</label>
        <input type="date" name="release_date" id="release_date" class="widefat" value="<?= $release_date ?>">
    </p>
    <p>
        <label for="runtime">Runtime</label>
        <input type="text" name="runtime" id="runtime" class="widefat" value="<?= $runtime ?>">
    </p>
    <p>
        <label for="vote_average">Vote Average</label>
        <input type="text" name="vote_average" id="vote_average" class="widefat" value="<?= $vote_average ?>">
    </p>
    <p>
        <label for="image_path">Image Path</label>
        <input type="text" name="image_path" id="image_path" class="widefat" value="<?= $image_path ?>">
    </p>
    <?php
}

add_action('save_post', function ($post_id) {
    $available_post_meta = ['popularity', 'release_date', 'runtime', 'vote_average', 'image_path'];

    foreach ($available_post_meta as $post_meta) {
        if (!isset($_POST[$post_meta])) continue;
        update_post_meta($post_id, $post_meta, $_POST[$post_meta]);
    }
});

add_action('admin_menu', function () {
    add_menu_page('Get Movie Data', 'Get Movie Data', 'manage_options', 'get_movie_data', function () { ?>
        <h1>Get Movie Data</h1>
        <form action="<?= admin_url('admin-post.php') ?>" method="POST" class="wrap">
            <input type="hidden" name="action" value="insert_movies">
            <p class="description">Insert movies.json data to Database</p>
            <button type="submit" class="button button-primary">Save movies post type</button>
        </form>
        <form action="<?= admin_url('admin-post.php') ?>" method="POST" class="wrap">
            <input type="hidden" name="action" value="save_movies_to_json">
            <p class="description">Retrieve data from external API to movies.json file</p>
            <button type="submit" class="button button-secondary">Save movies to movies.json</button>
        </form>
<?php });
});

add_action('admin_post_save_movies_to_json', function () {
    global $file_path;

    $response = wp_remote_get('https://api.themoviedb.org/3/discover/movie?api_key=dcbbef83daaf3c32a6f9aba1b6c83589');
    $json = json_decode(wp_remote_retrieve_body($response));

    $movies = [];
    foreach ($json->results as $result) {
        $movie_response = wp_remote_get("https://api.themoviedb.org/3/movie/{$result->id}?api_key=dcbbef83daaf3c32a6f9aba1b6c83589");
        $movie_json = json_decode(wp_remote_retrieve_body($movie_response));

        $movies[] = $movie_json;
    }

    if (!file_exists($file_path)) touch($file_path);
    file_put_contents($file_path, json_encode($movies, JSON_PRETTY_PRINT));

    wp_redirect(wp_get_referer());
});

add_action('admin_post_insert_movies', function () {
    global $file_path;

    $movies = json_decode(@file_get_contents($file_path)) ?? [];

    foreach ($movies as $movie) {
        $post_id = wp_insert_post([
            'post_title' => $movie->title,
            'post_type' => 'movie',
            'post_status' => 'publish',
            'meta_input' => [
                'popularity' => $movie->popularity,
                'release_date' => $movie->release_date,
                'runtime' => $movie->runtime,
                'vote_average' => $movie->vote_average,
                'image_path' => $movie->poster_path,
            ]
        ]);

        $genres = [];
        foreach ($movie->genres as $genre) {
            $genre_id = term_exists($genre->name, 'genre');
            if (empty($genre_id)) {
                $genre_id = wp_insert_term($genre->name, 'genre');
            }
            $genres[] = (int) $genre_id['term_id'];
        }
        wp_set_object_terms($post_id, $genres, 'genre');
    }

    wp_redirect(wp_get_referer());
});
