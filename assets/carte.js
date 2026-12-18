import L from 'leaflet';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'leaflet/dist/leaflet.min.css';

const conteneur = document.getElementById('carte');
const message = document.getElementById('carte-message');
const casePasses = document.getElementById('afficher-passes');

// Vue par défaut : France entière.
const carte = L.map(conteneur).setView([46.6, 2.5], 6);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
}).addTo(carte);

const calque = L.layerGroup().addTo(carte);
const formatDate = new Intl.DateTimeFormat('fr-FR', { dateStyle: 'medium', timeStyle: 'short' });

// Fiche courte construite en textContent : le nom et l'adresse viennent des utilisateurs.
function fiche(point) {
    const div = document.createElement('div');
    const titre = document.createElement('strong');
    titre.textContent = point.nom;
    div.append(titre);
    const lignes = [point.adresse, point.descriptif];
    if (point.debut) {
        lignes.push(formatDate.format(new Date(point.debut)) + (point.fin ? ' au ' + formatDate.format(new Date(point.fin)) : ''));
    }
    for (const texte of lignes.filter(Boolean)) {
        const p = document.createElement('div');
        p.textContent = texte;
        div.append(p);
    }
    return div;
}

async function charger() {
    const url = conteneur.dataset.url + (casePasses.checked ? '?passes=1' : '');
    try {
        const reponse = await fetch(url, { headers: { Accept: 'application/json' } });
        if (!reponse.ok) throw new Error(reponse.status);
        const points = await reponse.json();
        calque.clearLayers();
        // ponytail: circleMarker au lieu de L.marker — limite : pas d'icône en épingle — revoir si : la maquette impose une icône
        for (const point of points) {
            L.circleMarker([point.lat, point.lng], { radius: 8, color: '#0d6efd', fillOpacity: 0.8 })
                .bindPopup(fiche(point))
                .addTo(calque);
        }
        if (points.length) {
            carte.fitBounds(L.latLngBounds(points.map((p) => [p.lat, p.lng])), { padding: [40, 40], maxZoom: 14 });
        }
        message.textContent = points.length ? '' : 'Aucun point à afficher.';
    } catch {
        message.textContent = 'Impossible de charger les points.';
    }
}

casePasses.addEventListener('change', charger);
charger();
