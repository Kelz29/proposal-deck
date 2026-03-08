import { createRouter, createWebHistory } from "vue-router";

const routes = [
  {
    path: "/",
    name: "Landing",
    component: () => import("../views/Landing.vue"),
    meta: { title: "View your proposal" },
  },
  {
    path: "/p/:token",
    name: "Proposal",
    component: () => import("../views/Proposal.vue"),
    meta: { title: "Proposal" },
  },
  {
    path: "/privacy",
    name: "Privacy",
    component: () => import("../views/Privacy.vue"),
    meta: { title: "Privacy" },
  },
  {
    path: "/:pathMatch(.*)*",
    redirect: "/",
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.afterEach((to) => {
  const title = to.meta?.title;
  if (title) document.title = `${title} – Smart Macmane`;
});

export default router;
