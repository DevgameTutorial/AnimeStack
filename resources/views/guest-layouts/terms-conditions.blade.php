@extends('layouts.navbar')
@section('title', 'Syarat dan Ketentuan - AnimeStack')
@section('container')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/terms-conditions.css') }}">
    @vite(['public/css/**', 'public/js/**', 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cover bg-fixed bg-center" style="background-image: url('{{ asset('images/layouts-assets/light-background.jpg') }}');">
    <div class="min-h-screen py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white bg-opacity-90 rounded-xl shadow-xl p-6 md:p-8">
                <!-- Header -->
                <div class="flex items-center justify-center mb-8">
                    <img src="{{ asset('images/layouts-assets/animestack-logo.png') }}" alt="AnimeStack Logo" class="h-24 mr-4">
                    <div class="text-center">
                        <h1 class="text-3xl font-bold text-indigo-900">Syarat dan Ketentuan</h1>
                        <p class="text-gray-600 mt-2">Terakhir diperbarui: 1 Juli 2023</p>
                    </div>
                </div>

                <!-- Content -->
                <div class="prose prose-indigo max-w-none">
                    <section class="mb-8">
                        <h2 class="text-2xl font-semibold text-indigo-800 mb-4">1. Pendahuluan</h2>
                        <p class="text-gray-700 mb-4">
                            Selamat datang di AnimeStack! Syarat dan Ketentuan ini mengatur penggunaan situs web AnimeStack, aplikasi seluler dan layanan terkait lainnya yang disediakan oleh kami ("Layanan").
                        </p>
                        <p class="text-gray-700 mb-4">
                            Dengan mengakses atau menggunakan Layanan kami, Anda menyetujui untuk terikat oleh Syarat dan Ketentuan ini. Jika Anda tidak menyetujui bagian apa pun dari dokumen ini, Anda tidak boleh mengakses Layanan.
                        </p>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-semibold text-indigo-800 mb-4">2. Definisi</h2>
                        <ul class="list-disc pl-6 text-gray-700 mb-4">
                            <li class="mb-2"><strong>"Konten"</strong> berarti informasi, teks, grafik, foto, desain, logo, video, musik, suara, dan materi lainnya yang muncul sebagai bagian dari Layanan kami.</li>
                            <li class="mb-2"><strong>"Pengguna"</strong> berarti individu yang mengakses atau menggunakan Layanan.</li>
                            <li class="mb-2"><strong>"Anggota"</strong> berarti pengguna yang telah mendaftar dan membuat akun dengan kami.</li>
                        </ul>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-semibold text-indigo-800 mb-4">3. Akun Pengguna</h2>
                        <p class="text-gray-700 mb-4">
                            Saat Anda membuat akun dengan kami, Anda harus memberikan informasi yang akurat, lengkap, dan terkini setiap saat. Kegagalan untuk melakukannya merupakan pelanggaran terhadap Ketentuan, yang dapat mengakibatkan penghentian akun Anda pada Layanan kami.
                        </p>
                        <p class="text-gray-700 mb-4">
                            Anda bertanggung jawab untuk menjaga kerahasiaan kata sandi Anda dan untuk membatasi akses ke ponsel dan komputer Anda. Anda setuju untuk menerima tanggung jawab atas semua aktivitas yang terjadi di bawah akun dan kata sandi Anda.
                        </p>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-semibold text-indigo-800 mb-4">4. Hak Kekayaan Intelektual</h2>
                        <p class="text-gray-700 mb-4">
                            Layanan dan kontennya, termasuk namun tidak terbatas pada teks, grafik, logo, ikon, gambar, klip audio, unduhan digital, dan kompilasi data, adalah milik AnimeStack, pemberi lisensinya, atau penyedia konten lainnya dan dilindungi oleh undang-undang hak cipta Indonesia dan internasional.
                        </p>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-semibold text-indigo-800 mb-4">5. Pembatasan Penggunaan</h2>
                        <p class="text-gray-700 mb-4">
                            Anda setuju untuk tidak menggunakan Layanan kami untuk:
                        </p>
                        <ul class="list-disc pl-6 text-gray-700 mb-4">
                            <li class="mb-2">Melanggar hukum atau peraturan yang berlaku.</li>
                            <li class="mb-2">Melanggar hak kekayaan intelektual atau hak lain milik pihak ketiga.</li>
                            <li class="mb-2">Menyebarkan malware atau kode berbahaya lainnya.</li>
                            <li class="mb-2">Mengumpulkan informasi pribadi pengguna lain tanpa izin mereka.</li>
                            <li class="mb-2">Terlibat dalam aktivitas yang dapat merugikan, menonaktifkan, membebani, atau merusak server kami.</li>
                        </ul>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-semibold text-indigo-800 mb-4">6. Penafian Jaminan</h2>
                        <p class="text-gray-700 mb-4">
                            Layanan kami disediakan "sebagaimana adanya" dan "sebagaimana tersedia" tanpa jaminan apa pun, baik tersurat maupun tersirat. AnimeStack tidak menjamin bahwa Layanan akan selalu aman, bebas kesalahan, atau bebas dari virus atau komponen berbahaya lainnya.
                        </p>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-semibold text-indigo-800 mb-4">7. Batasan Tanggung Jawab</h2>
                        <p class="text-gray-700 mb-4">
                            Dalam keadaan apa pun, AnimeStack tidak bertanggung jawab atas kerugian tidak langsung, insidental, khusus, konsekuensial, atau punitif, termasuk kehilangan keuntungan, data, penggunaan, niat baik, atau kerugian tidak berwujud lainnya, yang timbul dari penggunaan Anda, atau ketidakmampuan untuk menggunakan, Layanan.
                        </p>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-semibold text-indigo-800 mb-4">8. Perubahan pada Syarat dan Ketentuan</h2>
                        <p class="text-gray-700 mb-4">
                            Kami berhak, atas kebijakan kami sendiri, untuk memodifikasi atau mengganti Syarat ini kapan saja. Jika revisi bersifat material, kami akan memberikan pemberitahuan setidaknya 30 hari sebelum syarat baru berlaku. Apa yang merupakan perubahan material akan ditentukan atas kebijakan kami sendiri.
                        </p>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-semibold text-indigo-800 mb-4">9. Hukum yang Berlaku</h2>
                        <p class="text-gray-700 mb-4">
                            Syarat dan Ketentuan ini akan diatur dan ditafsirkan sesuai dengan hukum Indonesia, tanpa memperhatikan ketentuan konflik hukumnya.
                        </p>
                    </section>

                    <section>
                        <h2 class="text-2xl font-semibold text-indigo-800 mb-4">10. Kontak</h2>
                        <p class="text-gray-700 mb-4">
                            Pertanyaan tentang Syarat dan Ketentuan ini dapat dikirimkan kepada kami melalui:
                        </p>
                        <div class="bg-indigo-50 p-4 rounded-lg">
                            <p class="text-indigo-800 font-medium">AnimeStack Support</p>
                            <p class="text-gray-700">Email: support@animestack.com</p>
                            <p class="text-gray-700">Telepon: +62 123 4567 890</p>
                        </div>
                    </section>
                </div>

                <!-- Persetujuan Button -->
                <div class="mt-10 text-center">
                    <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
                        Kembali ke Halaman Pendaftaran
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Include footer -->
    @include('layouts.footer')

    <script src="{{ asset('js/terms-conditions.js') }}"></script>
</body>
</html>
@endsection
