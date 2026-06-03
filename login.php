<?php
session_start();
include 'config.php';
include 'header.php';

$error = "";
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username'");
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_login'] = true;
            header("Location: admin/dashboard.php");
            exit;
        }
    }
    $error = "Username atau Password salah!";
}
?>
<div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow-md mt-10">
    <h2 class="text-2xl font-bold text-center text-nuGreen mb-6">Login Admin Dashboard</h2>
    <?php if($error): ?>
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4 text-center"><?= $error; ?></div>
    <?php endif; ?>
    <form action="" method="POST" class="space-y-4">
        <div>
            <label class="block text-gray-700">Username</label>
            <input type="text" name="username" required class="w-full border p-2 rounded">
        </div>
        <div>
            <label class="block text-gray-700">Password</label>
            <input type="password" name="password" required class="w-full border p-2 rounded">
        </div>
        <button type="submit" name="login" class="w-full bg-nuGreen text-white py-2 rounded font-bold hover:bg-green-700">Login</button>
    </form>
</div>
<?php include 'footer.php'; ?>