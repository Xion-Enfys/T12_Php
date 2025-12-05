<?php
session_start();
include 'layout/header.php';
include 'service/database.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query cek username
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $data  = mysqli_fetch_assoc($query);

    // Jika username ditemukan dan password benar
    if ($data && password_verify($password, $data['password'])) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<p style='color:red; text-align:center;'>Login gagal! Username atau password salah.</p>";
    }
}
?>

<div class="container">
    <h2 class="text-center">Login</h2>

    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Login</button>
    </form>
</div>

<?php include 'layout/footer.php'; ?>
