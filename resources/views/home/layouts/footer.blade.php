<footer class="footer-element">
    <div class="container-footer">
        <div class="content-utama">
            <div class="logo-desk">
                <a href="/"
                    class="text-2xl flex items-center font-bold text-blue-500 z-[100] transition-all duration-300">
                    <img src="{{ asset('images/dashboard.png') }}" class="icon size-15"
                        style='filter: brightness(0) saturate(100%) invert(24%) sepia(98%) saturate(600%) hue-rotate(190deg);' />
                    AksaraPustaka
                </a>
                <p>Aksara Pustaka adalah platform peminjaman buku yang memudahkan pengguna mengakses dan meminjam
                    koleksi bacaan secara praktis. Kami berkomitmen menghadirkan layanan peminjaman yang tertata,
                    informatif, dan nyaman, mulai dari pengelolaan data buku, proses peminjaman, hingga pengembalian
                    yang terjadwal dengan jelas.</p>
            </div>
            <div class="link-cepat">
                <h3>Link Cepat</h3>
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('login') }}">Register</a>
                <a href="{{ route('buku.home') }}">Buku Data</a>
                <a href="{{ route('kategori.home') }}">Kategori Data</a>
            </div>
            <div class="kategori-populer">
                <h3>Kategori Populer</h3>
                @isset($kategoriPopuler)
                @foreach ($kategoriPopuler as $kategori)
                    <a href="{{ route('buku.home', ['kategori' => $kategori->id_kategori]) }}">
                        {{ $kategori->nama_kategori }}
                    </a>
                @endforeach
            @endisset

            </div>
            <div class="medsos-content">
                <h3>Sosial Media</h3>
                <div>
                    <a href="https://www.youtube.com/@fktech.nology" target="_blank"><i class='bx bxl-youtube'></i></a>
                    <a href="https://www.tiktok.com/@fk_clippers" target="_blank"><i class='bx bxl-tiktok'></i></a>
                    <a href="https://x.com/Fahmy_4you" target="_blank"><i class='bx bxl-twitter'></i></a>
                </div>
            </div>
        </div>
        <div class="container-contact">
            <a>
                <div><i class='bx bx-map'></i></div>
                <h5>Umbulsari Jember Jawa Timur</h5>
            </a>
            <a>
                <div><i class='bx bxs-phone'></i></div>
                <h5>(0036) 444 112</h5>
            </a>
            <a>
                <div><i class='bx bxs-envelope'></i></div>
                <h5>aksarapustaka@gmail.com</h5>
            </a>
            <a>
                <div><i class='bx bxl-whatsapp'></i></div>
                <h5>+62 881 0368 43274</h5>
            </a>
        </div>
    </div>
    <div class="copyright-content">
        <h5>&copy; Aksara Pustaka 2025 - Platform Peminjaman Buku</h5>
    </div>
</footer>
