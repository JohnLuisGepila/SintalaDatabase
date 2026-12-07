
<?php

// This setup script must only run through the command line.
if (PHP_SAPI !== "cli") {
    exit("This script can only run from the command line.");
}

require_once __DIR__ . "/../helpers/supabase_request.php";

// CHANGE THESE VALUES BEFORE RUNNING.
$fullName = "System Administrator";
$email = "admin2@example.com";
$password = "ChangeThisPassword123!";

// Check email format.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Invalid email address.\n");
}

// Check password length.
if (strlen($password) < 12) {
    exit("Password must be at least 12 characters.\n");
}

try {

    // Check whether an account already exists.
    $existing = supabaseRequest(
        "GET",
        "users?select=id&email=eq." . rawurlencode($email) . "&limit=1"
    );

    if (!empty($existing["data"])) {
        exit("An account with this email already exists.\n");
    }

    // Hash the password securely.
    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Create the administrator account.
    $result = supabaseRequest(
        "POST",
        "users",
        [
            "full_name" => $fullName,
            "email" => strtolower($email),
            "password_hash" => $passwordHash,
            "role" => "admin",
            "status" => "active"
        ]
    );

    echo "Administrator account created successfully!\n";

} catch (Exception $e) {

    echo "Error: " . $e->getMessage() . "\n";

}

?>
