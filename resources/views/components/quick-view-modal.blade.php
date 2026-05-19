<div id="quick-view-modal" class="fixed inset-0 z-50 hidden">
    {{-- Backdrop --}}
    <div id="modal-backdrop" class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>

    {{-- Modal Content --}}
    <div class="absolute inset-4 md:inset-auto md:top-1/2 md:left-1/2 md:-translate-x-1/2 md:-translate-y-1/2 md:w-full md:max-w-4xl bg-white rounded-lg shadow-2xl overflow-hidden">
        {{-- Header --}}
        <div class="flex items-center justify-between p-4 border-b">
            <h3 class="font-serif text-xl font-bold text-gray-900">Quick View</h3>
            <button id="close-modal" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Body --}}
        <div id="modal-body" class="p-6">
            <div class="flex items-center justify-center h-64 text-gray-500">
                Loading...
            </div>
        </div>
    </div>
</div>

<script>
    const modal = document.getElementById('quick-view-modal');
    const backdrop = document.getElementById('modal-backdrop');
    const closeModalBtn = document.getElementById('close-modal');
    const modalBody = document.getElementById('modal-body');

    function openModal(slug) {
        modal.classList.remove('hidden');
        modalBody.innerHTML = '<div class="flex items-center justify-center h-64 text-gray-500">Loading...</div>';

        fetch(`/products/${slug}/quick-view`)
            .then(response => response.text())
            .then(html => {
                modalBody.innerHTML = html;
            })
            .catch(error => {
                modalBody.innerHTML = '<div class="flex items-center justify-center h-64 text-red-500">Error loading product</div>';
            });
    }

    function closeModal() {
        modal.classList.add('hidden');
    }

    closeModalBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', closeModal);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeModal();
    });

    // Global function for product cards to call
    window.openQuickView = openModal;
</script>
