import { createRouter, createWebHistory } from 'vue-router';
import Login from '../views/Login.vue';
import Register from '../views/Register.vue';
import Dashboard from '../views/Dashboard.vue';

const routes = [
  { path: '/', component: Dashboard, meta:{requiresAuth:true} },
  { path: '/login', component: Login },
  { path: '/register', component: Register }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

router.beforeEach((to,from,next)=>{
  const token = localStorage.getItem('token');
  if (to.meta.requiresAuth && !token) return next('/login');
  next();
});

export default router;
