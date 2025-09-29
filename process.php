<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'koneksi.php';

header('Content-Type: application/json');

$category = $_REQUEST['category'] ?? '';
$aksi = $_REQUEST['aksi'] ?? '';
$id = $_REQUEST['id'] ?? null;

if (!in_array($category, ['kelembagaan', 'sumber_daya_manusia', 'sumber_daya_alam', 'prasarana_sarana'])) {
    die(json_encode(['status' => 'error', 'message' => 'Kategori tidak valid.']));
}

switch ($aksi) {
    case 'baca':
        $query_string = $_GET['q'] ?? '';
        $where_clause = '';
        if ($query_string) {
            $query_string = mysqli_real_escape_string($koneksi, $query_string);
            $where_clause = "WHERE `id_rw` LIKE '%$query_string%'";
        }
        
        if ($id) {
            $where_clause = "WHERE `id_rw` = '" . mysqli_real_escape_string($koneksi, $id) . "'";
        }

        $query = "SELECT * FROM `$category` $where_clause";
        $result = mysqli_query($koneksi, $query);
        if (!$result) {
            die(json_encode(['status' => 'error', 'message' => 'Gagal mengambil data: ' . mysqli_error($koneksi)]));
        }
        
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;

    case 'tambah':
        if (!isset($_POST['id_rw'])) {
            die(json_encode(['status' => 'error', 'message' => 'Data id_rw tidak ditemukan.']));
        }
        $id_rw = mysqli_real_escape_string($koneksi, $_POST['id_rw']);

        $check_query = "SELECT COUNT(*) FROM `$category` WHERE `id_rw` = '$id_rw'";
        $check_result = mysqli_query($koneksi, $check_query);
        if ($check_result) {
            $row = mysqli_fetch_array($check_result);
            if ($row[0] > 0) {
                die(json_encode(['status' => 'error', 'message' => 'Data RW ini sudah ada. Gunakan tombol "Ubah" untuk memperbarui.']));
            }
        }

        $query = '';
        if ($category === 'kelembagaan') {
            $jumlah_rt = mysqli_real_escape_string($koneksi, $_POST['jumlah_rt']);
            $pengurus_harian_rw = mysqli_real_escape_string($koneksi, $_POST['pengurus_harian_rw']);
            $seksi_rw = mysqli_real_escape_string($koneksi, $_POST['seksi_rw']);
            $query = "INSERT INTO `kelembagaan` (`id_rw`, `jumlah_rt`, `pengurus_harian_rw`, `seksi_rw`) VALUES ('$id_rw', '$jumlah_rt', '$pengurus_harian_rw', '$seksi_rw')";
        } else if ($category === 'sumber_daya_manusia') {
            $penduduk_laki_laki = mysqli_real_escape_string($koneksi, $_POST['penduduk_laki_laki']);
            $penduduk_perempuan = mysqli_real_escape_string($koneksi, $_POST['penduduk_perempuan']);
            $total_kepala_keluarga = mysqli_real_escape_string($koneksi, $_POST['total_kepala_keluarga']);
            $query = "INSERT INTO `sumber_daya_manusia` (`id_rw`, `penduduk_laki_laki`, `penduduk_perempuan`, `total_kepala_keluarga`) VALUES ('$id_rw', '$penduduk_laki_laki', '$penduduk_perempuan', '$total_kepala_keluarga')";
        } else if ($category === 'sumber_daya_alam') {
            $luas_pemukiman_ha = mysqli_real_escape_string($koneksi, $_POST['luas_pemukiman_ha']);
            $luas_pertanian_ha = mysqli_real_escape_string($koneksi, $_POST['luas_pertanian_ha']);
            $jumlah_sumur_resapan = mysqli_real_escape_string($koneksi, $_POST['jumlah_sumur_resapan']);
            $query = "INSERT INTO `sumber_daya_alam` (`id_rw`, `luas_pemukiman_ha`, `luas_pertanian_ha`, `jumlah_sumur_resapan`) VALUES ('$id_rw', '$luas_pemukiman_ha', '$luas_pertanian_ha', '$jumlah_sumur_resapan')";
        } else if ($category === 'prasarana_sarana') {
            $jalan_aspal_meter = mysqli_real_escape_string($koneksi, $_POST['jalan_aspal_meter']);
            $jumlah_masjid_mushola = mysqli_real_escape_string($koneksi, $_POST['jumlah_masjid_mushola']);
            $jumlah_pos_kamling = mysqli_real_escape_string($koneksi, $_POST['jumlah_pos_kamling']);
            $query = "INSERT INTO `prasarana_sarana` (`id_rw`, `jalan_aspal_meter`, `jumlah_masjid_mushola`, `jumlah_pos_kamling`) VALUES ('$id_rw', '$jalan_aspal_meter', '$jumlah_masjid_mushola', '$jumlah_pos_kamling')";
        } else {
            die(json_encode(['status' => 'error', 'message' => 'Penambahan data untuk kategori ini belum diimplementasikan.']));
        }
        
        if (mysqli_query($koneksi, $query)) {
            echo json_encode(['status' => 'success', 'message' => 'Data berhasil ditambahkan.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan data: ' . mysqli_error($koneksi)]);
        }
        break;

    case 'ubah':
        if (!isset($_POST['id'])) {
            die(json_encode(['status' => 'error', 'message' => 'Data ID tidak ditemukan.']));
        }
        $id_rw = mysqli_real_escape_string($koneksi, $_POST['id']);
        
        $set_clause = [];
        if ($category === 'kelembagaan') {
            $set_clause[] = "`jumlah_rt`='" . mysqli_real_escape_string($koneksi, $_POST['jumlah_rt']) . "'";
            $set_clause[] = "`pengurus_harian_rw`='" . mysqli_real_escape_string($koneksi, $_POST['pengurus_harian_rw']) . "'";
            $set_clause[] = "`seksi_rw`='" . mysqli_real_escape_string($koneksi, $_POST['seksi_rw']) . "'";
        } else if ($category === 'sumber_daya_manusia') {
            $set_clause[] = "`penduduk_laki_laki`='" . mysqli_real_escape_string($koneksi, $_POST['penduduk_laki_laki']) . "'";
            $set_clause[] = "`penduduk_perempuan`='" . mysqli_real_escape_string($koneksi, $_POST['penduduk_perempuan']) . "'";
            $set_clause[] = "`total_kepala_keluarga`='" . mysqli_real_escape_string($koneksi, $_POST['total_kepala_keluarga']) . "'";
        } else if ($category === 'sumber_daya_alam') {
            $set_clause[] = "`luas_pemukiman_ha`='" . mysqli_real_escape_string($koneksi, $_POST['luas_pemukiman_ha']) . "'";
            $set_clause[] = "`luas_pertanian_ha`='" . mysqli_real_escape_string($koneksi, $_POST['luas_pertanian_ha']) . "'";
            $set_clause[] = "`jumlah_sumur_resapan`='" . mysqli_real_escape_string($koneksi, $_POST['jumlah_sumur_resapan']) . "'";
        } else if ($category === 'prasarana_sarana') {
            $set_clause[] = "`jalan_aspal_meter`='" . mysqli_real_escape_string($koneksi, $_POST['jalan_aspal_meter']) . "'";
            $set_clause[] = "`jumlah_masjid_mushola`='" . mysqli_real_escape_string($koneksi, $_POST['jumlah_masjid_mushola']) . "'";
            $set_clause[] = "`jumlah_pos_kamling`='" . mysqli_real_escape_string($koneksi, $_POST['jumlah_pos_kamling']) . "'";
        } else {
            die(json_encode(['status' => 'error', 'message' => 'Perubahan data untuk kategori ini belum diimplementasikan.']));
        }
        
        $query = "UPDATE `$category` SET " . implode(", ", $set_clause) . " WHERE `id_rw`='$id_rw'";

        if (mysqli_query($koneksi, $query)) {
            echo json_encode(['status' => 'success', 'message' => 'Data berhasil diubah.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengubah data: ' . mysqli_error($koneksi)]);
        }
        break;

    case 'hapus':
        if (!isset($_GET['id'])) {
            die(json_encode(['status' => 'error', 'message' => 'Data ID tidak ditemukan.']));
        }
        $id_rw = mysqli_real_escape_string($koneksi, $_GET['id']);
        $query = "DELETE FROM `$category` WHERE `id_rw`='$id_rw'";

        if (mysqli_query($koneksi, $query)) {
            echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data: ' . mysqli_error($koneksi)]);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Aksi tidak valid.']);
        break;
}

mysqli_close($koneksi);
?>