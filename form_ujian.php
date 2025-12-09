<?php
include 'config.php'; 

$nama_lengkap = '';
$nis = '';
$kelas = '';
$jurusan = '';
$id = '';
$aksi = 'Save'; 

if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $sql = "SELECT * FROM siswa WHERE id = '$edit_id'";
    $result = mysqli_query($koneksi, $sql);
    if ($data = mysqli_fetch_array($result)) {
        $id = $data['id'];
        $nama_lengkap = $data['nama_lengkap'];
        $nis = $data['nis'];
        $kelas = $data['kelas'];
        $jurusan = $data['jurusan'];
        $aksi = 'Update';
    }
}

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM siswa WHERE id = '$delete_id'";
    mysqli_query($koneksi, $sql);
    header("location:form_ujian.php");
    exit;
}

if (isset($_POST['aksi'])) {
    $id_post = mysqli_real_escape_string($koneksi, $_POST['id']);
    $nama_lengkap_post = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $nis_post = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $kelas_post = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $jurusan_post = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    if ($_POST['aksi'] == 'Simpan') {
        $sql = "INSERT INTO siswa (nama_lengkap, nis, kelas, jurusan) 
                VALUES ('$nama_lengkap_post', '$nis_post', '$kelas_post', '$jurusan_post')";
    } else {
        $sql = "UPDATE siswa SET 
                nama_lengkap='$nama_lengkap_post', 
                nis='$nis_post', 
                kelas='$kelas_post', 
                jurusan='$jurusan_post' 
                WHERE id='$id_post'";
    }
    
    mysqli_query($koneksi, $sql);
    header("location:form_ujian.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Aplikasi Ujian</title>
</head>
<body>
    <h2>Form Data Siswa</h2>
    
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <label>Nama Lengkap:</label><br>
        <input type="text" name="nama_lengkap" value="<?php echo $nama_lengkap; ?>" required><br><br>
        <label>NIS:</label><br>
        <input type="text" name="nis" value="<?php echo $nis; ?>" required><br><br>
        <label>Kelas:</label><br>
        <input type="text" name="kelas" value="<?php echo $kelas; ?>" required><br><br>
        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" value="<?php echo $jurusan; ?>" required><br><br>
        <input type="submit" name="aksi" value="<?php echo $aksi; ?>">
        <?php if ($aksi == 'Update'): ?>
            <a href="form_ujian.php">Batalkan</a>
        <?php endif; ?>
    </form>

    <hr>
    <h2>Data Tabel Siswa</h2>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>NIS</th>
            <th>Kelas</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY id DESC");
        while ($data = mysqli_fetch_array($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $data['nama_lengkap']; ?></td>
            <td><?php echo $data['nis']; ?></td>
            <td><?php echo $data['kelas']; ?></td>
            <td><?php echo $data['jurusan']; ?></td>
            <td>
              <a style="background-color: yellow; color: black; padding: 5px 10px; text-decoration: none; border: 1px solid #ccc; border-radius: 3px;" 
                   href="?edit_id=<?php echo $data['id']; ?>">Edit</a> 
                
                <a style="background-color: red; color: white; padding: 5px 10px; text-decoration: none; border: 1px solid #ccc; border-radius: 3px;" 
                   href="?delete_id=<?php echo $data['id']; ?>" onclick="return confirm('Yakin hapus data ini?')">Delete</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>