<?php
require('form.php');

$connection = mysqli_connect('localhost', 'root', '', 'form');

if (!$connection) {
    die('Connection failed: ' . mysqli_connect_error());
}

$form = new Form('', 'Input Menu');
$form->add_text_field('nama', 'nama', 'Nama', true);
$form->add_password_field('password', 'password', 'Password', true);
$form->add_radio_field(
    'metode-pembayaran',
    'Metode pembayaran',
    array('cash', 'gopay', 'shopeepay'),
    array('cash', 'gopay', 'shopeepay'),
    array('Cash', 'GoPay', 'ShopeePay'),
    true
);
$form->add_checkbox_field(
    'menu[]',
    'Menu',
    array('ayam-goreng', 'nasi-goreng', 'soto'),
    array('ayam-goreng', 'nasi-goreng', 'soto'),
    array('Ayam Goreng', 'Nasi Goreng', 'Soto')
);
$form->add_select_field(
    'porsi',
    'porsi',
    'Porsi',
    array('hemat', 'standar', 'jumbo'),
    array('Hemat', 'Standar', 'Jumbo'),
    true
);
$form->add_textarea_field('catatan', 'catatan', 'Catatan');

if (isset($_POST['tombol'])) {
    $data = $form->get_data();

    $result = $connection->query('
        INSERT INTO pemesanan(nama, password, metode_pembayaran, porsi, catatan)
        VALUES(
            \'' . $data['nama'] . '\',
            \'' . $data['password'] . '\',
            \'' . $data['metode-pembayaran'] . '\',
            \'' . $data['porsi'] . '\',
            \'' . $data['catatan'] . '\'
        )
        RETURNING id;
    ');

    $pemesanan_id = $result->fetch_assoc()['id'];

    for ($i = 0; $i < count($data['menu']); $i++) {
        $connection->query('
            INSERT INTO detail_pemesanan(pemesanan_id, menu_id)
            VALUES(
                \'' . $pemesanan_id . '\',
                (SELECT id FROM menu WHERE nama = \'' . $data['menu'][$i] . '\')
            );
        ');
    }

    echo '<strong>Pesanan berhasil dikirim!</strong><br>';
    echo '<a href="">Pesan lagi</a>';
} else {
    $form->display_form();
}
