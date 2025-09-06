<?php
/**
 * Plugin Name: My First Plugin
 * Description: Ye mera pehla WordPress plugin hai.
 * Version: 1.0
 * Author: Tumhara Naam
 */

?>


<div class="custom-form">
    <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
        <input type="text" name="your_name" placeholder="Your Name" required>
        <input type="email" name="your_email" placeholder="Your Email" required>
        <input type="number" name="your_number" placeholder="Your number" required>
        <textarea name="your_message" placeholder="Your Message" required></textarea>
        <input type="hidden" name="action" value="submit_custom_form">
        <button type="submit">Send</button>
    </form>
</div>

<?php
    add_action('admin_post_nopriv_submit_custom_form', 'handle_custom_form');
    add_action('admin_post_submit_custom_form', 'handle_custom_form');
function handle_custom_form(){
    $name = sanitize_text_field($_POST['your_name']);
    $email = sanitize_email($_POST['your_email']);
    $message = sanitize_textarea_field($_POST['your_message']);

    // Example: Send email
    wp_mail(get_option('admin_email'), 'New Form Submission', "From: $name <$email>\n\nMessage:\n$message");

    // Redirect or show a message
    wp_redirect(home_url('/thank-you'));
    exit;
}

    ?>