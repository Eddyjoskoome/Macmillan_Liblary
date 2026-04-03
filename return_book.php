<?php
// Students cannot self-return. This endpoint is intentionally disabled.
// Physical returns must be processed by a librarian via branches.php (admin) or admin/dashboard.php
session_start();
header("Location: history.php");
