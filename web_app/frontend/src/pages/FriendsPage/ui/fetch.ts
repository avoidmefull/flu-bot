import axios from "axios";
import settings from "@settings";

export const getFriends = async (token: string, pageToken: string = null) => {
    try {
        const response = await axios.get(
            `${settings.API_HOST}/friends${
                pageToken ? `?page=${pageToken}` : ""
            }`,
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
        console.error("Error getting friends: ", error);
        throw error;
    }
};

export const getFriendsBalance = async (token: string) => {
    try {
        const response = await axios.get(
            `${settings.API_HOST}/friends/balance`,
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
        console.error("Error get friends balance: ", error);
        throw error;
    }
};

export const claimFriendsBalance = async (token: string) => {
    try {
        const response = await axios.post(
            `${settings.API_HOST}/friends/claim`,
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
        console.error("Error in getting friends balance: ", error);
        throw error;
    }
};
