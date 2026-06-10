import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import { setupResponseInterceptor } from './plugins/axios'
import { vCan } from './directives/can'

const app = createApp(App)

app.use(createPinia())
app.use(router)

setupResponseInterceptor(router)

app.directive('can', vCan)

app.mount('#app')