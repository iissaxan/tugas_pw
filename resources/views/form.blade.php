@extends('layout.main')

@section('content')
<div class="container py-5">
  <h1 class="text-center mb-4 title-cream">Formulir Biodata Mahasiswa</h1>

  <form class="p-4 border rounded bg-light-cream shadow-md">
    <div class="mb-3">
      <label for="nama" class="form-label">Nama Lengkap</label>
      <input type="text" class="form-control" id="nama" placeholder="Masukkan nama lengkap Anda">
    </div>

    <div class="mb-3">
      <label for="nim" class="form-label">NIM</label>
      <input type="text" class="form-control" id="nim" placeholder="Masukkan NIM Anda">
    </div>

    <div class="mb-3">
      <label for="prodi" class="form-label">Program Studi</label>
      <select id="prodi" class="form-select">
        <option selected disabled>-- Pilih Program Studi --</option>
        <option>Informatika</option>
        <option>Teknik Elektro</option>
        <option>Teknik Metalurgi</option>
        <option>Teknik Mesin</option>
        <option>Teknik Sipil</option>
        <option>Statistika</option>
        <option>Teknik Industri</option>
        <option>Teknik Kimia</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Jenis Kelamin</label>
      <div class="d-flex flex-wrap gap-4">
        <div class="form-check">
          <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_laki" value="Laki-laki">
          <label class="form-check-label" for="jk_laki">Laki-laki</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_perempuan" value="Perempuan">
          <label class="form-check-label" for="jk_perempuan">Perempuan</label>
        </div>
      </div>
    </div>

    <div class="mb-3">
      <label for="hobi" class="form-label">Hobi</label>
      <input type="text" class="form-control" id="hobi" placeholder="Tuliskan hobi Anda">
    </div>

    <div class="mb-3">
      <label for="alamat" class="form-label">Alamat</label>
      <textarea class="form-control" id="alamat" rows="3" placeholder="Masukkan alamat Anda"></textarea>
    </div>

    <div class="text-center">
      <button type="button" class="btn btn-cream-outline px-4">Kirim</button>
    </div>
  </form>
</div>
@endsection
