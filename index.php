<?php 

get_header(); 

if (is_user_logged_in()):

the_content();

endif;

get_footer();

?>
