<!-- resources/views/sections/mitra_kerja.blade.php -->
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8 items-center justify-center">
    @php
        $logos = [
            // Pemerintah Daerah
            'kedudukan-dan-fungsi-pemerintah-pusat-daerah.jpg',
            'Jakarta.png',
            'Logo_Jakarta_Pusat.png',
            'Jakartautara.jpeg',
            'Jakartabarat.jpg',
            'Jakartatimur.png',
            'Jakartaselatan.png',
            'Kepulauanseribu.jpeg',

            // Universitas Negeri
            'logoui.png',
            'logounj.png',
            'logoupn.jpeg',
            'logout.png',
            'Logopolimedia.png',

            // Universitas Swasta
            'logotrisakti.png',
            'logountar.jpeg',
            'logoatmajaya.png',
            'logobinus.png',
            'logomercu.jpeg',
            'logoumj.png',
            'logoup.png',
            'logoalazhar.png',
            'logoesaunggul.png',
            'logogunadarma.png',
            'logouph.png',
            'logouki.png',
            'logosahid.png',
            'logounas.png',
            'logojayabaya.jpeg',
        ];
    @endphp

    @foreach($logos as $logo)
        <div class="flex justify-center">
            <img src="{{ asset('image/'.$logo) }}" alt="Mitra Logo" class="max-h-20 object-contain">
        </div>
    @endforeach
</div>
