<!doctype html>
<html lang="en">
  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Issa's Project</title>

    <style>
      /* ===== Tema Cream Putih ===== */
      body {
        background-color: #fffaf2; /* Putih dengan sentuhan cream lembut */
        color: #4b3f2f; /* Warna teks coklat keemasan */
        font-family: "Poppins", sans-serif;
      }

      .title-cream {
        color: #6e5b3c;
        font-weight: 600;
      }

      .bg-light-cream {
        background-color: #fdf6ec !important;
      }

      .btn-cream-outline {
        border: 2px solid #d8b98a;
        color: #6e5b3c;
        background-color: #fffaf2;
        transition: all 0.3s ease;
      }

      .btn-cream-outline:hover {
        background-color: #d8b98a;
        color: white;
      }

      .table-cream {
        background-color: #fffdf8;
      }

      .table-header-cream {
        background-color: #f3e2c6;
        color: #4b3f2f;
      }

      .shadow-md {
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
      }
    </style>

  </head>
  <body>
    <x-navbar></x-navbar>

    <div class="container">
      @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
</html>
