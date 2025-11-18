import React from 'react';

const LogPanel = ({ logs, loading }) => {
    if (loading) {
        return <div>Loading logs...</div>;
    }

    if (!logs || logs.length === 0) {
        return <div>No logs found.</div>;
    }

    const tableCellStyle = {
        padding: '12px 15px',
        borderBottom: '1px solid #ddd',
        textAlign: 'left'
    };

    const headerCellStyle = {
        ...tableCellStyle,
        backgroundColor: '#f4f6f8',
        fontWeight: 'bold',
    };

    return (
        <div style={{ backgroundColor: '#fff', borderRadius: '8px', boxShadow: '0 2px 4px rgba(0,0,0,0.1)', overflowX: 'auto' }}>
            <h2 style={{ padding: '20px', margin: 0, borderBottom: '1px solid #ddd', color: '#333' }}>Recent Activity</h2>
            <table style={{ width: '100%', borderCollapse: 'collapse' }}>
                <thead>
                    <tr>
                        <th style={headerCellStyle}>Timestamp</th>
                        <th style={headerCellStyle}>Plate</th>
                        <th style={headerCellStyle}>Owner</th>
                        <th style={headerCellStyle}>Vehicle Type</th>
                        <th style={headerCellStyle}>Camera</th>
                        <th style={headerCellStyle}>Gate</th>
                    </tr>
                </thead>
                <tbody>
                    {logs.map((log) => (
                        <tr key={log.id} style={{ '&:hover': { backgroundColor: '#f9f9f9' } }}>
                            <td style={tableCellStyle}>{new Date(log.timestamp).toLocaleString()}</td>
                            <td style={tableCellStyle}>{log.plate}</td>
                            <td style={tableCellStyle}>{log.owner_name}</td>
                            <td style={tableCellStyle}>{log.vehicle_type}</td>
                            <td style={tableCellStyle}>{log.camera_name}</td>
                            <td style={tableCellStyle}>{log.gate_name}</td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
};

export default LogPanel;
