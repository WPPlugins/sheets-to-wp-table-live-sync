<?php


if ( ! function_exists( 'get_wppool_offer' ) ) {

    function get_wppool_offer( $plugin_name = 'Sheets to WP Table Live Sync' ) {

        # Get transient data if available
        $data = get_transient('wppool_offer_data');

        if ( ! $data ) {

            # get remote data from wppool
            $url      = "https://docs.google.com/spreadsheets/export?format=csv&id=1D9ULWJj0f1mnXAE2rCwbVsDcKBTBpohPv9CarLOMJbo&gid=0";
            $response = wp_remote_get($url);

            if ( ! is_wp_error( $response ) ) {

                $response = wp_remote_retrieve_body($response);

                if ( ! empty( $response ) ) {

                    $csv  = array_map( 'str_getcsv', explode( "\n", $response ) );
                    $data = [];

                    for ( $i = 1; $i < count($csv); $i++ ) {
                        if ( !empty( $csv[$i][0] ) ) {
                            $data[$i] = array_combine( $csv[0], $csv[$i] );
                        }
                    }

                    # updates every hour
                    set_transient('wppool_offer_data', $data, HOUR_IN_SECONDS);
                }
            } else {
                $data = false;
            }
        }

        if ( $data && $plugin_name ) {
            $data = array_filter( $data, function ( $item ) use ( $plugin_name ) {
                return $item['plugin'] == $plugin_name;
            });

            if ( ! empty( $data ) ) {
                $data = array_values($data)[0];
            } else {
                $data = false;
            }
        }

        return $data;
    }
}

if ( ! class_exists( '\WPPOOL\Product' ) ) {
    require_once GSWPTS_BASE_PATH . 'includes/lib/wppool.product.php';
}

$tableSync = new \WPPOOL\Product( 'sheets_to_wp_table_live_sync' );
$data      = $tableSync->offer();

$discountPercentage = '';

if ( ! empty( $data ) ) {
    $date = date( 'Y-m-d-H-i', strtotime( $data['counter_time'] ) );
    $date_parts = explode( '-', $date );

    $countdown_time = [
        'year'   => $date_parts[0],
        'month'  => $date_parts[1],
        'day'    => $date_parts[2],
        'hour'   => $date_parts[3],
        'minute' => $date_parts[4]
    ];

    $discountPercentage = $data['discount'];
}
?>


<div class="promo_large" style="opacity: 0; transition: all 0.5s ease-in-out;">
    <div class="promo_inner">

        <div class="popup-box">

            <span class="large_promo_close">
                <?php require GSWPTS_BASE_PATH . 'assets/public/images/promo-close.svg'?>
            </span>

            <div class="popup-header"
                style="background-image: url(<?php echo GSWPTS_BASE_URL . 'assets/public/images/header-bg.svg' ?>)">
                <h2>- <span><?php echo esc_html($discountPercentage) ?></span> %</h2>
            </div>
            <div class="popup-body">
                <img class="layer-image" src="<?php echo GSWPTS_BASE_URL . 'assets/public/images/body-bg.svg' ?>"
                    alt="alternate image" />

                <div class="offer">
                    <h2>get <span><?php echo esc_html($discountPercentage) ?>%</span> off</h2>
                </div>

                <div id="offer_limit" data-limit="<?php echo $data['counter_time']; ?>">
                    <ul>
                        <li>
                            <p class="time">00 <span>:</span></p>
                            <span>Days</span>
                        </li>
                        <li>
                            <p class="time">00 <span>:</span></p>
                            <span>Hours</span>
                        </li>
                        <li>
                            <p class="time">00 <span>:</span></p>
                            <span>Minutes</span>
                        </li>
                        <li>
                            <p class="time">00</p>
                            <span>Seconds</span>
                        </li>
                    </ul>
                </div>

                <a href="https://go.wppool.dev/DoC" target="_blank" class="popup-button">Buy
                    Now</a>
            </div>
        </div>
    </div>
</div>

<style>
#offer_limit ul li {
    background-image: url(<?php echo GSWPTS_BASE_URL . 'assets/public/images/timer-background.svg' ?>)
}
</style>


<?php if (!empty($countdown_time)) {?>
<script>
/* ****** new with fixt tiem ****** */
const offerTime = document.querySelector('#offer_limit').getAttribute('data-limit');
// formage days/hours/minutes/seconds
const newInterval = 3 * 24 * 60 * 60 * 1000;
let countDownTime = new Date(offerTime).getTime();
setInterval(() => {
    let now = new Date().getTime();
    let time = countDownTime - now;
    if (time <= 0) {
        countDownTime = countDownTime + newInterval
    }
}, 1);
setInterval(() => {
    let now = new Date().getTime();
    let time = countDownTime - now;
    let days = Math.floor(time / (1000 * 60 * 60 * 24));
    let hours = Math.floor((time % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    let minutes = Math.floor((time % (1000 * 60 * 60)) / (1000 * 60));
    let seconds = Math.floor((time % (1000 * 60)) / 1000);
    const FormatMe = (n) => (n < 10) ? '0' + n : n;
    if (document.getElementById("offer_limit")) {
        document.getElementById("offer_limit").innerHTML = `
    <ul>
        <li><p class='time'>${FormatMe(days)}  <span>:</span></p> <span>Days</span></li>
        <li><p class='time'>${FormatMe(hours)}  <span>:</span></p> <span>Hours</span></li>
        <li><p class='time'>${FormatMe(minutes)}  <span>:</span></p> <span>Minutes</span></li>
        <li><p class='time'>${FormatMe(seconds)}</p> <span>Seconds</span></li>
    </ul>
    `;
    }
}, 1000);
</script>

<?php }?>