<?php
/**
 * AKAL CAMPUS CONNECT - Logout Script
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';

logout_user();
set_flash('info', 'You have been successfully signed out of the portal.');
redirect('login.php');
