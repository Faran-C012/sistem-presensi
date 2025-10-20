$file_excel = $_FILES['file_import']['tmp_name'];

    // load file excel
    $spreadsheet = IOFactory::load($file_excel);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();

    // loop data (mulai dari baris ke-2, karena baris pertama biasanya header)
    for ($i = 1; $i < count($rows); $i++) {
        $nim = $rows[$i][0]; // ambil dari kolom pertama (A)
        $nama = $rows[$i][1];
        $no_hp = $rows[$i][2];
        $email = $rows[$i][3];
        $angkatan = $rows[$i][4];

        if (!empty($nim)) {
            // cek dulu kalau nim sudah ada di kelas biar tidak double
            $cek = mysqli_query($conn, "SELECT * FROM tb_mahasiswa
                                        WHERE nim ='$nim'");
            
            $rv = mysqli_num_rows($cek);
            if ($rv == 0) {
                mysqli_query($conn, "INSERT INTO tb_mahasiswa
                                     VALUES ('$nim', '$nama', '$no_hp', '$email '$angkatan') ") or die(mysqli_error($conn));
            }else{
            }
        }
    }
    $_SESSION['sukses'] = "import data berhasil";
    header("Location: ../data_mahasiswa_admin");
exit();