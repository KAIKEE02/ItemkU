<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('/itemku/php/login.php');
}

$user = getCurrentUser();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $userId = $_SESSION['user_id'];

    if (empty($fullName)) {
        $errors[] = "Full name is required";
    }

    if (empty($errors)) {
        $query = "UPDATE users SET full_name = '$fullName', phone = '$phone', address = '$address' WHERE id = $userId";

        if ($conn->query($query)) {
            $_SESSION['success_message'] = "Profile updated successfully";
            redirect('/itemku/php/profile.php');
        } else {
            $errors[] = "Failed to update profile";
        }
    }
}

$pageTitle = "My Profile";
include 'includes/header.php';
?>

<main>
    <section class="profile-page">
        <div class="container">
            <h1 class="page-title">My Profile</h1>

            <?php if (!empty($errors)): ?>
                <div class="error-box">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="profile-layout">
                <div class="profile-sidebar">
                    <div class="profile-avatar">
                        <div class="avatar-circle">👤</div>
                        <h2><?php echo htmlspecialchars($user['username']); ?></h2>
                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>

                    <div class="profile-menu">
                        <a href="/itemku/php/profile.php" class="active">Profile Settings</a>
                        <a href="/itemku/php/orders.php">My Orders</a>
                        <a href="/itemku/php/logout.php">Logout</a>
                    </div>
                </div>

                <div class="profile-content">
                    <h2>Edit Profile</h2>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="full_name" required value="<?php echo htmlspecialchars($user['full_name']); ?>">
                        </div>

                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="address" rows="4"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>

                        <button type="submit" class="btn-submit">Update Profile</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.profile-page {
    padding: 40px 0;
    min-height: 80vh;
}

.profile-layout {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 30px;
}

.profile-sidebar {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    height: fit-content;
}

.profile-avatar {
    text-align: center;
    padding-bottom: 30px;
    border-bottom: 2px solid #f0f0f0;
    margin-bottom: 20px;
}

.avatar-circle {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    margin: 0 auto 15px;
    color: white;
}

.profile-avatar h2 {
    color: #333;
    margin-bottom: 5px;
}

.profile-avatar p {
    color: #666;
    font-size: 14px;
}

.profile-menu {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.profile-menu a {
    padding: 12px 20px;
    text-decoration: none;
    color: #333;
    border-radius: 8px;
    transition: all 0.3s;
}

.profile-menu a:hover,
.profile-menu a.active {
    background: #667eea;
    color: white;
}

.profile-content {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.profile-content h2 {
    color: #667eea;
    margin-bottom: 30px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 2px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
}

.form-group input[readonly] {
    background: #f5f5f5;
    cursor: not-allowed;
}

.btn-submit {
    background: #667eea;
    color: white;
    padding: 15px 40px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

.btn-submit:hover {
    background: #5568d3;
}

@media (max-width: 768px) {
    .profile-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
