<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$stmt = $conn->prepare("SELECT FullName, Username, Email FROM Accounts WHERE AccountID=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
?>

<link rel="stylesheet" href="../css/style.css">

<div class="container profile-container">
    <h2>My Profile</h2>

    <!-- Separate cards for each field -->
    <div class="profile-card">
        <h4>Full Name</h4>
        <p><?php echo htmlspecialchars($user['FullName']); ?></p>
    </div>

    <div class="profile-card">
        <h4>Username</h4>
        <p><?php echo htmlspecialchars($user['Username']); ?></p>
    </div>

    <div class="profile-card">
        <h4>Email</h4>
        <p><?php echo htmlspecialchars($user['Email']); ?></p>
    </div>

    <!-- Actions -->
    <div class="profile-actions">
        <a href="index.php" class="btn btn-danger">Logout</a>
    </div>
</div>

<style>
.profile-container {
    max-width: 500px;
    margin: 50px auto;
    font-family: Arial, sans-serif;
}

.profile-card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 15px;
    text-align: left;
}

.profile-card h4 {
    margin: 0 0 8px;
    color: #2563eb;
    font-size: 1.1rem;
}

.profile-card p {
    margin: 0;
    font-size: 1rem;
    color: #333;
}

.profile-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

.profile-actions .btn {
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: bold;
    text-decoration: none;
    text-align: center;
}

.btn-primary {
    background: #2563eb;
    color: white;
    border: none;
}

.btn-primary:hover {
    background: #1e40af;
}

.btn-danger {
    background: #dc3545;
    color: white;
    border: none;
}

.btn-danger:hover {
    background: #b02a37;
}
</style>

<?php include 'footer.php'; ?>