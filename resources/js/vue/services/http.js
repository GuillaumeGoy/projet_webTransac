// resources/js/vue/services/http.js
import axios from "axios";

export const api = axios.create({
    headers: {
        Accept: "application/json",
    },
});
