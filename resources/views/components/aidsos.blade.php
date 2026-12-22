<form action="{{ route('sos.trigger') }}" method="POST" onsubmit="playSiren()">
    @csrf
    <button type="submit" class="btn btn-danger btn-lg w-100 py-4 fw-bold rounded-circle shadow">
        🚨 TEKAN AidSOS
    </button>
</form>
<script>
    function playSiren() {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = ctx.createOscillator();
        osc.type = 'sawtooth';
        osc.frequency.setValueAtTime(800, ctx.currentTime);
        osc.connect(ctx.destination);
        osc.start();
        setTimeout(() => osc.stop(), 3000);
    }
</script>
