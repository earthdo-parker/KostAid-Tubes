<form action="{{ route('sos.trigger') }}" method="POST" onsubmit="playSiren()">
    @csrf
    <button type="submit"
            class="btn btn-danger rounded-circle shadow-lg mx-auto d-flex flex-column align-items-center justify-content-center"
            style="width: 180px; height: 180px;">
        <span class="fw-bold fs-4">TEKAN</span>
        <span class="fw-bold fs-3">AidSOS</span>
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
