import axios from "axios";
import settings from "@settings";

export const getTasks = async (token: string) => {
    try {
        const response = await axios.get(`${settings.API_HOST}/tasks`, {
            headers: {
                Authorization: `Bearer ${token}`,
                Accept: "application/json",
                "ngrok-skip-browser-warning": true,
            },
        });
        return response.data;
    } catch (error) {
        console.error("Error getting tasks: ", error);
        throw error;
    }
};

export const startTheTask = async (token: string, taskId: string) => {
    try {
        const response = await axios.post(
            `${settings.API_HOST}/tasks/${taskId}/start`,
            null,
            {
                headers: {
                    Authorization: `Bearer ${token}`,
                    Accept: "application/json",
                    "ngrok-skip-browser-warning": true,
                },
            }
        );
        return response.data;
    } catch (error) {
        console.error("Failed to start task: ", error);
        throw error;
    }
};

export const claimTheTask = async (token: string, taskId: string) => {
    try {
        const response = await axios.post(
            `${settings.API_HOST}/tasks/${taskId}/claim`,
            null,
            {
                headers: {
                    Authorization: `Bearer ${token}`,
                    Accept: "application/json",
                    "ngrok-skip-browser-warning": true,
                },
            }
        );
        return response.data;
    } catch (error) {
        console.error("Failed to claim task: ", error);
        throw error;
    }
};
