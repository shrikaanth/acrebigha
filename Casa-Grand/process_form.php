<?php
// Updated Casa Grand form handler - now uses unified system
// Add form type to POST data
$_POST['form_type'] = 'casa_grand';

// Include the unified form handler from parent directory
require_once '../unified_form_handler.php';
?>