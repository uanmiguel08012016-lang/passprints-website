<?php
// api/logout.php — POST → clears session
require_once '../config/db.php';
session_destroy();
respond(['success' => true]);
