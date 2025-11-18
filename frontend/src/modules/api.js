const BASE_URL = '/api';

const api = {
    getLogs: async () => {
        const response = await fetch(`${BASE_URL}/logs/`);
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    },
    // We can add other API functions here later, like createLog, etc.
};

export default api;
