<?php
// ============================================================
// semua-tugas.php - Menampilkan Semua Tugas
// Membaca semua data dari tabel todolist dan menampilkannya
// Setiap tugas punya tombol edit dan hapus
// ============================================================
?>

<div class="card shadow-sm">
  <div class="card-header bg-primary text-white">
    <h5 class="mb-0"><i class="fa-solid fa-list me-2"></i> Semua Tugas</h5>
  </div>

  <ul class="list-group list-group-flush">
    <?php
    // Query SELECT untuk mengambil semua data tugas
    // ORDER BY id DESC = tugas terbaru ditampilkan paling atas
    $sql    = "SELECT * FROM todolist ORDER BY id DESC";
    $result = $con->query($sql);

    // num_rows = jumlah baris hasil query
    // Jika tidak ada data, tampilkan pesan kosong
    if ($result->num_rows === 0) {
      echo '<li class="list-group-item text-center text-muted py-4">
              Belum ada tugas. Yuk tambah!
            </li>';
    }

    // fetch_assoc() mengambil satu baris data sebagai array asosiatif
    // Diulang terus sampai semua baris habis
    while ($data = $result->fetch_assoc()) {

      // Cek apakah status tugas ini "selesai" atau bukan
      $selesai = $data['status'] === 'selesai';
    ?>

    <li class="list-group-item">
      <div class="d-flex justify-content-between align-items-start">

        <!-- Informasi tugas: nama, status ikon, tanggal, prioritas -->
        <div>
          <span class="fw-bold <?= $selesai ? 'text-decoration-line-through text-muted' : '' ?>">
            <?php
            // htmlspecialchars() mengubah karakter berbahaya seperti < > & menjadi entitas HTML
            // Ini mencegah serangan XSS (Cross-Site Scripting)
            // Contoh: jika taskname berisi <script>alert('hacked')</script>
            // maka akan ditampilkan sebagai teks biasa, bukan dieksekusi
            echo htmlspecialchars($data['taskname']);
            ?>

            <?php if ($selesai): ?>
              <!-- Ikon centang hijau jika sudah selesai -->
              <span class="badge bg-success ms-1"><i class="fa-solid fa-check"></i></span>
            <?php else: ?>
              <!-- Ikon X merah jika belum selesai -->
              <span class="badge bg-danger ms-1"><i class="fa-solid fa-xmark"></i></span>
            <?php endif; ?>
          </span>

          <div class="mt-1">
            <!-- Badge tanggal -->
            <span class="badge bg-primary me-1">
              <i class="fa-regular fa-calendar me-1"></i>
              <?= htmlspecialchars($data['tanggal']) ?>
            </span>

            <?php
            // Menentukan warna badge berdasarkan prioritas
            // Menggunakan array mapping agar kode lebih singkat
            $warnaPrioritas = [
              'tinggi' => 'danger',   // merah
              'sedang' => 'warning',  // kuning
              'rendah' => 'success',  // hijau
            ];
            // Jika prioritas tidak dikenal, pakai warna abu-abu (secondary)
            $warna = $warnaPrioritas[$data['prioritas']] ?? 'secondary';
            ?>
            <span class="badge bg-<?= $warna ?> text-capitalize">
              <?= htmlspecialchars($data['prioritas']) ?>
            </span>
          </div>
        </div>

        <!-- Tombol Edit dan Hapus -->
        <div class="d-flex gap-1 ms-2">
          <!-- Tombol Edit: membuka modal edit tugas yang sesuai dengan ID -->
          <!-- data-bs-target menggunakan ID tugas agar setiap modal unik -->
          <button class="btn btn-sm btn-warning"
            data-bs-toggle="modal"
            data-bs-target="#modalEdit<?= $data['id'] ?>">
            <i class="fa-regular fa-pen-to-square"></i>
          </button>

          <!-- Tombol Hapus: mengirim ID lewat URL ke fungsiCRUD.php -->
          <!-- onclick="return confirm(...)" memunculkan dialog konfirmasi -->
          <!-- Jika user klik "Cancel", return false akan membatalkan link -->
          <a href="fungsiCRUD.php?hapus=<?= $data['id'] ?>"
            onclick="return confirm('Yakin mau hapus tugas ini?')"
            class="btn btn-sm btn-danger">
            <i class="fa-solid fa-trash"></i>
          </a>
        </div>

      </div>
    </li>

    <!-- ============================================================ -->
    <!-- Modal Edit Tugas                                              -->
    <!-- Dibuat satu modal per tugas menggunakan ID yang unik         -->
    <!-- id="modalEdit<?= $data['id'] ?>" harus cocok dengan          -->
    <!-- data-bs-target="#modalEdit<?= $data['id'] ?>" di tombol edit -->
    <!-- ============================================================ -->
    <div class="modal fade" id="modalEdit<?= $data['id'] ?>" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">

          <div class="modal-header bg-warning">
            <h5 class="modal-title">
              <i class="fa-regular fa-pen-to-square me-1"></i> Edit Tugas
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            <form action="" method="POST">

              <!-- Input hidden: menyimpan ID tugas yang akan diedit -->
              <!-- Tidak terlihat oleh user, tapi dikirim saat form submit -->
              <input type="hidden" name="id" value="<?= $data['id'] ?>">

              <div class="mb-2">
                <label class="form-label">Nama Tugas</label>
                <!-- value diisi data saat ini agar user bisa lihat dan edit -->
                <input type="text" class="form-control" name="taskname"
                  value="<?= htmlspecialchars($data['taskname']) ?>" required>
              </div>

              <div class="mb-2">
                <label class="form-label">Status</label>
                <select class="form-select" name="status" required>
                  <!-- "selected" ditambahkan jika value cocok dengan data saat ini -->
                  <option value="selesai"       <?= $data['status'] === 'selesai'       ? 'selected' : '' ?>>Selesai</option>
                  <option value="belum selesai" <?= $data['status'] === 'belum selesai' ? 'selected' : '' ?>>Belum Selesai</option>
                </select>
              </div>

              <div class="mb-2">
                <label class="form-label">Prioritas</label>
                <select class="form-select" name="prioritas" required>
                  <option value="tinggi" <?= $data['prioritas'] === 'tinggi' ? 'selected' : '' ?>>Tinggi</option>
                  <option value="sedang" <?= $data['prioritas'] === 'sedang' ? 'selected' : '' ?>>Sedang</option>
                  <option value="rendah" <?= $data['prioritas'] === 'rendah' ? 'selected' : '' ?>>Rendah</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" class="form-control" name="tanggal"
                  value="<?= htmlspecialchars($data['tanggal']) ?>" required>
              </div>

              <div class="d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <!-- name="editTugas" digunakan di PHP: isset($_POST["editTugas"]) -->
                <button type="submit" name="editTugas" class="btn btn-warning">
                  <i class="fa-solid fa-save me-1"></i> Simpan
                </button>
              </div>

            </form>
          </div>

        </div>
      </div>
    </div>
    <!-- Akhir modal edit -->

    <?php } // Akhir while loop ?>
  </ul>
</div>
