<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$errors = [];
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $name = post('name');
    $email = post('email');
    $phone = post('phone');
    $nid = post('nid');
    $user_type = post('user_type');
    $password = (string) ($_POST['password'] ?? '');
    $confirm_password = (string) ($_POST['confirm_password'] ?? '');

    // Validations
    if (empty($name)) $errors[] = "Name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email is required.";
    if (empty($phone)) $errors[] = "Phone number is required.";
    if (empty($nid)) $errors[] = "NID is required.";
    // Only these two can be chosen here. Without this check anyone could register as an admin.
    if (!in_array($user_type, ['renter', 'owner'], true)) $errors[] = "Please select user type.";
    if (!csrf_ok()) $errors[] = "Your session expired. Please try again.";
    if (empty($password) || strlen($password) < 6) $errors[] = "Password must be at least 6 characters long.";
    if ($password !== $confirm_password) $errors[] = "Passwords do not match.";

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) $errors[] = "This email is already registered.";
    $stmt->close();

    // NID Verification
    $is_nid_verified = verifyNID($nid);
    if (!$is_nid_verified) {
        $errors[] = "The provided NID is not valid.";
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, nid, user_type, nid_verified) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $nid_verified_int = $is_nid_verified ? 1 : 0;
        $stmt->bind_param("ssssssi", $name, $email, $hashed_password, $phone, $nid, $user_type, $nid_verified_int);

        if ($stmt->execute()) {
            $success_message = "Registration successful! You can now <a href='login.php'>log in</a>.";
        } else {
            $errors[] = "Something went wrong. Please try again later.";
        }
        $stmt->close();
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">Create an Account</h2>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <p class="mb-0"><?php echo $error; ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success_message): ?>
                        <div class="alert alert-success"><?php echo $success_message; ?></div>
                    <?php else: ?>
                        <form action="signup.php" method="post">
                            <?php echo csrf_field(); ?>
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo h($name ?? ''); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo h($email ?? ''); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo h($phone ?? ''); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="nid" class="form-label">NID Number</label>
                                <input type="text" class="form-control" id="nid" name="nid" value="<?php echo h($nid ?? ''); ?>" required>
                                <div id="nid_status" class="form-text mt-1"></div>
                            </div>
                             <div class="mb-3">
                                <label class="form-label">Register as</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="user_type" id="type_renter" value="renter" checked>
                                    <label class="form-check-label" for="type_renter">Renter</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="user_type" id="type_owner" value="owner" <?php echo ($user_type ?? '') === 'owner' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="type_owner">Property Owner</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Sign Up</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>