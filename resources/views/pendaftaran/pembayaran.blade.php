<!-- LEAFLET MAP CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg: #6b8a91;
      --card-bg: #e8f0ef;
      --badge-bg: #9db8bc;
      --badge-text: #fff;
      --text-dark: #1e2e30;
      --text-mid: #2e4547;
      --accent: #1e2e3d;
      --white: #ffffff;
      --shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: var(--bg);
      min-height: 100vh;
      display: flex;
      align-items: flex-start;
      justify-content: center;
      padding: 40px 20px 80px;
      color: var(--white);
    }

    .container {
      width: 100%;
      max-width: 900px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 40px;
      animation: fadeIn 0.8s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* STEPPER */
    .stepper {
      display: flex;
      justify-content: center;
      gap: 30px;
      width: 100%;
    }

    .step {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 8px;
      opacity: 0.5;
      transition: opacity 0.3s ease;
    }

    .step.active { opacity: 1; }

    .step span {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(255,255,255,0.2);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 1rem;
      color: var(--white);
    }

    .step.active span {
      background: var(--white);
      color: var(--bg);
    }

    .step p {
      font-size: 0.75rem;
      font-weight: 600;
      color: var(--white);
    }

    /* TITLE */
    h1.main-title {
      font-size: 2.2rem;
      font-weight: 800;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      text-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    /* PRICE CARD */
    .price-card {
      background: var(--card-bg);
      width: 100%;
      max-width: 750px;
      border-radius: 25px;
      padding: 35px;
      box-shadow: var(--shadow);
      position: relative;
    }

    .price-badge {
      background: var(--badge-bg);
      color: var(--white);
      padding: 8px 30px;
      border-radius: 100px;
      font-weight: 700;
      font-size: 0.9rem;
      text-transform: lowercase;
      position: absolute;
      top: -15px;
      left: 50%;
      transform: translateX(-50%);
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    /* GPS VISUAL */
    .gps-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 20px;
      margin-top: 10px;
    }

    .gps-pulse {
      width: 50px;
      height: 50px;
      background: var(--bg);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      color: var(--white);
      font-size: 1.5rem;
      z-index: 2;
    }

    .gps-pulse::after {
      content: '';
      position: absolute;
      width: 100%;
      height: 100%;
      border-radius: 50%;
      border: 2px solid var(--badge-bg);
      animation: pulse 1.5s infinite;
      z-index: 1;
    }

    @keyframes pulse {
      0% { transform: scale(1); opacity: 1; }
      100% { transform: scale(2); opacity: 0; }
    }

    .price-list {
      margin-top: 20px;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .price-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .price-label { color: var(--text-mid); font-weight: 500; font-size: 1rem; }
    .price-amount { color: var(--text-dark); font-weight: 800; font-size: 1rem; }
    .sub-item { padding-left: 20px; }

    /* Highlight matching area */
    .price-item.detected {
      background: rgba(30, 46, 61, 0.08);
      border-radius: 10px;
      padding: 8px 12px;
      margin: 0 -12px;
      border-left: 4px solid var(--accent);
    }

    .total-summary-card {
      margin-top: 20px;
      padding-top: 15px;
      border-top: 2px dashed rgba(0,0,0,0.1);
      display: none;
      text-align: center;
    }

    .total-summary-card .total-value {
      font-size: 1.8rem;
      font-weight: 800;
      color: var(--text-dark);
    }

    /* MAP CONTAINER */
    #map {
      width: 100%;
      height: 350px;
      border-radius: 20px;
      margin-top: 20px;
      box-shadow: inset 0 0 10px rgba(0,0,0,0.1);
      border: 3px solid var(--white);
      z-index: 10;
    }

    /* CUSTOM MARKERS */
    .pulse-marker {
      background: var(--accent);
      width: 15px;
      height: 15px;
      border-radius: 50%;
      border: 3px solid white;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }
    /* ACTION BUTTONS */
    .btn-main {
      background: var(--accent);
      color: var(--white);
      padding: 20px 50px;
      border-radius: 16px;
      font-size: 1.1rem;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      border: none;
      cursor: pointer;
      box-shadow: 0 12px 30px rgba(30,46,61,0.3);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      width: 100%;
      max-width: 450px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
    }

    .btn-main:hover:not(:disabled) {
      background: #15222d;
      transform: translateY(-4px);
      box-shadow: 0 15px 40px rgba(30,46,61,0.4);
    }

    .btn-main:active:not(:disabled) {
      transform: translateY(-1px);
    }

    .btn-main:disabled {
      opacity: 0.7;
      cursor: not-allowed;
      transform: none;
    }

    .btn-secondary {
      background: transparent;
      border: 2px solid rgba(255,255,255,0.3);
      color: var(--white);
      padding: 14px 40px;
      border-radius: 14px;
      font-weight: 700;
      font-size: 0.95rem;
      text-decoration: none;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      transition: all 0.3s ease;
      margin-top: 10px;
    }

    .btn-secondary:hover {
      background: rgba(255,255,255,0.1);
      border-color: var(--white);
      transform: scale(1.02);
    }

    /* LOADER */
    .loader {
      display: none;
      width: 22px;
      height: 22px;
      border: 3.5px solid rgba(255,255,255,0.3);
      border-radius: 50%;
      border-top-color: var(--white);
      animation: spin 0.8s linear infinite;
    }

    @keyframes spin { 
      to { transform: rotate(360deg); } 
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- STEPPER -->
    <div class="stepper">
      <div class="step"><span>1</span><p>Input Data</p></div>
      <div class="step"><span>2</span><p>pilih dokter</p></div>
      <div class="step active"><span>3</span><p>pembayaran</p></div>
      <div class="step"><span>4</span><p>dokumen</p></div>
    </div>

    <h1 class="main-title">PEMBAYARAN</h1>

    <!-- PRICE CARD -->
    <div class="price-card">
      <div class="price-badge">total price</div>
      
      <div class="gps-container">
        <div class="gps-pulse">📍</div>
        <p style="color: var(--text-mid); font-size: 0.7rem; font-weight: 700; margin-top: 8px; letter-spacing: 0.1em; text-transform: uppercase;">Real-time GPS Tracking</p>
      </div>

      <div class="price-list">
        <div class="price-item" id="row-pabuaran">
          <span class="price-label">Area Pabuaran</span>
          <span class="price-amount">Rp 50.000</span>
        </div>
        <div class="price-item">
          <span class="price-label">Diluar Pabuaran</span>
        </div>
        <div class="price-item sub-item" id="row-5km">
          <span class="price-label">Batas 5km</span>
          <span class="price-amount">Rp 80.000</span>
        </div>
        <div class="price-item sub-item" id="row-over">
          <span class="price-label">Melebihi 5km</span>
          <span class="price-amount">Rp 100.000</span>
        </div>
      </div>

      <!-- MAP CONTAINER -->
      <div id="map"></div>

      <!-- DYNAMIC TOTAL SUMMARY -->
      <div class="total-summary-card" id="total-summary">
        <div style="font-size: 0.8rem; font-weight: 600; color: var(--text-mid); text-transform: uppercase;">Total Yang Harus Dibayar</div>
        <div class="total-value" id="final-price-text">Rp 0</div>
      </div>
    </div>

    <form id="payment-form" style="width: 100%; display: flex; flex-direction: column; align-items: center; gap: 20px;">
      @csrf
      <input type="hidden" name="pembayaran" id="hidden-pembayaran" value="">
      <input type="hidden" name="alamat_gps" id="hidden-alamat-gps" value="">
      
      <div id="status-box" style="display: none; background: rgba(255,255,255,0.1); padding: 15px; border-radius: 12px; width: 100%; max-width: 500px; text-align: center;">
        <p id="status-text" style="font-weight: 700; font-size: 1.1rem;"></p>
        <p id="distance-text" style="font-size: 0.9rem; opacity: 0.8; margin: 5px 0;"></p>
        <p id="address-text" style="font-size: 0.85rem; font-style: italic; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 10px; margin-top: 10px;"></p>
      </div>

      <button type="button" id="btn-detect-pay" class="btn-main">
        <span class="loader" id="main-loader" style="margin-right: 10px;"></span>
        MENDETEKSI LOKASI...
      </button>

      <a href="{{ url('pendaftarann/step2') }}" class="btn-secondary">KEMBALI</a>
    </form>
  </div>

  <!-- MIDTRANS SNAP -->
  <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
  <!-- LEAFLET MAP JS -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script>
    const CENTER_LAT = -7.3919552; 
    const CENTER_LON = 109.251936;

    const btn = document.getElementById('btn-detect-pay');
    const loader = document.getElementById('main-loader');
    const statusBox = document.getElementById('status-box');
    const statusText = document.getElementById('status-text');
    const distanceText = document.getElementById('distance-text');
    const addressText = document.getElementById('address-text');
    const hiddenInput = document.getElementById('hidden-pembayaran');
    const hiddenAlamat = document.getElementById('hidden-alamat-gps');
    const form = document.getElementById('payment-form');
    
    const totalSummary = document.getElementById('total-summary');
    const finalPriceText = document.getElementById('final-price-text');
    const rows = {
      'Area Pabuaran': document.getElementById('row-pabuaran'),
      'Diluar Pabuaran Batas 5km': document.getElementById('row-5km'),
      'Melebihi 5km': document.getElementById('row-over')
    };

    let map = L.map('map').setView([CENTER_LAT, CENTER_LON], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    L.marker([CENTER_LAT, CENTER_LON]).addTo(map).bindPopup("Tujuan").openPopup();

    let userMarker, routeLine;

    async function startDetection() {
      if (!navigator.geolocation) { alert("GPS tidak didukung."); return; }
      btn.disabled = true;
      loader.style.display = 'inline-block';
      btn.innerText = 'MENDETEKSI LOKASI...';

      navigator.geolocation.getCurrentPosition(async (position) => {
        const userLat = position.coords.latitude;
        const userLon = position.coords.longitude;
        const distance = calculateDistance(CENTER_LAT, CENTER_LON, userLat, userLon);
        
        let area = "", price = "";
        if (distance <= 1) { area = "Area Pabuaran"; price = "Rp 50.000"; }
        else if (distance <= 5) { area = "Diluar Pabuaran Batas 5km"; price = "Rp 80.000"; }
        else { area = "Melebihi 5km"; price = "Rp 100.000"; }

        addressText.innerText = "⌛ Menghubungkan ke satelit...";
        let finalAddress = `Koordinat: ${userLat.toFixed(6)}, ${userLon.toFixed(6)}`;
        try {
          const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${userLat}&lon=${userLon}&zoom=18&addressdetails=1`);
          const data = await res.json();
          if (data.display_name) { finalAddress = data.display_name; addressText.innerText = "📍 " + finalAddress; }
        } catch (e) {}

        hiddenInput.value = area;
        hiddenAlamat.value = finalAddress;
        Object.values(rows).forEach(r => r.classList.remove('detected'));
        if(rows[area]) rows[area].classList.add('detected');
        totalSummary.style.display = 'block';
        finalPriceText.innerText = price;
        statusBox.style.display = 'block';
        statusText.innerText = "Terdeteksi: " + area;
        distanceText.innerText = distance.toFixed(2) + " km dari tujuan";

        if (userMarker) map.removeLayer(userMarker);
        if (routeLine) map.removeLayer(routeLine);
        userMarker = L.marker([userLat, userLon]).addTo(map).bindPopup("Anda").openPopup();
        routeLine = L.polyline([[CENTER_LAT, CENTER_LON], [userLat, userLon]], {color: '#1e2e3d', weight: 4, dashArray: '10, 10'}).addTo(map);
        map.fitBounds(routeLine.getBounds(), {padding: [50, 50]});

        btn.disabled = false; loader.style.display = 'none';
        btn.innerText = 'BAYAR SEKARANG';
        btn.onclick = processPayment;
      }, (e) => { alert("Gagal deteksi GPS."); btn.innerText = "ULANGI DETEKSI"; btn.disabled = false; });
    }

    async function processPayment() {
      btn.disabled = true;
      btn.innerText = 'MEMBUKA MIDTRANS...';
      
      const formData = new FormData();
      formData.append('_token', '{{ csrf_token() }}');
      formData.append('pembayaran', hiddenInput.value);
      formData.append('alamat_gps', hiddenAlamat.value);

      try {
        const response = await fetch("{{ route('pendaftaran.step3.store', $pendaftaran->id) }}", {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });

        const result = await response.json();
        
        if (result.snap_token) {
          snap.pay(result.snap_token, {
            onSuccess: function(r){ window.location.href = "{{ route('pendaftaran.sukses', $pendaftaran->id) }}"; },
            onPending: function(r){ window.location.href = "{{ route('pendaftaran.sukses', $pendaftaran->id) }}"; },
            onError: function(r){ alert("Gagal!"); btn.disabled = false; btn.innerText = "BAYAR SEKARANG"; },
            onClose: function(){ alert('Tutup'); btn.disabled = false; btn.innerText = "BAYAR SEKARANG"; }
          });
        } else {
          alert("Error: " + (result.message || "Gagal mendapatkan token"));
          btn.disabled = false; btn.innerText = "BAYAR SEKARANG";
        }
      } catch (error) {
        console.error(error);
        alert("Terjadi kesalahan koneksi.");
        btn.disabled = false; btn.innerText = "BAYAR SEKARANG";
      }
    }

    window.onload = startDetection;

    function calculateDistance(lat1, lon1, lat2, lon2) {
      const R = 6371; 
      const dLat = (lat2 - lat1) * Math.PI / 180;
      const dLon = (lon2 - lon1) * Math.PI / 180;
      const a = Math.sin(dLat/2) * Math.sin(dLat/2) + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon/2) * Math.sin(dLon/2);
      return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a)));
    }
  </script>
</body>
</html>