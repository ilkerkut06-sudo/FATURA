import React, { useState, useEffect, useCallback } from 'react';
import LogPanel from '../components/LogPanel';
import Ticker from '../components/Ticker';
import api from '../modules/api';
import useWebSocket from '../hooks/useWebSocket';

const Dashboard = () => {
    const [logs, setLogs] = useState([]);
    const [loading, setLoading] = useState(true);

    // Fetch initial data when the component mounts
    useEffect(() => {
        const fetchInitialLogs = async () => {
            try {
                const data = await api.getLogs();
                setLogs(data);
            } catch (error) {
                console.error("Failed to fetch initial logs:", error);
            } finally {
                setLoading(false);
            }
        };
        fetchInitialLogs();
    }, []);

    // Callback function to handle incoming WebSocket messages
    const handleNewLog = useCallback((newLogData) => {
        try {
            const newLog = JSON.parse(newLogData);
            console.log("New log received via WebSocket:", newLog);
            // Add the new log to the top of the list
            setLogs(prevLogs => [newLog, ...prevLogs]);
        } catch (error) {
            console.error("Failed to parse incoming log data:", error);
        }
    }, []);

    // Establish WebSocket connection
    const { isConnected } = useWebSocket('/ws/logs', handleNewLog);

    const latestLog = logs.length > 0 ? logs[0] : null;

    return (
        <div style={{ fontFamily: 'sans-serif', backgroundColor: '#f0f2f5', minHeight: '100vh', padding: '20px', paddingBottom: '80px' /* Footer height */ }}>
            <header style={{ backgroundColor: '#fff', padding: '20px', borderRadius: '8px', marginBottom: '20px', boxShadow: '0 2px 4px rgba(0,0,0,0.1)' }}>
                <div style={{display: 'flex', justifyContent: 'space-between', alignItems: 'center'}}>
                    <h1 style={{ margin: 0, color: '#333' }}>LPR Management Dashboard</h1>
                    <div style={{display: 'flex', alignItems: 'center'}}>
                        <span style={{ marginRight: '10px', color: isConnected ? 'green' : 'red' }}>WebSocket:</span>
                        <div style={{ width: '15px', height: '15px', borderRadius: '50%', backgroundColor: isConnected ? '#28a745' : '#dc3545' }}></div>
                    </div>
                </div>
            </header>
            <main>
                <LogPanel logs={logs} loading={loading} />
            </main>
            <footer style={{ position: 'fixed', bottom: 0, left: 0, width: '100%', backgroundColor: '#fff', boxShadow: '0 -2px 4px rgba(0,0,0,0.1)' }}>
                <Ticker latestLog={latestLog} />
            </footer>
        </div>
    );
};

export default Dashboard;
