<?php

/**
 * Plugin Name: E6. Browser Statistic Plugin
 * Name: Erik
 * Version: 1.0
 */

define("OPTION_NAME", 'browser_statistic_data');

function getBrowserV2()
{
    $u_agent = $_SERVER['HTTP_USER_AGENT'];
    $bname = 'Unknown';
    $platform = 'Unknown';
    $version = "";

    //First get the platform?
    if (preg_match('/linux/i', $u_agent)) {
        $platform = 'linux';
    } elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
        $platform = 'mac';
    } elseif (preg_match('/windows|win32/i', $u_agent)) {
        $platform = 'windows';
    }

    // Next get the name of the useragent yes seperately and for good reason
    if (preg_match('/MSIE/i', $u_agent) && !preg_match('/Opera/i', $u_agent)) {
        $bname = 'Internet Explorer';
        $ub = "MSIE";
    } elseif (preg_match('/Firefox/i', $u_agent)) {
        $bname = 'Mozilla Firefox';
        $ub = "Firefox";
    } elseif (preg_match('/OPR/i', $u_agent)) {
        $bname = 'Opera';
        $ub = "Opera";
    } elseif (preg_match('/Chrome/i', $u_agent) && !preg_match('/Edg/i', $u_agent)) {
        $bname = 'Google Chrome';
        $ub = "Chrome";
    } elseif (preg_match('/Safari/i', $u_agent) && !preg_match('/Edg/i', $u_agent)) {
        $bname = 'Apple Safari';
        $ub = "Safari";
    } elseif (preg_match('/Netscape/i', $u_agent)) {
        $bname = 'Netscape';
        $ub = "Netscape";
    } elseif (preg_match('/Edg/i', $u_agent)) {
        $bname = 'Edge';
        $ub = "Edg";
    } elseif (preg_match('/Trident/i', $u_agent)) {
        $bname = 'Internet Explorer';
        $ub = "MSIE";
    }

    // finally get the correct version number
    $known = array('Version', $ub, 'other');
    $pattern = '#(?<browser>' . join('|', $known) .
        ')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
    if (!preg_match_all($pattern, $u_agent, $matches)) {
        // we have no matching number just continue
    }
    // see how many we have
    $i = count($matches['browser']);
    if ($i != 1) {
        //we will have two since we are not using 'other' argument yet
        //see if version is before or after the name
        if (strripos($u_agent, "Version") < strripos($u_agent, $ub)) {
            $version = $matches['version'][0];
        } else {
            $version = $matches['version'][1];
        }
    } else {
        $version = $matches['version'][0];
    }

    // check if we have a number
    if ($version == null || $version == "") {
        $version = "?";
    }

    return array(
        'userAgent' => $u_agent,
        'name'      => $bname,
        'version'   => $version,
        'platform'  => $platform,
        'pattern'    => $pattern
    );
}

function getBrowser()
{
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    $browser_name = "other";

    if (preg_match('/Chrome/i', $user_agent) && !preg_match('/Edg/i', $user_agent)) {
        $browser_name = 'Google Chrome';
    } else if (preg_match('/Firefox/', $user_agent)) {
        $browser_name = 'Mozilla Firefox';
    } else if (preg_match('/Edg/i', $user_agent)) {
        $browser_name = 'Edge';
    }

    return $browser_name;
}

add_action('template_redirect', function () {
    add_option(OPTION_NAME, []);

    $browser = getBrowser();
    $browserName = sanitize_title($browser);

    $options = get_option(OPTION_NAME);
    $options[$browserName]++;

    update_option(OPTION_NAME, $options);
});

add_action('admin_menu', function () {
    add_menu_page('Browser Statistic', 'Browser Statistic', 'manage_options', 'browser_statistic', function () {
        $browsers = get_option(OPTION_NAME);
        $total_hits = array_reduce($browsers, function ($total, $browser) {
            return $total + $browser;
        }, 0);

        $colors = ['google-chrome' => '#44aa44', 'mozilla-firefox' => '#44aaff', 'edge' => '#ffff44', 'other' => '#ff4444'];
        $gradient = [];
        $start = 0;
        foreach ($browsers as $index => $browser) {
            $percentage = $browser / $total_hits * 100;
            $end = $start + $percentage;

            $gradient[] = "{$colors[$index]} {$start}% {$end}%";
            $start += $percentage;
        }
?>
        <style>
            .chart {
                width: 300px;
                height: 300px;
                border-radius: 50%;
                position: relative;
            }

            .labels {
                margin-top: 1rem;
                display: flex;
            }

            .labels .label+.label {
                margin-left: .875rem;
            }

            .label {
                display: flex;
                align-items: center;
            }

            .bg-label {
                width: 20px;
                height: 10px;
                margin-right: .5rem;
            }
        </style>

        <h1>Browser Statistic</h1>
        <div>
            <div class="chart" style="background: conic-gradient(<?= join(', ', $gradient) ?>)"></div>
            <div class="labels">
                <?php foreach (array_keys($colors) as $browser) : ?>
                    <div class="label">
                        <div class="bg-label" style="background: <?= $colors[$browser] ?>"></div>
                        <span><?= $browser ?> (<?= $browsers[$browser] ?? 0 ?>)</span>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
<?php });
});
