 <!DOCTYPE html>
<html>
<head>
    <title>Cek Koordinat Wilayah</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            background: #f8f9fa;
        }

        #filterBar {
            background: #ffffff;
            border-bottom: 1px solid #ccc;
            padding: 6px 10px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            z-index: 1000;
        }

        select, input[type="text"], button {
            padding: 6px 8px;
            font-size: 13.5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        select { min-width: 140px; }

        button {
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover { background: #0056b3; }

        #mainContainer {
            display: flex;
            flex: 1;
            height: calc(100vh - 45px);
            overflow: hidden;
        }

        #sidebar {
            width: 300px;
            padding: 12px;
            background: #ffffff;
            border-right: 1px solid #ccc;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            overflow-y: auto;
        }

        #sidebar h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }

        #detailInfo {
            background: #fff;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 14px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
            line-height: 1.5;
            height: auto;
            flex-grow: 0;
        }

        #map {
            flex: 1;
            height: 100%;
        }

        .idm-status {
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 4px;
            color: #fff;
        }
        .idm-tertinggal { background-color: #e74c3c; }
        .idm-berkembang { background-color: #f39c12; }
        .idm-maju { background-color: #27ae60; }
        .idm-mandiri { background-color: #2980b9; }
        .idm-sangat-tertinggal { background-color: #c0392b; }

        .idm-legend {
            margin-top: 12px;
            padding: 8px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.4;
        }
        .idm-legend-title {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }
        .idm-legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 4px;
        }
        .idm-color-box {
            width: 15px;
            height: 15px;
            margin-right: 6px;
            border-radius: 3px;
        }
    </style>
</head>

<body>

<div id="filterBar">
    <form id="filterForm" style="display:flex; flex-wrap:wrap; gap:6px; align-items:center;">
        
        {{-- PROVINSI --}}
        <select name="provinsi" id="provinsi">
            <option value="">Provinsi</option>
            @foreach ($provinsi as $p)
                <option value="{{ $p->provinsi }}">{{ $p->provinsi }}</option>
            @endforeach
        </select>

        {{-- KABUPATEN --}}
        <select name="kabupaten" id="kabupaten">
            <option value="">Kabupaten</option>
        </select>

        {{-- KECAMATAN --}}
        <select name="kecamatan" id="kecamatan">
            <option value="">Kecamatan</option>
        </select>

        {{-- DESA --}}
        <select name="desa" id="desa">
            <option value="">Desa</option>
        </select>

        <select name="status_idm_2024">
            <option value="">IDM 2024</option>
            <option value="MANDIRI">Mandiri</option>
            <option value="MAJU">Maju</option>
            <option value="BERKEMBANG">Berkembang</option>
            <option value="TERTINGGAL">Tertinggal</option>
        </select>

        <select name="status_idm_2025">
            <option value="">IDM 2025</option>
            <option value="MANDIRI">Mandiri</option>
            <option value="MAJU">Maju</option>
            <option value="BERKEMBANG">Berkembang</option>
            <option value="TERTINGGAL">Tertinggal</option>
        </select>

        <input type="text" id="coordInput" placeholder="Koordinat: -7.25, 110.5" style="width:140px;">
        <button type="button" onclick="cariKoordinat()">Cari</button>
    </form>
</div>

<div id="mainContainer">
    <div id="sidebar">
        <h3>Detail Wilayah</h3>
        <div id="detailInfo">
            Klik titik di peta atau tombol <b>Detail</b> untuk melihat informasi wilayah.
        </div>
    </div>

    <div id="map"></div>
</div>

<script>
var map = L.map('map').setView([-2.5, 118], 5);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
let markersLayer = L.layerGroup().addTo(map);

function getColorByStatus(status) {
    switch ((status || '').toUpperCase()) {
        case 'TERTINGGAL': return '#e74c3c';
        case 'BERKEMBANG': return '#f39c12';
        case 'MAJU': return '#27ae60';
        case 'MANDIRI': return '#2980b9';
        default: return '#7f8c8d';
    }
}

function getMarkerIcon(color) {
    return "data:image/svg+xml;base64," + btoa(`
        <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 48'>
        <path fill='${color}' stroke='black' stroke-width='1'
        d='M16,0 C25,0 32,7 32,16 C32,27 16,48 16,48 C16,48 0,27 0,16 C0,7 7,0 16,0 Z'/>
        <circle cx='16' cy='16' r='6' fill='white'/>
        </svg>
    `);
}

function loadData() {
    let params = new URLSearchParams(new FormData(filterForm)).toString();
    fetch('/koordinat-json?' + params)
        .then(r => r.json())
        .then(data => {
            markersLayer.clearLayers();
            let bounds = [];

            data.forEach(item => {
                if (item.latitude && item.longitude) {
                    let color = getColorByStatus(item.status_idm_2025);
                    var icon = L.icon({
                        iconUrl: getMarkerIcon(color),
                        iconSize: [30, 40],
                        iconAnchor: [15, 40],
                        popupAnchor: [0, -35]
                    });

                    L.marker([item.latitude, item.longitude], { icon: icon })
                        .addTo(markersLayer)
                        .bindPopup(`
                            <b>${item.desa}</b><br>
                            ${item.kecamatan}, ${item.kabupaten}, ${item.provinsi}<br><br>
                            <button onclick="lihatDetail(${item.id})">Detail</button>
                        `);

                    bounds.push([item.latitude, item.longitude]);
                }
            });

            if (bounds.length > 0) map.fitBounds(bounds);
        });
}

function lihatDetail(id) {
    fetch(`/wilayah/${id}`)
        .then(r => r.json())
        .then(data => {
            let s24 = (data.status_idm_2024 || '-').toUpperCase();
            let s25 = (data.status_idm_2025 || '-').toUpperCase();

            document.getElementById('detailInfo').innerHTML = `
<div style="background:#fff;border:1px solid #ddd;border-radius:8px;padding:10px 12px;box-shadow:0 2px 4px rgba(0,0,0,0.1);position:relative;">
<span onclick="tutupDetail()" style="position:absolute;top:6px;right:8px;color:#888;font-size:16px;font-weight:bold;cursor:pointer;">x</span>

<h4 style="margin-top:0;font-size:15px;border-bottom:1px solid #007bff;padding-bottom:4px;">Detail wilayah</h4>

<b>KPP/PPKP:</b> ${data.kpp_ppkp}<br>
<b>Provinsi:</b> ${data.provinsi}<br>
<b>Kabupaten:</b> ${data.kabupaten}<br>
<b>Kecamatan:</b> ${data.kecamatan}<br>
<b>Desa:</b> ${data.desa}<br><br>

<b>Status IDM 2024:</b> 
<span class="idm-status idm-${s24.toLowerCase()}">${s24}</span><br>

<b>Status IDM 2025:</b> 
<span class="idm-status idm-${s25.toLowerCase()}">${s25}</span><br><br>

<b>Kode 3:</b> ${data.kode3}<br>
<b>Latitude:</b> ${data.latitude}<br>
<b>Longitude:</b> ${data.longitude}
</div>

<!-- =========================== -->
<!--  LEGEND WARNA DITAMBAHKAN   -->
<!-- =========================== -->
<div class="idm-legend">
    <span class="idm-legend-title">Keterangan Status IDM</span>

    <div class="idm-legend-item">
        <div class="idm-color-box" style="background:#c0392b;"></div>
        Desa Sangat Tertinggal (0% – 49.48%)
    </div>

    <div class="idm-legend-item">
        <div class="idm-color-box" style="background:#e74c3c;"></div>
        Desa Tertinggal (49.49% – 57.38%)
    </div>

    <div class="idm-legend-item">
        <div class="idm-color-box" style="background:#f39c12;"></div>
        Desa Berkembang (57.39% – 69.34%)
    </div>

    <div class="idm-legend-item">
        <div class="idm-color-box" style="background:#27ae60;"></div>
        Desa Maju (69.35% – 79.62%)
    </div>

    <div class="idm-legend-item">
        <div class="idm-color-box" style="background:#2980b9;"></div>
        Desa Mandiri (79.63% – 100%)
    </div>
</div>
`;
        });
}

function cariKoordinat() {
    let c = coordInput.value.split(",");
    if (c.length === 2) {
        let lat = parseFloat(c[0]), lng = parseFloat(c[1]);
        map.setView([lat, lng], 12);
        L.marker([lat, lng]).addTo(map).bindPopup(`Koordinat: ${lat}, ${lng}`).openPopup();
    }
}

document.querySelectorAll('select').forEach(el => el.addEventListener('change', loadData));

loadData();

function tutupDetail() {
    detailInfo.innerHTML = `Klik titik di peta atau tombol <b>Detail</b> untuk melihat informasi wilayah.`;
}
</script>

{{-- ========================================= --}}
{{--     JAVASCRIPT FILTER BERANTAI DINAMIS     --}}
{{-- ========================================= --}}
<script>
document.addEventListener("DOMContentLoaded", function () {

    const prov = document.getElementById("provinsi");
    const kab  = document.getElementById("kabupaten");
    const kec  = document.getElementById("kecamatan");
    const desa = document.getElementById("desa");

    prov.addEventListener("change", function () {
        kab.innerHTML = "<option value=''>Kabupaten</option>";
        kec.innerHTML = "<option value=''>Kecamatan</option>";
        desa.innerHTML = "<option value=''>Desa</option>";

        if (!prov.value) return;

        fetch(`/filter/kabupaten?provinsi=${prov.value}`)
            .then(res => res.json())
            .then(data => {
                data.forEach(item => {
                    kab.innerHTML += `<option value="${item.kabupaten}">${item.kabupaten}</option>`;
                });
            });
    });

    kab.addEventListener("change", function () {
        kec.innerHTML = "<option value=''>Kecamatan</option>";
        desa.innerHTML = "<option value=''>Desa</option>";

        if (!kab.value) return;

        fetch(`/filter/kecamatan?kabupaten=${kab.value}`)
            .then(res => res.json())
            .then(data => {
                data.forEach(item => {
                    kec.innerHTML += `<option value="${item.kecamatan}">${item.kecamatan}</option>`;
                });
            });
    });

    kec.addEventListener("change", function () {
        desa.innerHTML = "<option value=''>Desa</option>";

        if (!kec.value) return;

        fetch(`/filter/desa?kecamatan=${kec.value}`)
            .then(res => res.json())
            .then(data => {
                data.forEach(item => {
                    desa.innerHTML += `<option value="${item.desa}">${item.desa}</option>`;
                });
            });
    });

});
</script>

</body>
</html>
