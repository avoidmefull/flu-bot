import { useState, useEffect } from "react";
import axios from "axios";

export const useAxiosUnauthorized = () => {
    const [isUnauthorized, setIsUnauthorized] = useState(false);

    useEffect(() => {
        const requestInterceptor = axios.interceptors.response.use(
            (response) => response,
            (error) => {
                if (error.response && error.response.status === 401) {
                    setIsUnauthorized(true);
                }
                return Promise.reject(error);
            }
        );

        return () => {
            axios.interceptors.response.eject(requestInterceptor);
        };
    }, []);

    return isUnauthorized;
};
