<?php
$momence_form_code = get_field($args['field_key']);
if ($momence_form_code) {
    // This trusted embed is saved as raw code, as on the individual course pages.
    echo $momence_form_code;
    return;
}
?>
<p class="int-note">No interest form has been added for this course yet.</p>
<a href="mailto:teachertraining@theshala.co.uk?subject=Course%20Enquiry"
   class="<?php echo esc_attr($args['button_class'] ?? 'int-submit'); ?>">Email Us →</a>
