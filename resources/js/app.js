// resources/js/app.js
import React from 'react';
import ReactDOM from 'react-dom';
import MapComponent from './components/MapComponent';

const ExplorerApp = ({ cityName, cityCoordinates }) => {
  return (
    <div>
      <h1>Show Map for {cityName}</h1>
      <MapComponent cityName={cityName} cityCoordinates={cityCoordinates} />
    </div>
  );
};

export default ExplorerApp;

if (document.getElementById('react-map-container')) {
  const container = document.getElementById('react-map-container');
  const city = container.getAttribute('data-city');
  const coordinates = container.getAttribute('data-coordinates');

  const cityCoordinates = coordinates ? JSON.parse(coordinates) : null;

  ReactDOM.render(
    <ExplorerApp cityName={city} cityCoordinates={cityCoordinates} />,
    container
  );
}
