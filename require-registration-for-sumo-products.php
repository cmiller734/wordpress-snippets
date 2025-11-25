<?php
add_filter('sumosubscriptions_is_registration_enabled_for_subscription_purchases', function($bool){
    return false;
}, 10);