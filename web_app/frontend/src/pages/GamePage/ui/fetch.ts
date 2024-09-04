import axios from "axios";
import settings from "@settings";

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
