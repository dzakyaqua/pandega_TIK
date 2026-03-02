<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>

  @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body>
  <x-landing.navbar />
  <main class="py-4">
    <div class="container" style="max-width: 760px;">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h1 class="h4 fw-bold mb-1">Form Pendaftaran</h1>
          <p class="text-body-secondary mb-4">Lengkapi data berikut.</p>

          <form class="needs-validation" novalidate>
            <div class="mb-3">
              <label for="name" class="form-label">Nama</label>
              <input name="name" id="name" type="text" class="form-control" required>
              <div class="invalid-feedback">Nama wajib diisi.</div>
            </div>

            <div class="mb-3">
              <label for="asalSekolah" class="form-label">Asal Sekolah</label>
              <input name="asal_sekolah" id="asalSekolah" type="text" class="form-control" required>
              <div class="invalid-feedback">Asal sekolah wajib diisi.</div>
            </div>

            <div class="mb-3">
              <label for="alamat" class="form-label">Alamat</label>
              <input name="alamat" id="alamat" type="text" class="form-control" required>
              <div class="invalid-feedback">Alamat wajib diisi.</div>
            </div>

            <div class="row g-3">
              <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input name="email" id="email" type="email" class="form-control" placeholder="nama@email.com" required>
                <div class="invalid-feedback">Email tidak valid.</div>
              </div>

              <div class="col-md-6">
                <label for="noHP" class="form-label">No HP</label>
                <input name="no_hp" id="noHP" type="tel" class="form-control" placeholder="08xxxxxxxxxx" required>
                <div class="invalid-feedback">No HP wajib diisi.</div>
              </div>
            </div>

            <div class="mt-3">
              <label for="InputSuratIzin" class="form-label">Surat Izin (PDF/JPG/PNG)</label>
              <input name="surat_izin" type="file" class="form-control" id="InputSuratIzin" accept=".pdf,.jpg,.jpeg,.png">
              <div class="form-text">Opsional, maksimal ukuran nanti ditentukan BE.</div>
            </div>

            <div class="mt-3">
              <label for="sosmed" class="form-label">Sosmed</label>
              <input name="sosmed" id="sosmed" type="text" class="form-control" placeholder="Instagram/LinkedIn/TikTok">
            </div>

            <div class="mt-3">
              <label for="PasFoto" class="form-label">Pas Foto (JPG/PNG)</label>
              <input name="pas_foto" type="file" class="form-control" id="PasFoto" accept=".jpg,.jpeg,.png">
            </div>

            <div class="d-flex gap-2 mt-4">
              <button type="submit" class="btn btn-primary">
                Register
              </button>
              {{-- <button type="reset" class="btn btn-outline-secondary">
                Reset
              </button> --}}
            </div>
          </form>

        </div>
      </div>
    </div>
  </main>

  </body>
</html>