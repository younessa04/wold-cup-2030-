// resources/js/components/MapComponent.js
import React, { useEffect } from 'react';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const MapComponent = ({ cityName, cityCoordinates }) => {
  useEffect(() => {
    const map = L.map('map').setView([0, 0], 2);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    if (cityCoordinates) {
      map.setView([cityCoordinates.lat, cityCoordinates.lon], 13);

      L.marker([cityCoordinates.lat, cityCoordinates.lon]).addTo(map)
        .bindPopup(cityName)
        .openPopup();
    } else {
      console.error('Coordinates not available for the clicked city.');
    }
  }, [cityName, cityCoordinates]);

  return <div id="map" style={{ height: '400px' }}></div>;
};

export default MapComponent;
