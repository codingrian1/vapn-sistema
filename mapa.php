<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- CSP ATUALIZADA -->
    <meta http-equiv="Content-Security-Policy" content="default-src 'self' *; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://maps.googleapis.com https://cdn.jsdelivr.net; img-src 'self' data: https://maps.gstatic.com https://maps.googleapis.com https://*.googleusercontent.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net; connect-src 'self' https://maps.googleapis.com;">

    <title>Monitoramento Live | VAPN Sistemas</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 e Ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4f46e5;
            --sidebar-bg: #0f172a;
            --main-bg: #f8fafc;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--main-bg);
            margin: 0;
            color: #1e293b;
        }

        .wrapper { display: flex; min-height: 100vh; }

        /* SIDEBAR (Igual ao Dashboard) */
        .sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .sidebar .logo-box { padding: 30px; text-align: center; }
        .sidebar .logo-box img { max-width: 120px; filter: brightness(0) invert(1); }
        .sidebar a {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 25px; color: #94a3b8; text-decoration: none;
            font-weight: 500; transition: 0.2s;
        }
        .sidebar a:hover, .sidebar a.active { color: #fff; background: rgba(255,255,255,0.1); }
        .sidebar a.active { border-right: 4px solid var(--primary-color); }

        /* CONTEÚDO */
        .main-content { flex: 1; padding: 30px; display: flex; flex-direction: column; }

        /* PAINEL DE CONTROLE */
        .control-card {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .btn-map {
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 8px 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .btn-map:hover { transform: translateY(-1px); }

        /* MAPA */
        .map-wrapper {
            flex: 1;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: 1px solid #e2e8f0;
            min-height: 500px;
        }
        #map { width: 100%; height: 100%; }

        /* PLAYER DE VELOCIDADE */
        .speed-control {
            background: #f1f5f9;
            padding: 8px 15px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        #velLabel { min-width: 70px; font-weight: 700; color: var(--primary-color); }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo-box">
            <img src="img/vapn-logo.png" alt="Logo">
        </div>
        <nav>
            <a href="dashboard.php"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="g_motoristas.php"><i class="bi bi-person-badge-fill"></i> Motoristas</a>
            <a href="g_clientes.php"><i class="bi bi-people-fill"></i> Clientes</a>
            <a href="g_empresas.php"><i class="bi bi-building-fill"></i> Empresas</a>
            <a href="mapa.php" class="active"><i class="bi bi-geo-alt-fill"></i> Mapa Live</a>
        </nav>
    </aside>

    <!-- CONTEÚDO -->
    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold m-0">Monitoramento da Frota</h4>
                <p class="text-muted small m-0">Gestão de rotas e acompanhamento em tempo real</p>
            </div>
            <div class="badge bg-primary bg-opacity-10 text-primary p-2 px-3 rounded-pill border border-primary border-opacity-25">
                <i class="bi bi-broadcast me-2"></i> GPS Ativo
            </div>
        </div>

        <!-- PAINEL DE COMANDOS -->
        <div class="control-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                
                <!-- Grupo 1: Definição -->
                <div class="d-flex gap-2">
                    <button id="btnOrigem" class="btn btn-light border btn-map">
                        <i class="bi bi-pin-map-fill text-danger"></i> Origem
                    </button>
                    <button id="btnDestino" class="btn btn-light border btn-map">
                        <i class="bi bi-flag-fill text-success"></i> Destino
                    </button>
                </div>

                <!-- Grupo 2: Ação -->
                <div class="d-flex gap-2">
                    <button id="btnIniciar" class="btn btn-primary btn-map shadow-sm">
                        <i class="bi bi-play-circle-fill"></i> Iniciar Viagem
                    </button>
                    <button id="btnFinalizar" class="btn btn-danger btn-map">
                        <i class="bi bi-stop-circle-fill"></i> Finalizar
                    </button>
                </div>

                <!-- Grupo 3: Simulação/Player -->
                <div class="speed-control">
                    <span class="small fw-bold text-secondary text-uppercase" style="font-size: 10px;">Velocidade</span>
                    <input type="range" id="velocidade" min="10" max="120" value="40" step="5" class="form-range" style="width:100px;">
                    <span id="velLabel" class="small">40 km/h</span>
                    
                    <div class="btn-group">
                        <button id="btnPause" class="btn btn-sm btn-white border"><i class="bi bi-pause-fill"></i></button>
                        <button id="btnResume" class="btn btn-sm btn-white border"><i class="bi bi-play-fill"></i></button>
                    </div>
                </div>

                <!-- Grupo 4: Visão -->
                <button id="btnCentralizar" class="btn btn-dark btn-map">
                    <i class="bi bi-crosshair"></i> Focar Van
                </button>

            </div>
        </div>

        <!-- AREA DO MAPA -->
        <div class="map-wrapper">
            <div id="map"></div>
        </div>
    </main>
</div>

<!-- API GOOGLE MAPS -->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAjW5WuQEgx3pyX3z8G8FIbeFLjlzx_XBc&libraries=geometry&callback=initMap" async defer></script>

<script>
    let map, vanMarker, polyline, directionsService;
    let origemPos = null, destinoPos = null;
    let markerO = null, markerD = null;
    let rotaCoords = [];
    let rotaIndex = 0;
    let pausado = false;
    let animFrame;
    let modoClique = null;
    let velocidadeKmh = 40;

    function initMap() {
        const centro = { lat: -23.55052, lng: -46.633308 };
        
        map = new google.maps.Map(document.getElementById("map"), {
            zoom: 15,
            center: centro,
            mapTypeControl: false,
            streetViewControl: false,
            styles: [
                { "featureType": "poi", "stylers": [{ "visibility": "off" }] },
                { "featureType": "transit", "stylers": [{ "visibility": "off" }] }
            ]
        });

        directionsService = new google.maps.DirectionsService();

        vanMarker = new google.maps.Marker({
            position: centro,
            map: map,
            icon: {
                path: google.maps.SymbolPath.FORWARD_CLOSED_ARROW,
                scale: 6,
                fillColor: "#4f46e5",
                fillOpacity: 1,
                strokeWeight: 2,
                strokeColor: "#ffffff",
                rotation: 0
            }
        });

        map.addListener("click", (e) => {
            if (!modoClique) return;
            if (modoClique === "origem") {
                origemPos = e.latLng;
                if (markerO) markerO.setMap(null);
                markerO = new google.maps.Marker({ position: origemPos, map: map, label: "A" });
            } else if (modoClique === "destino") {
                destinoPos = e.latLng;
                if (markerD) markerD.setMap(null);
                markerD = new google.maps.Marker({ position: destinoPos, map: map, label: "B" });
            }
            modoClique = null;
        });
    }

    document.getElementById("btnOrigem").onclick = () => modoClique = "origem";
    document.getElementById("btnDestino").onclick = () => modoClique = "destino";
    document.getElementById("btnCentralizar").onclick = () => map.panTo(vanMarker.getPosition());

    document.getElementById("velocidade").oninput = function() {
        velocidadeKmh = parseInt(this.value);
        document.getElementById("velLabel").innerText = velocidadeKmh + " km/h";
    };

    document.getElementById("btnPause").onclick = () => pausado = true;
    document.getElementById("btnResume").onclick = () => { if (pausado) { pausado = false; animar(); } };

    document.getElementById("btnIniciar").onclick = () => {
        if (!origemPos || !destinoPos) return alert("Selecione Origem e Destino no mapa.");

        directionsService.route({
            origin: origemPos,
            destination: destinoPos,
            travelMode: 'DRIVING'
        }, (result, status) => {
            if (status === 'OK') {
                rotaCoords = result.routes[0].overview_path;
                if (polyline) polyline.setMap(null);
                polyline = new google.maps.Polyline({
                    path: rotaCoords,
                    strokeColor: "#4f46e5",
                    strokeWeight: 6,
                    strokeOpacity: 0.6,
                    map: map
                });
                rotaIndex = 0;
                pausado = false;
                animar();
            }
        });
    };

    function animar() {
        if (pausado || rotaIndex >= rotaCoords.length - 1) return;

        const start = rotaCoords[rotaIndex];
        const end = rotaCoords[rotaIndex + 1];
        const dist = google.maps.geometry.spherical.computeDistanceBetween(start, end);
        const duracao = (dist / (velocidadeKmh / 3.6)) * 1000;
        const inicio = performance.now();

        function frame(agora) {
            if (pausado) return;
            const progresso = (agora - inicio) / duracao;
            if (progresso >= 1) { rotaIndex++; animar(); return; }

            const lat = start.lat() + (end.lat() - start.lat()) * progresso;
            const lng = start.lng() + (end.lng() - start.lng()) * progresso;
            const pos = new google.maps.LatLng(lat, lng);

            vanMarker.setPosition(pos);
            const icon = vanMarker.getIcon();
            icon.rotation = google.maps.geometry.spherical.computeHeading(start, end);
            vanMarker.setIcon(icon);

            animFrame = requestAnimationFrame(frame);
        }
        animFrame = requestAnimationFrame(frame);
    }

    document.getElementById("btnFinalizar").onclick = () => {
        pausado = true;
        cancelAnimationFrame(animFrame);
        alert("Viagem Finalizada.");
    };
</script>
</body>
</html>