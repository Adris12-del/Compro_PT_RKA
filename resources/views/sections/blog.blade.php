<div id="blog" class="bg-gray-50">
    <!-- Running Text & Blog Header -->
    <div class="flex items-center px-8 mt-32 blog-header overflow-hidden">
        <!-- Banner "Blog" -->
        <span class="bg-[#0f9cdc] text-white lg:w-60 px-8 py-4 max-md:py-2.5 
                     text-2xl max-md:text-xs font-bold rounded-2xl shadow-lg text-center">
            Blog
        </span>

        <!-- Running text -->
        <div class="bg-[#476ba5] p-4 max-md:py-2.5 rounded-xl flex-1 ml-4 
                    overflow-hidden whitespace-nowrap relative">
            <div class="inline-block text-xl font-bold text-white max-md:text-xs 
                        animate-[marquee_20s_linear_infinite]">
                🌐 PT. Rekan Kinerja Abadi – Pelatihan GIS & Remote Sensing 80% Praktik, 20% Teori • 
                🤝 Kerja sama strategis dengan mitra pendidikan & teknologi • 
                📡 Workshop Remote Sensing untuk profesional • 
                💡 Inovasi teknologi untuk pembangunan berkelanjutan
            </div>
        </div>
    </div>

    <!-- Blog Content -->
    <div class="grid grid-cols-1 gap-8 px-8 my-8 md:grid-cols-3">
        <!-- Main Blog -->
        <div class="col-span-2 cursor-pointer">
            <div class="h-[500px] bg-white rounded-lg shadow-lg overflow-hidden relative group">
                <a href="#" class="block h-full">
                    <div class="relative h-full">
                        <img src="{{ asset('image/blog1.jpg') }}" 
                             alt="Pelatihan GIS Batch 2025" 
                             class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                            <p class="mb-2 text-sm">2 minggu yang lalu</p>
                            <h2 class="mb-2 text-2xl font-bold group-hover:text-[#0f9cdc]">
                                Pelatihan GIS Batch 2025 Resmi Dimulai
                            </h2>
                            <p class="text-white/90 line-clamp-2">
                                PT. Rekan Kinerja Abadi membuka batch terbaru untuk pelatihan GIS & Remote Sensing dengan fokus utama pada aplikasi praktis di industri...
                            </p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Side Blog -->
        <div class="flex flex-col gap-4">
            <div class="h-[240px] bg-white rounded-lg shadow-lg overflow-hidden relative group">
                <a href="#" class="block h-full">
                    <div class="relative h-full">
                        <img src="{{ asset('image/blog2.jpg') }}" 
                             alt="Kerja Sama dengan Mitra" 
                             class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                            <p class="mb-1 text-xs">1 bulan yang lalu</p>
                            <h3 class="mb-1 text-lg font-bold group-hover:text-[#0f9cdc]">
                                Kerja Sama Baru dengan Mitra Strategis
                            </h3>
                            <p class="text-sm text-white/90 line-clamp-2">
                                Dalam rangka memperluas jangkauan pelatihan, PT. RKA menjalin kerja sama dengan institusi pendidikan dan perusahaan teknologi...
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="h-[240px] bg-white rounded-lg shadow-lg overflow-hidden relative group">
                <a href="#" class="block h-full">
                    <div class="relative h-full">
                        <img src="{{ asset('image/blog3.jpg') }}" 
                             alt="Workshop Remote Sensing" 
                             class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                            <p class="mb-1 text-xs">2 bulan yang lalu</p>
                            <h3 class="mb-1 text-lg font-bold group-hover:text-[#0f9cdc]">
                                Workshop Remote Sensing untuk Profesional
                            </h3>
                            <p class="text-sm text-white/90 line-clamp-2">
                                Workshop ini memperkenalkan metode terbaru dalam pemanfaatan data citra satelit untuk mendukung pengambilan keputusan...
                            </p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Show More Button -->
    <div class="flex justify-center w-full mb-16">
        <a href="/blog" 
           class="bg-[#0f9cdc] text-white px-6 py-2.5 text-base max-md:text-xs font-bold rounded-3xl shadow-lg hover:bg-[#476ba5] transition-colors duration-300">
            Lihat semua blog
        </a>
    </div>
</div>

<!-- Tailwind Animate Keyframes -->
<style>
@keyframes marquee {
    0%   { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
}
</style>
