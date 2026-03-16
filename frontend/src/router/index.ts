import { createWebHistory, createRouter } from "vue-router";

const routes = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes: [
        {
            path: "/",
            name: "Home",
            component: () => import('../views/Home.vue')
        },
        {
            path:"/questions",
            name:"Questions",
            component: () => import('../views/questions/index.vue')
        },
        {
            path:"/register",
            name:"Register",
            component: ()=> import('../views/auth/Register.vue')
        },
        {
            path:"/login",
            name:"Login",
            component : ()=> import('../views/auth/Login.vue')
        },
        {
            path:"/questions/:id",
            name:"Question",
            component: ()=> import('../views/questions/QuestionDetails.vue')
        },
        {
            path:"/questions/:id/edit",
            name:"EditQuestion",
            component:()=>import('../views/questions/Edit.vue')
        },
        {
            path:"/questions/create",
            name:"CreateQuestion",
            component:()=>import('../views/questions/Create.vue')
        },
        {
            path:"/profile",
            name:"Profile",
            component:()=>import('../views/Profile.vue')
        },
        {
            path:"/favorites",
            name:"Favorites",
            component:()=>import('../views/Favorites.vue')
        }

    ]
})


export default routes;