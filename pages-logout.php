<?php
// Secure Logout Script

// Start session
session_start();

// Completely destroy the session
session_unset();     // Remove all session variables
session_destroy();   // Destroy the session

// Clear session cookie
if (ini_get("session.use_cookies")) 
{
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], 
        $params["domain"],
        $params["secure"], 
        $params["httponly"]
    );
}

// Set cache control headers to prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// Redirect using PHP header
header("Location: pages-login.php");
exit();
?>
<script>
    // Clear all browser storage
    localStorage.clear();
    sessionStorage.clear();

    // Multiple redirection methods
    window.location.href = 'pages-login.php';
    window.location.replace('pages-login.php');
    
    // Prevent back button access
    history.pushState(null, null, null);
    window.addEventListener('popstate', function() {
        history.pushState(null, null, null);
    });
</script>