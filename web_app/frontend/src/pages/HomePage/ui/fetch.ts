import axios from "axios";
import settings from "@settings";

export const authenticateUser = async (initData: string) => {
    try {
        const response = await axios.post(`${settings.API_HOST}/auth`, {
            init_data: initData,
        });
        return response.data;
    } catch (error) {
        console.error("Authentication error: ", error);
        throw error;
    }
};

export const getUserBalance = async (token: string) => {
    try {
        const response = await axios.get(`${settings.API_HOST}/user/balance`, {
            headers: {
                Authorization: `Bearer ${token}`,
                Accept: "application/json",
                "ngrok-skip-browser-warning": true,
            },
        });
        return response.data;
    } catch (error) {
        console.error("Error in getting balance: ", error);
        throw error;
    }
};

export const startFarming = async (token: string) => {
    try {
        const response = await axios.post(
            `${settings.API_HOST}/farming/start`,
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
        console.error("Error with start farming: ", error);
        throw error;
    }
};

export const claimFarming = async (token: string) => {
    try {
        const response = await axios.post(
            `${settings.API_HOST}/farming/claim`,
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
        console.error("Error with start farming: ", error);
        throw error;
    }
};

export const dailyReward = async (token: string) => {
    try {
        const response = await axios.get(`${settings.API_HOST}/daily-reward`, {
            headers: {
                Authorization: `Bearer ${token}`,
                Accept: "application/json",
                "ngrok-skip-browser-warning": true,
            },
        });
        return response.data;
    } catch (error) {
        console.error("Failed to get daily rewards: ", error);
        throw error;
    }
};
