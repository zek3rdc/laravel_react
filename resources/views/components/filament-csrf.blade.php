<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
    // Configurar CSRF token para Livewire en Filament
    window.livewire_token = '{{ csrf_token() }}';
    
    // Configurar axios con CSRF token
    if (typeof axios !== 'undefined') {
        axios.defaults.headers.common['X-CSRF-TOKEN'] = '{{ csrf_token() }}';
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    }
    
    // Interceptar requests de Livewire para añadir CSRF token
    document.addEventListener('livewire:init', () => {
        Livewire.hook('request', ({ options }) => {
            options.headers = options.headers || {};
            options.headers['X-CSRF-TOKEN'] = '{{ csrf_token() }}';
            options.headers['X-Requested-With'] = 'XMLHttpRequest';
        });
    });
    
    // Configurar fetch global para incluir CSRF
    const originalFetch = window.fetch;
    window.fetch = function(url, options = {}) {
        options.headers = options.headers || {};
        options.headers['X-CSRF-TOKEN'] = '{{ csrf_token() }}';
        options.headers['X-Requested-With'] = 'XMLHttpRequest';
        return originalFetch(url, options);
    };
</script>
