<?php 
include 'config.php';
include 'header.php'; 

$pesan = "";
if (isset($_POST['daftar'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
    $fakultas = mysqli_real_escape_string($conn, $_POST['fakultas']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $jenis_kelamin = $_POST['jenis_kelamin'];

    $query = "INSERT INTO pengguna (email, username, password, jurusan, fakultas, alamat, jenis_kelamin) 
              VALUES ('$email', '$username', '$password', '$jurusan', '$fakultas', '$alamat', '$jenis_kelamin')";
    
    if (mysqli_query($conn, $query)) {
        $pesan = "<div class='bg-green-100 text-green-800 p-4 rounded mb-4'>Permohonan pendaftaran Anda berhasil dikirim! Menunggu persetujuan admin.</div>";
    } else {
        $pesan = "<div class='bg-red-100 text-red-800 p-4 rounded mb-4'>Gagal mendaftar: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-lg border border-gray-200">
    <h2 class="text-2xl font-bold text-center text-nuGreen mb-6">Formulir Pendaftaran Anggota</h2>
    <?= $pesan; ?>
    <form action="" method="POST" class="space-y-4">
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Email</label>
            <input type="email" name="email" required class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-nuGreen focus:outline-none">
        </div>
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Username</label>
            <input type="text" name="username" required class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-nuGreen focus:outline-none">
        </div>
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Password</label>
            <input type="password" name="password" required class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-nuGreen focus:outline-none">
        </div>
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Jurusan</label>
            <input type="text" name="jurusan" required class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-nuGreen focus:outline-none">
        </div>
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Fakultas</label>
            <input type="text" name="fakultas" required class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-nuGreen focus:outline-none">
        </div>
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Jenis Kelamin</label>
            <select name="jenis_kelamin" required class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-nuGreen focus:outline-none">
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Alamat</label>
            <textarea name="alamat" required rows="3" class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-nuGreen focus:outline-none"></textarea>
        </div>
        <button type="submit" name="daftar" class="w-full bg-nuGreen text-white py-2 rounded font-bold hover:bg-green-700 transition">Kirim Permohonan</button>
    </form>
</div>

<?php include 'footer.php'; ?>