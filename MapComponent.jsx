// MapComponent.jsx
import React, { useEffect } from 'react';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import 'leaflet-routing-machine/dist/leaflet-routing-machine.css';

const MapComponent = ({ city }) => {
  useEffect(() => {
    // Map initialization and rendering logic here
    // ...

    return () => {
      // Clean up logic if needed
    };
  }, [city]);

  return <div id="map" style={{ height: '400px' }} />;
};

export default MapComponent;
