<?php

/**
 * Plugin Name: E11. Post Calendar
 * Version: 1.0
 * Author: Erik
 */

$posts = get_posts(['m' => date('Ym')]);
$base_date = date('Y-m');
$timestamp = strtotime($base_date);

function getPosts($date)
{
    global $posts, $base_date;
    return array_filter($posts, function ($post) use ($base_date, $date) {
        return date('Y-m-d', strtotime($post->post_date)) === date('Y-m-d', strtotime("$base_date-$date"));
    });
}

function getPostsTime($posts)
{
    return join("\n", array_map(function ($post) {
        return $post->post_date;
    }, $posts));
}

add_action('admin_menu', function () use ($base_date, $timestamp) {
    add_menu_page('Post Calendar', 'Post Calendar', 'manage_options', 'post_calendar', function () use ($base_date, $timestamp) {
        $first_day_in_month = date('N', $timestamp);
        $total_days_in_month = date('t', $timestamp);

        $days_in_first_week = 7 - ($first_day_in_month - 1);
?>
        <style>
            .calendar table {
                width: 50%;
                border-collapse: collapse;
                background: #fff;
                box-sizing: border-box;
            }

            .calendar thead {
                background: rgba(0, 0, 0, 0.075);
            }

            .calendar table,
            .calendar th,
            .calendar td {
                border: 1px solid #dee2e6;
            }

            .calendar th,
            .calendar td {
                padding: .3rem;
                text-align: center;
            }
        </style>

        <h1>Post Calendar</h1>
        <div class="calendar wrap">
            <table>
                <thead>
                    <tr>
                        <th>M</th>
                        <th>T</th>
                        <th>W</th>
                        <th>T</th>
                        <th>F</th>
                        <th>S</th>
                        <th>S</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <?php if ($first_day_in_month - 1 > 0) : ?>
                            <td colspan="<?= $first_day_in_month - 1 ?>"></td>
                        <?php endif ?>
                        <?php for ($i = 0; $i < $days_in_first_week; $i++) : ?>
                            <td><?= $i + 1 ?></td>
                        <?php endfor; ?>
                    </tr>
                    <?php for ($i = 0; $i < ceil((($total_days_in_month - $days_in_first_week) / 7)); $i++) : ?>
                        <tr>
                            <?php for ($j = 0; $j < 7; $j++) :
                                $date = ($days_in_first_week + 1) + ($i * 7) + $j;
                                $display_date = $date > $total_days_in_month ? '' : $date ?>
                                <td>
                                    <?php
                                    $posts_in_date = getPosts($date);
                                    if ($posts_in_date) :
                                        $ts = strtotime("$base_date-$date");
                                        $archive_permalink = home_url(date('Y', $ts) . '/' . date('m', $ts) . '/' . date('d', $ts));
                                    ?>
                                        <a href="<?= $archive_permalink ?>" title="<?= getPostsTime($posts_in_date) ?>"><?= $display_date ?></a>
                                    <?php else : ?>
                                        <?= $display_date ?>
                                    <?php endif ?>
                                </td>
                            <?php endfor ?>
                        </tr>
                    <?php endfor ?>
                </tbody>
            </table>
        </div>
<?php }, 'dashicons-calendar');
});
