// Kotak login E-Learning (desain Stitch): tab Siswa / Guru / Orang Tua mengganti label isian
// dan nilai peran yang dikirim ke LMS, serta tombol mata untuk menampilkan kata sandi.
const kotak = document.querySelector('[data-login-elearning]');

if (kotak) {
    const label = kotak.querySelector('#identity-label');
    const isian = kotak.querySelector('#identity-input');
    const peran = kotak.querySelector('[data-isian-peran]');
    const tab = [...kotak.querySelectorAll('[data-peran]')];
    const kelasAktif = ['bg-primary', 'text-on-primary', 'shadow-sm'];
    const kelasPasif = ['text-on-surface-variant', 'hover:text-on-surface'];

    tab.forEach((tombol) => {
        tombol.addEventListener('click', () => {
            tab.forEach((t) => {
                t.classList.remove(...kelasAktif);
                t.classList.add(...kelasPasif);
                t.setAttribute('aria-selected', 'false');
            });
            tombol.classList.remove(...kelasPasif);
            tombol.classList.add(...kelasAktif);
            tombol.setAttribute('aria-selected', 'true');
            label.textContent = tombol.dataset.label;
            isian.placeholder = tombol.dataset.contoh;
            if (peran) peran.value = tombol.dataset.peran;
        });
    });

    const mata = kotak.querySelector('[data-lihat-sandi]');
    const sandi = kotak.querySelector('#password-input');
    mata?.addEventListener('click', () => {
        const tampil = sandi.type === 'password';
        sandi.type = tampil ? 'text' : 'password';
        mata.querySelector('span').textContent = tampil ? 'visibility_off' : 'visibility';
        mata.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
}
