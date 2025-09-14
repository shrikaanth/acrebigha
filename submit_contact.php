<?php
// Updated contact form handler - now uses unified system
// Add form type to POST data
$_POST['form_type'] = 'contact';

// Include the unified form handler
require_once 'unified_form_handler.php';
?>
