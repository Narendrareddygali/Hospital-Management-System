<nav class="top-nav">
    <div class="nav-brand" onclick="navigate('home')">
        <div class="nav-brand-icon">🩺</div>
        <span class="nav-brand-text">Health<span>Dash</span></span>
    </div>

    <div class="nav-tabs">
        <button class="nav-tab active" id="tab-home"      onclick="navigate('home')">🏠 Overview</button>
        <button class="nav-tab"        id="tab-emergency" onclick="navigate('emergency')">🚑 Emergency</button>
        <button class="nav-tab"        id="tab-doctors"   onclick="navigate('doctors')">👨‍⚕️ Doctors</button>
        <button class="nav-tab"        id="tab-alerts"    onclick="navigate('alerts')">⚠️ Alerts</button>
        <button class="nav-tab"        id="tab-vault"     onclick="navigate('vault')">🔒 Vault</button>
        <button class="nav-tab"        id="tab-admin"     onclick="navigate('admin')">⚙️ Admin</button>
    </div>

    <div class="nav-actions">
        <div class="system-badge">
            <div class="pulse-dot"></div>
            System Online
        </div>
        <button class="btn-sos" onclick="triggerSOS()">🚨 INITIATE SOS</button>
    </div>
</nav>
