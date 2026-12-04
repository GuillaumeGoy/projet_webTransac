import { createRouter, createWebHistory } from "vue-router";
import ArticleList from "./pages/TournoiList.vue";
import ArticleDetail from "./pages/TournoiDetail.vue";
import NotFound from "./pages/NotFound.vue";

export default createRouter({
    history: createWebHistory("/app/"),
    routes: [
        { path: "/", name: "articles", component: TournoiList },
        { path: "/articles/:id", name: "article", component: TournoiDetail },
        { path: "/:pathMatch(.*)*", component: NotFound },
    ],
});
