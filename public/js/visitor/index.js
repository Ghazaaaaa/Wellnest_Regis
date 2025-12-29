// function bindScrollButtons() {
//     const scrollButtons = document.querySelectorAll('button[data-scroll-top]');

//     scrollButtons.forEach(button => {
//         if (button.dataset.scrollBound === 'true') return;

//         button.addEventListener('click', () => {
//             window.scrollTo({ top: 0, behavior: 'smooth' });
//         });

//         button.dataset.scrollBound = 'true';
//     });
// }
// document.addEventListener('DOMContentLoaded', () => {
//     bindScrollButtons();
// });

// document.addEventListener("livewire:load", () => {
//     Livewire.hook('message.processed', (message, component) => {
//         // Deteksi apakah tombol yang diproses mengandung data-scroll-top
//         const activeEl = document.activeElement;

//         if (activeEl && activeEl.hasAttribute('data-scroll-top')) {
//             // Pastikan tidak ada error
//             const hasErrors = Object.keys(component.get('errors') || {}).length > 0;
//             if (!hasErrors) {
//                 window.scrollTo({ top: 0, behavior: 'smooth' });
//             }
//         }
//     });
// });

