{{-- SOS Emergency Overlay --}}
<div id="sosOverlay">
    <div class="sos-icon">🚨</div>
    <div class="sos-title">SOS ACTIVE</div>
    <p class="sos-sub" id="sosSubtext">Triaging resources and locating the nearest active emergency unit...</p>

    <div class="sos-dispatch-card" id="sosDispatchCard" style="display:none">
        <div class="sos-dispatch-label">Dispatching To</div>
        <div class="sos-dispatch-value">LPU University Health Centre</div>
        <div class="sos-eta">⏱ ETA: ~3 minutes via optimal route</div>
    </div>

    <button class="btn btn-outline" onclick="cancelSOS()"
            style="color:#fff;border-color:rgba(255,255,255,0.4);font-size:15px;padding:12px 32px">
        ✕ Cancel SOS
    </button>
</div>
