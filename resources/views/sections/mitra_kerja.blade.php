<!-- resources/views/sections/mitra_kerja.blade.php -->
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-4 gap-8 items-center justify-center">
    @php
        $logos = [
            // Pemerintah Daerah
            'kedudukan-dan-fungsi-pemerintah-pusat-daerah.jpg',
            'Jakarta.png',
            'ESDM.png',
            // 'Logo_Jakarta_Pusat.png',
            // 'Jakartautara.jpeg',
            // 'Jakartabarat.jpg',
            // 'Jakartatimur.png',
            // 'Jakartaselatan.png',
            // 'Kepulauanseribu.jpeg',

            // // Universitas Negeri
            'logoui.png',
            'logounj.png',
            'Logo_IPB_New.png',
            'Itenas.png',
            // 'logoupn.jpeg',
            // 'logout.png',
            // 'Logopolimedia.png',

            // // Universitas Swasta
            // 'logotrisakti.png',
            // 'logountar.jpeg',
            // 'logoatmajaya.png',
            // 'logobinus.png',
            // 'logomercu.jpeg',
            // 'logoumj.png',
            // 'logoup.png',
            // 'logoalazhar.png',
            // 'logoesaunggul.png',
            // 'logogunadarma.png',
            // 'logouph.png',
            // 'logouki.png',
            // 'logosahid.png',
            // 'logounas.png',
            // 'logojayabaya.jpeg',
        ];
    @endphp

    @foreach($logos as $logo)
      <div class="container mx-auto flex justify-center px-6">
    <img src="{{ asset('image/'.$logo) }}" alt="Mitra Logo" class="max-h-32 object-contain">
</div>

    @endforeach
</div>
