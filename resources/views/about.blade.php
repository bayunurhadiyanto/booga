@extends('layouts.master')

@section('title', 'About Us')

@section('content')

    <div class="container-fluid p-0">

        <!-- ROW -->
        <div class="row g-0" style="min-height: 100vh;">

            <!-- FOTO -->
            <div class="col-md-6"
                style="
                background-image: url('{{ asset('images/about.jpg') }}');
                background-size: cover;
                background-position: center;
                min-height: 520px;
             ">
            </div>

            <!-- TEKS BACKGROUND HITAM -->
            <div class="col-md-6 d-flex align-items-center" style="background-color: #000;">

                <div class="px-5 px-lg-6 py-5 text-white">

                    <p style="font-size: 1.1rem; line-height: 1.8;">
                        <strong>BOOGA</strong> adalah brand fashion lokal yang berfokus pada
                        kualitas, kenyamanan, dan desain modern. Kami percaya bahwa
                        pakaian bukan hanya soal penampilan, tetapi juga tentang
                        kepercayaan diri dan karakter.
                    </p>

                    <p style="font-size: 1.1rem; line-height: 1.8;">
                        Sejak didirikan, <strong>BOOGA</strong> berkomitmen menghadirkan produk dengan
                        detail terbaik — mulai dari pemilihan bahan premium hingga
                        proses produksi yang diperhatikan secara seksama.
                    </p>

                    <p class="mb-0" style="font-size: 1.1rem; line-height: 1.8;">
                        Dengan konsep <em>clean, bold, dan timeless</em>, <strong>BOOGA</strong> hadir
                        untuk melengkapi gaya hidup urban masa kini.
                    </p>

                </div>
            </div>

        </div>

    </div>

@endsection
