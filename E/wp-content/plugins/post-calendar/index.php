<?php

/**
 * Plugin Name: E11. Post Calendar
 * Version: 1.0
 * Author: Erik
 */

add_action('admin_menu', function () {
    add_menu_page('Post Calendar', 'Post Calendar', 'manage_options', 'post_calendar', function () {
        $date = date('Y-m');
        $timestamp = strtotime($date);

        $first_day_in_month = date('N', $timestamp);
        $total_days_in_month = date('t', $timestamp);
?>
        <style>
            .calendar table {
                width: 50%;
                border-collapse: collapse;
                background: #fff;
                box-sizing: border-box;
            }

            .calendar thead {
                background: rgba(0, 110, 0, 0.075);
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
                        <td>1</td>
                        <td>2</td>
                        <td>3</td>
                        <td>4</td>
                        <td>5</td>
                        <td>6</td>
                        <td>7</td>
                    </tr>
                </tbody>
            </table>
        </div>
<?php }, 'dashicons-calendar');
});
