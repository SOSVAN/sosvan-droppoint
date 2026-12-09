import axios from "axios";
import store from "../store/index";

// const BASE_URL = 'http://sosvan-pastomatai.test';

const apiService = axios.create({
    baseURL: "/api",
    // Don't set default Content-Type - let axios handle it based on data type
});

apiService.interceptors.request.use(
    (config) => {
        const token = store.state.token;
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        } else {
            // Only warn for non-login requests to avoid spam
            if (!config.url?.includes('/login') && !config.url?.includes('/register')) {
                console.warn('No token found for request:', config.url);
            }
        }
        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

// Response interceptor to handle token expiration
apiService.interceptors.response.use(
    (response) => {
        return response;
    },
    (error) => {
        return Promise.reject(error);
    }
);

export default apiService;
