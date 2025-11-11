@extends('layout.main')

@section('content')
<div class="container py-5">
  <h1 class="text-center mb-4 title-cream">Daftar Data Mahasiswa</h1>

  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle table-cream text-center">
      <thead class="table-header-cream">
        <tr>
          <th>Nama</th>
          <th>NIM</th>
          <th>Program Studi</th>
          <th>Jenis Kelamin</th>
          <th>Hobi</th>
          <th>Alamat</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Isabelle</td>
          <td>3337240031</td>
          <td>Informatika</td>
          <td>Perempuan</td>
          <td>Tidur</td>
          <td>Semarang</td>
        </tr>
        <tr>
          <td>Dirga Alfariza</td>
          <td>3337230058</td>
          <td>Teknik Sipil</td>
          <td>Laki-laki</td>
          <td>Bermain musik</td>
          <td>Tangerang</td>
        </tr>
        <tr>
          <td>Zayn Malik</td>
          <td>3337260086</td>
          <td>Teknik Mesin</td>
          <td>Laki-laki</td>
          <td>Mengaji</td>
          <td>London</td>
        </tr>
        <tr>
          <td>Na Jaemin</td>
          <td>3332220042</td>
          <td>Teknik Kimia</td>
          <td>Laki-laki</td>
          <td>Mancing</td>
          <td>Korea</td>
        </tr>
        <tr>
          <td>Karina</td>
          <td>3337240031</td>
          <td>Statistika</td>
          <td>Perempuan</td>
          <td>Menari</td>
          <td>Depok</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@endsection
