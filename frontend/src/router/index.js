import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const routes = [
  {
    path: '/catalogo',
    name: 'catalogo',
    component: () => import('../views/CatalogueView.vue')
  },
  { 
    path: '/', 
    component: () => import('@/views/HomeView.vue')
  },
  { 
    path: '/catalogo', 
    component: () => import('@/views/CatalogueView.vue')
  },
  { 
    path: '/catalogo/:id', 
    component: () => import('@/views/ProductoDetalle.vue'),
    props: true
  },
  { 
    path: '/login', 
    name: 'login', 
    component: () => import('@/views/LoginView.vue')
  },

  {
    path: '/admin',
    component: () => import('@/layouts/AdminLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      { 
        path: '', 
        name: 'admin-dashboard', 
        component: () => import('@/views/admin/Dashboard.vue')
      },
      { 
        path: 'productos', 
        component: () => import('@/views/admin/Productos.vue')
      },
      { path: 'nuevo', 
        name: 'admin-nuevo', 
        component: () => import('@/views/admin/NuevoProducto.vue') 
      }
    ]
  },

  {
    path: '/admin/productos',
    name: 'admin-productos',
    component: () => import('../views/AdminProductosView.vue'),
    meta: { requiereAutenticacion: true }
  },

  {
    path: '/admin/productos/nuevo',
    name: 'admin-productos-nuevo',
    component: () => import('../views/AdminFormView.vue'),
    meta: { requiereAutenticacion: true }
  },

  {
    path: '/admin/productos/editar/:id',
    name: 'admin-productos-editar',
    component: () => import('../views/AdminFormView.vue'),
    meta: { requiereAutenticacion: true },
    props: true
  },


  {
    path: '/register',
    name: 'register',
    component: () => import('../views/RegisterView.vue')
  },
  {
    path: '/carrito',
    name: 'carrito',
    component: () => import('../views/CartView.vue')
  },

  { 
    path: '/:pathMatch(.*)*', 
    name: 'NotFound', 
    component: () => import('@/views/NotFound.vue')
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

router.beforeEach((to, from, next) => {

  if (to.matched.some(record => record.meta.requiereAutenticacion)) {
    const token = localStorage.getItem('token')
    
    if (!token) {
      alert('Acceso denegado. Debes iniciar sesión como administrador.')
      next('/login')
    } else {
      next()
    }
  } else {
    next()
  }
})

export default router