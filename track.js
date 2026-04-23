// Координаты маршрута (пример: Алматы → Астана)
const route = [
    [43.2389, 76.8897],  // Алматы
    [44.5000, 77.5000],
    [48.0196, 66.9237],  // середина
    [51.1605, 71.4704]   // Астана
];

const map = L.map('map').setView(route[0], 6);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

// Иконка коробки
const boxIcon = L.icon({
    iconUrl: 'https://cdn-icons-png.flaticon.com/512/679/679720.png',
    iconSize: [40, 40]
});

let marker = L.marker(route[0], {icon: boxIcon}).addTo(map);

let currentIndex = 0;

function moveMarker() {
    if (currentIndex < route.length - 1) {
        currentIndex++;
        marker.setLatLng(route[currentIndex]);

        checkDocuments(currentIndex);
    }
}

// Проверка накладных
function checkDocuments(index) {
    const docs = document.getElementById("documents");

    if(index === 1) {
        docs.innerHTML += "<p>📄 Накладная создана (Алматы)</p>";
    }

    if(index === 2) {
        docs.innerHTML += "<p>📄 Груз прошёл сортировку</p>";
    }

    if(index === 3) {
        docs.innerHTML += "<p>📄 Заказ прибыл в пункт назначения</p>";
    }
}

// Движение каждые 60 секунд
setInterval(moveMarker, 60000);

// Для теста можно поставить 5000 (5 секунд)
