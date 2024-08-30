import axios from "axios";
import settings from "../../../../settings.json";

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
