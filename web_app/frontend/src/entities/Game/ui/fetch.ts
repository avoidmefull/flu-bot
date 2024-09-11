import axios from "axios";
import settings from "@settings";

export const claimGameFetch = async (
    token: string,
    gameId: string,
    score: number
) => {
    try {
        const response = await axios.post(
            `${settings.API_HOST}/game/claim`,
            {
                game_id: gameId,
                score: score,
            },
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
        console.log("Claim game error: ", error);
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

export const startGameFetch = async (token: string) => {
    try {
        const response = await axios.post(
            `${settings.API_HOST}/game/start`,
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
        console.log("Start game error: ", error);
        throw error;
    }
};
