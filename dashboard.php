<?php
session_start();
include 'layout/header.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<h2>Dashboard</h2>
<p>Selamat datang, <?php echo $_SESSION['username']; ?>!</p>
<a href="logout.php">Logout</a>

<?php include 'layout/footer.php'; ?>
