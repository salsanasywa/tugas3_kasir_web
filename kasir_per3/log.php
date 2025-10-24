    <?php
// halaman tampil produk
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Produk</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Produk</li>
    </ol>
    <a href="?page=tambah_produk" class="btn btn-primary">+ Tambah Produk</a>
    <hr>
    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Tanggal Login</th>
        </tr>
        <?php
        $q = mysqli_query($koneksi, "SELECT * FROM tb_log_login ORDER BY id DESC");
        $no=1;
        while($d = mysqli_fetch_assoc($q)){
            ?>
            <tr>
                <td><?php echo $no; ?></td>
                <td><?php echo htmlspecialchars($d['username']); ?></td>
                <td><?php echo htmlspecialchars($d['tgl_login']); ?></td>

            </tr>
            <?php
            $no++;
        }
        ?>
    </table>
</div>
