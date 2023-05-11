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

        foreach ($currencies as $code => $currency) { ?>
            <div>
                <h1><?= $currency->code ?></h1>
                <p><?= $currency->name ?></p>

                <div class="rate-container">
                    <small>Rate</small>
                    <h2><?= $currency->rate ?></h2>
                </div>
            </div>
<?php }
    }

    public function form($instance)
    {
    }

    public function update($new_instance, $old_instance)
    {
        return $new_instance;
    }
}
