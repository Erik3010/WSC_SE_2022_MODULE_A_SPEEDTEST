<?php

/**
 * Plugin Name: E7. Calendar
 * Version: 1.0
 * Author: Erik
 */

add_shortcode('speedtest_calendar', 'render_calendar');

function render_calendar()
{
    $date = @$_GET['date'] ?? date('Y-m');
    $timestamp = strtotime($date);

    $first_day_in_month = date('N', strtotime("$date-01"));
    $total_days_per_month = date('t', $timestamp);

    $total_days_prev_month = date('t', strtotime('-1 month', $timestamp));
?>
    <style>
        h4 {
            margin-bottom: .75rem;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 1.5rem;
        }

        .calendar-container {
            background: #fff;
            padding: 1.25rem;
            border-radius: .25rem;
            border: 1px solid #ddd;
        }

        .btn {
            cursor: pointer;
            text-decoration: none;
            font-size: .875rem;
        }

        .btn-nav {
            background: #ef4f69;
            border: none;
            color: #fff;
            padding: .5rem .75rem;
            border-radius: .25rem;
        }

        .calendar-days {
            padding: .75rem 0;
            text-align: center;
            background: #ef4f69;
            color: #fff;
            font-size: .875rem;
        }

        .calendar-days,
        .calendar-row {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
        }

        .calendar-row:last-child .calendar-date:last-child {
            border-right: 1px solid #ddd;
        }

        .calendar-date {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            height: 60px;
        }

        .calendar-date.muted {
            color: #919191;
        }

        .calendar-dates {
            border: 1px solid #ddd;
        }

        .calendar-dates>.calendar-row+.calendar-row {
            border-top: 1px solid #ddd;
        }

        .calendar-row>.calendar-date+.calendar-date {
            border-left: 1px solid #ddd;
        }
    </style>

    <h4>Calendar</h4>
    <div class="calendar-container">
        <div class="calendar-header">
            <a href="?date=<?= date('Y-m', strtotime('-1 month', $timestamp)) ?>" class="btn btn-nav btn-prev">Prev</a>
            <h4><?= date('F', $timestamp) ?> <?= date('Y', $timestamp) ?></h4>
            <a href="?date=<?= date('Y-m', strtotime('+1 month', $timestamp)) ?>" class="btn btn-nav btn-next">Next</a>
        </div>
        <div class="calendar-content">
            <div class="calendar-days">
                <div>Monday</div>
                <div>Tuesday</div>
                <div>Wednesday</div>
                <div>Thursday</div>
                <div>Friday</div>
                <div>Saturday</div>
                <div>Sunday</div>
            </div>
            <div class="calendar-dates">
                <?php
                $days_in_first_week = 7 - ($first_day_in_month - 1);
                $remaing_weeks = ceil(($total_days_per_month - $days_in_first_week) / 7);
                ?>
                <div class="calendar-row">
                    <?php for ($i = ($first_day_in_month - 1); $i > 0; $i--) : ?>
                        <div class="calendar-date muted"><?= $total_days_prev_month - ($i - 1) ?></div>
                    <?php endfor ?>
                    <?php for ($i = 0; $i < $days_in_first_week; $i++) : ?>
                        <div class="calendar-date"><?= $i + 1 ?></div>
                    <?php endfor; ?>
                </div>
                <?php for ($i = 0; $i < $remaing_weeks; $i++) : ?>
                    <div class="calendar-row">
                        <?php
                        if ($i == $remaing_weeks - 1) :
                            for ($j = 0; $j < 7 - (($days_in_first_week + ($i * 7) + 7) - $total_days_per_month); $j++) :
                                $date = $days_in_first_week + ($i * 7) + ($j + 1); ?>
                                <div class="calendar-date"><?= $date <= $total_days_per_month ? $date : '' ?></div>
                            <?php
                            endfor;
                        else :
                            for ($j = 0; $j < 7; $j++) : $date = $days_in_first_week + ($i * 7) + ($j + 1); ?>
                                <div class="calendar-date"><?= $date <= $total_days_per_month ? $date : '' ?></div>
                        <?php
                            endfor;
                        endif ?>
                    </div>
                <?php endfor ?>
            </div>
        </div>
    </div>
<?php
}
