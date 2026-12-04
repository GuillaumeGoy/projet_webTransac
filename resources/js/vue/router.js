import { createRouter, createWebHistory } from "vue-router";
import TournoiList from "./pages/TournoiList.vue";
import TournoiDetail from "./pages/TournoiDetail.vue";
import NotFound from "./pages/NotFound.vue";

export default createRouter({
    history: createWebHistory("/app/"),
    routes: [
        { path: "/", redirect: "/tournois" },
        { path: "/tournois", name: "tournois", component: TournoiList },
        { path: "/tournois/:id", name: "tournoi", component: TournoiDetail },
        { path: "/:pathMatch(.*)*", component: NotFound },
    ],
});
