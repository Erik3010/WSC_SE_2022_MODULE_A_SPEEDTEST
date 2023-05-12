<?php

class CurrencyExchangeRateWidget extends WP_Widget
{
    public function __construct()
    {
        parent::__construct('currency_widget', 'Currency Exchange Rate Widget', ['description' => 'a widget to show the currency exchange rate']);
    }

    public function widget($args, $instance)
    {
        $file_path = plugin_dir_path(__FILE__) . 'usd.json';
        $currencies = json_decode(@file_get_contents($file_path)) ?? [];

        echo $args['before_widget'] ?>

        <?php
        foreach ($currencies as $code => $currency) {  ?>
            <style>
                .widget-rate-container {
                    margin-bottom: .75rem;
                }

                .widget-rate-heading {
                    margin: 0;
                }
            </style>

            <div class="widget-rate-container">
                <h4 class="widget-rate-heading"><?= $currency->name ?> (<?= $currency->code ?>)</h4>

                <div class="rate-container">
                    <small>Rate</small>
                    <h5 class="widget-rate-heading"><?= $currency->rate ?></h5>
                </div>
            </div>
<?php   }
        echo $args['after_widget'];
    }

    public function form($instance)
    {
    }

    public function update($new_instance, $old_instance)
    {
        return $new_instance;
    }
}
