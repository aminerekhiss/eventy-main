@if(Session::has('success'))
<div class="fixed inset-x-0 top-4 flex justify-center z-50 pointer-events-none">
    <div id="alert" class="pointer-events-auto bg-brand-600 text-white px-6 py-3 rounded-lg shadow-lg max-w-2xl w-full mx-4 text-center">
        {{ session('success') }}
    </div>
</div>
<script>
    (function(){
        const msg = document.getElementById('alert');
        if (!msg) return;
        setTimeout(() => {
            msg.style.transform = 'translateY(-24px)';
            msg.style.opacity = '0';
            msg.style.transition = 'transform 300ms ease, opacity 300ms ease';
        }, 2500);
    })();
</script>
@endif
