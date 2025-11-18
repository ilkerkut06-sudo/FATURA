import React from 'react';
import './Ticker.css'; // We'll create this CSS file for the marquee animation

const Ticker = ({ latestLog }) => {
    if (!latestLog) {
        return null;
    }

    const getColor = (vehicleType) => {
        switch (vehicleType) {
            case 'registered':
                return 'green';
            case 'guest':
                return 'orange';
            case 'banned':
                return 'red';
            default:
                return 'black';
        }
    };

    const tickerText = `"${latestLog.plate}" - ${latestLog.owner_name} - ${latestLog.gate_name} - ${new Date(latestLog.timestamp).toLocaleTimeString()} - ${latestLog.vehicle_type}`;
    const textColor = getColor(latestLog.vehicle_type);

    return (
        <div className="ticker-wrap">
            <div className="ticker">
                <span style={{ color: textColor, fontWeight: 'bold' }}>
                    {tickerText}
                </span>
            </div>
        </div>
    );
};

export default Ticker;
