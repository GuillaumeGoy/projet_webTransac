import { createRouter, createWebHistory } from "vue-router";
import ArticleList from "./pages/TournoiList.vue";
import ArticleDetail from "./pages/TournoiDetail.vue";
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
