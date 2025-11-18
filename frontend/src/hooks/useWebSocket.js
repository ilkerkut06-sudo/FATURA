import { useEffect, useRef, useState } from 'react';

const useWebSocket = (url, onMessage) => {
    const ws = useRef(null);
    const [isConnected, setIsConnected] = useState(false);

    useEffect(() => {
        // Construct the full WebSocket URL
        const wsUrl = `ws://${window.location.host}${url}`;
        console.log(`Connecting to WebSocket at: ${wsUrl}`);

        ws.current = new WebSocket(wsUrl);

        ws.current.onopen = () => {
            console.log("WebSocket connected!");
            setIsConnected(true);
        };

        ws.current.onclose = () => {
            console.log("WebSocket disconnected.");
            setIsConnected(false);
        };

        ws.current.onerror = (error) => {
            console.error("WebSocket error:", error);
        };

        ws.current.onmessage = (event) => {
            onMessage(event.data);
        };

        // Cleanup function
        return () => {
            if (ws.current) {
                ws.current.close();
            }
        };
    }, [url, onMessage]); // Re-run effect if URL or callback changes

    const sendMessage = (message) => {
        if (ws.current && ws.current.readyState === WebSocket.OPEN) {
            ws.current.send(message);
        }
    };

    return { sendMessage, isConnected };
};

export default useWebSocket;
