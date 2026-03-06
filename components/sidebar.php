<!-- Ini adalah sidebar yang berada di setiap halaman website khusus admin, digunakan untuk di include nantinya -->
<div id="sidebar-wrapper">
    <div id="menu-text">MENU</div>

    <div class="menu-items">
        <a href="<?= BASE_URL . '/admin/adminPower.php' ?>">Edit Buku</a>
        <a href="<?= BASE_URL . '/admin/return.php' ?>">Data Pengembalian</a>
        <a href="<?= BASE_URL . '/admin/statusPemustaka.php' ?>">Status Peminjaman</a>
        <a href="<?= BASE_URL . '/admin/pemustaka.php' ?>">Data Pemustaka</a>
    </div>

    <!-- Logout di bawah -->
    <a id="logout-btn" href="<?= BASE_URL . '/login/logout.php' ?>">Logout</a>
</div>


