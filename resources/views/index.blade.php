            @extends('layout.app')

            @section('content')
                <!-- Beranda -->
                <section id="beranda" class="relative h-screen flex items-center justify-center">
                    <!-- Gambar Latar -->
                    <img src="{{ asset('image/image copy.png') }}" alt="Peta Indonesia"
                        class="absolute inset-0 w-full h-full object-cover">

                    <!-- Overlay Gelap -->
                    <div class="absolute inset-0 bg-black/70"></div>

                    <!-- Teks -->
                    <div class="relative z-10 text-center text-white px-4">
                        <h1 class="text-4xl md:text-5xl font-extrabold">PT. Rekan Kinerja Abadi</h1>
                        <p class="mt-4 text-lg md:text-xl">Pelatihan terdiri dari 80% praktik dan 20% Teori</p>
                    </div>
                </section>

                <!-- Tentang Kami -->
                <section id="tentang-kami">
                    <!-- Header Gambar -->
                    <div class="relative h-[50vh] flex flex-col items-center justify-center overflow-hidden">
                        <!-- Gambar -->
                        <img src="{{ asset('image/image copy.png') }}" alt="Tentang Kami"
                            class="absolute inset-0 w-full h-full object-cover">

                        <!-- Overlay blur putih -->
                        <div class="absolute inset-0 bg-white/50 backdrop-blur-sm"></div>

                        <!-- Judul -->
                        <h2 class="relative z-10 text-5xl font-extrabold text-white drop-shadow-lg">
                            TENTANG KAMI
                        </h2>

                        <!-- Subjudul -->
                        <p
                            class="relative z-10 mt-4 text-2xl font-bold text-blue-900 bg-white/60 px-6 py-2 rounded-lg backdrop-blur-md shadow-md">
                            PT. Rekan Kinerja Abadi
                        </p>

                        <!-- Gradasi transisi ke konten -->
                        <div class="absolute bottom-0 w-full h-24 bg-gradient-to-t from-gray-100 to-transparent"></div>
                    </div>

                    <!-- Isi Konten -->
                    <div class="max-w-5xl mx-auto px-6 py-12 bg-gray-100">
                        <p class="text-lg leading-relaxed text-gray-700 text-justify mb-6">
                            Perusahaan Rekan Kinerja Abadi sendiri menawarkan dasar dan Penerapan Penginderaan Jauh, GIS dan basis
                            data
                            spasial
                            untuk pengkajian sumber daya alam, studi lingkungan, seperti Pengelolaan Pesisir dan Laut, Inventarisasi
                            dan
                            Pengelolaan Hutan,
                            Pemetaan Pertanian dan Vegetasi Presisi, Perencanaan Kota, Geologi dan Geomorfologi, Eksplorasi Mineral,
                            Minyak dan Gas,
                            dan pelatihan geomatika lainnya.
                        </p>
                        <p class="text-lg leading-relaxed text-gray-700 text-justify mb-6">
                            Selain pelatihan, juga dilakukan penelitian penerapan GIS, Penginderaan Jauh, Survei, dan Pemetaan
                            Digital.
                            Perusahaan Rekan Kinerja Abadi berhubungan tenaga ahli professional dengan keahlian dan pengalaman
                            khusus sesuai kebutuhan pengguna jasa.
                        </p>
                        <p class="text-lg leading-relaxed text-gray-700 text-justify">
                            Kami memberikan pengalaman langsung untuk pengumpulan data, analisis GIS, Penginderaan Jauh, dan
                            pemetaan
                            digital. Pelatihan terdiri dari 80% praktik dan 20% teori.
                        </p>
                    </div>
                    <div class="max-w-5xl mx-auto px-6 text-center">
                        <h2 class="text-3xl font-bold mb-4">STRUKTUR ORGANISASI</h2>
                        <div class="w-16 h-1 bg-blue-500 mx-auto mb-8"></div>
                        <img src="{{ asset('image/image copy 3.png') }}" alt="Struktur Organisasi"
                            class="mx-auto max-w-full rounded-lg shadow-lg">
                    </div>


            <!-- Layanan -->
        <section id="layanan" class="py-20 bg-gray-100">
            <div class="max-w-6xl mx-auto px-6">
                
                <!-- Header -->
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
                    <div>
                        <h2 class="text-3xl font-bold text-center md:text-left mb-2">Layanan Kami</h2>
                        <div class="w-20 h-1 bg-blue-500 rounded mx-auto md:mx-0"></div>
                    </div>

                    <!-- Dropdown -->
                    <div class="flex justify-center md:justify-end mt-4 md:mt-0">
                        <select id="layanan-dropdown"
                            class="px-4 py-2 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
                            <option value="foto_udara_lidar" selected>Foto Udara & Lidar</option>
                            <option value="tematik">Tematik</option>
                            <option value="software_development">Software Development</option>
                            <option value="survey">Survey</option>
                            <option value="training">Training</option>
                            <option value="data_software_provider">Data & Software Provider</option>
                        </select>
                    </div>
                </div>

                <!-- Konten -->
                <div id="layanan-content" class="bg-white p-6 rounded-xl shadow-lg relative overflow-hidden">

                    <div id="layanan-foto_udara_lidar" class="content-panel">
                        @include('layanan.foto_udara_lidar')
                    </div>

                    <div id="layanan-tematik" class="content-panel hidden">
                        @include('layanan.tematik')
                    </div>

                    <div id="layanan-software_development" class="content-panel hidden">
                    @include('layanan.software_development')
                    </div>

                    <div id="layanan-survey" class="content-panel hidden">
                        @include('layanan.survey')
                    </div>

                    <div id="layanan-training" class="content-panel hidden">
                        <@include('layanan.training')
                    </div>

                    <div id="layanan-data_software_provider" class="content-panel hidden">
                    @include('layanan.data_software_provider')
                    </div>
                </div>
            </div>
        </section>

        <!-- CSS tambahan -->
        <style>
        .content-panel {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s ease-in-out;
            position: relative;
        }
        .content-panel.active {
            opacity: 1;
            transform: translateY(0);
        }
        </style>

        <!-- Script -->
        <script>
        document.addEventListener("DOMContentLoaded", function () {
            const dropdown = document.getElementById("layanan-dropdown");
            const contents = document.querySelectorAll("#layanan-content > div");

            function showContent(selected) {
                contents.forEach(c => {
                    if (c.id === "layanan-" + selected) {
                        c.classList.remove("hidden");
                        // reflow supaya animasi jalan
                        void c.offsetWidth;
                        c.classList.add("active");
                    } else {
                        c.classList.remove("active");
                        setTimeout(() => {
                            if (!c.classList.contains("active")) {
                                c.classList.add("hidden");
                            }
                        }, 500);
                    }
                });
            }

            dropdown.addEventListener("change", function () {
                showContent(this.value);
            });

            // Default tampil
            showContent(dropdown.value);
        });
        </script>



                </section>

                <!-- Mitra Kerja -->
                <section id="mitra-kerja" class="py-16 bg-white">
                    @include('sections.mitra_kerja')
                </section>

                <!-- Blog -->
                <section id="blog" class="py-16 bg-white">
                    @include('sections.blog')
                </section>

                <!-- Hubungi Kami -->
                <section id="hubungi-kami" class="bg-gray-100">
                    @include('components.footer')
                </section>
            @endsection
