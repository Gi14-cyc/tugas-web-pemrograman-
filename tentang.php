<?php
include "config/koneksi.php";
include "includes/header.php";
include "includes/navbar.php";
?>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Tentang NewsPortal</h1>
            <p class="lead">
                NewsPortal adalah media informasi digital yang menyajikan
                berita terkini, terpercaya, dan informatif dari berbagai
                kategori seperti Teknologi, Pendidikan, Politik, Ekonomi,Makanan, 
                Olahraga, dan Hiburan.
            </p>
            <p class="text-secondary">
                Kami berkomitmen untuk menghadirkan informasi yang akurat,
                berimbang, dan bermanfaat bagi masyarakat dengan tetap
                menjunjung tinggi kode etik jurnalistik dan prinsip-prinsip
                pemberitaan yang profesional.
            </p>
        </div>
    </div>

    <hr class="my-5">

    <div class="row g-4">
        <div class="col-md-6">
            <h3 class="mb-3">Informasi Perusahaan</h3>
            <table class="table bg-transparent">
                <tr>
                    <th width="180">Nama Media</th>
                    <td>NewsPortal</td>
                </tr>
                <tr>
                    <th>Penerbit</th>
                    <td>PT NewsPortal XYZ</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>
                        Jl. Soekarno Hatta No. 000,<br>
                        Kota Semarang,<br>
                        Jawa Tengah 50111,<br>
                        Indonesia
                    </td>
                </tr>
                <tr>
                    <th>WhatsApp</th>
                    <td>+62 812-xxx-xxx</td>
                </tr>
                <tr>
                    <th>Telepon</th>
                    <td>(024) xxxxxxxx</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>redaksi@newsportal.com</td>
                </tr>
            </table>
        </div>

        <div class="col-md-6">
            <h3 class="mb-3">Lokasi Kantor</h3>
            <iframe src="https://www.google.com/maps?q=Semarang&output=embed" width="100%" height="350"
                class="rounded-3 border shadow-sm" style="border:0;" allowfullscreen="" loading="lazy">
            </iframe>
        </div>
    </div>

    <hr class="my-5">

    <div class="row g-4">
        <div class="col-md-6">
            <h3 class="mb-3">Media Sosial</h3>
            <ul class="list-group list-group-flush border rounded-3 bg-white shadow-sm">
                <li class="list-group-item bg-transparent">Instagram : @newsportal.id</li>
                <li class="list-group-item bg-transparent">TikTok : @newsportal.id</li>
                <li class="list-group-item bg-transparent">Threads : @newsportal.id</li>
                <li class="list-group-item bg-transparent">YouTube : NewsPortal TV</li>
                <li class="list-group-item bg-transparent">Facebook : NewsPortal Indonesia</li>
            </ul>
        </div>

        <div class="col-md-6">
            <h3 class="mb-3">Struktur Redaksi</h3>
            <ul class="list-group list-group-flush border rounded-3 bg-white shadow-sm">
                <li class="list-group-item bg-transparent">
                    <p class="mb-0">Pemimpin Umum : Yustika Gian</p>
                </li>
                <li class="list-group-item bg-transparent">
                    <p class="mb-0">Pemimpin Redaksi : Budi Santoso</p>
                </li>
                <li class="list-group-item bg-transparent">
                    <p class="mb-0">Redaktur Pelaksana : Siti Rahmawati</p>
                </li>
                <li class="list-group-item bg-transparent">
                    <p class="mb-0">Editor : Tim Editorial NewsPortal</p>
                </li>
                <li class="list-group-item bg-transparent">
                    <p class="mb-0">Reporter : Tim Jurnalis NewsPortal</p>
                </li>
            </ul>
        </div>
    </div>

    <hr class="my-5">

    <div class="row">
        <div class="col-md-12">
            <h3 class="mb-3">Kebijakan Pemberitaan</h3>
            <p class="text-secondary">
                Seluruh berita yang diterbitkan NewsPortal telah melalui
                proses verifikasi dan penyuntingan oleh tim redaksi.
                NewsPortal berkomitmen menyajikan informasi yang akurat,
                berimbang, independen, dan bertanggung jawab sesuai dengan
                kode etik jurnalistik yang berlaku.
            </p>
            <p class="text-secondary">
                Apabila terdapat kekeliruan dalam pemberitaan, pembaca dapat
                menghubungi redaksi melalui email atau WhatsApp resmi yang
                telah disediakan.
            </p>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>