<?php
add_action('woocommerce_login_form', function () {
    if (!empty($_POST['login'])) {
        $username = sanitize_user($_POST['username']);
        $password = $_POST['password'];

        if (!username_exists($username) && !email_exists($username)) {
            echo '<ul class="woocommerce-error">
    <li>Unknown username or email address.</li>
</ul>';
        } else {
            $user = wp_authenticate($username, $password);
            if (is_wp_error($user)) {
                $error_codes = $user->get_error_codes();
                if (in_array('incorrect_password', $error_codes)) {
                    echo '<ul class="woocommerce-error">
    <li>Incorrect password. Please try again.</li>
</ul>';
                } elseif (in_array('invalid_username', $error_codes)) {
                    echo '<ul class="woocommerce-error">
    <li>Unknown username or email address.</li>
</ul>';
                } else {
                    // Other login errors
                    foreach ($user->get_error_messages() as $message) {
                        echo '<ul class="woocommerce-error">
    <li>' . esc_html($message) . '</li>
</ul>';
                    }
                }
            }
        }
    }
});
?>