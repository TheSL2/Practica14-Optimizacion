import { useAuthStore } from '@/stores/auth'
import { watchEffect } from 'vue'

export const vCan = {
  mounted(el, binding) {
    const auth = useAuthStore()
    const permisoRequerido = binding.value

    el._stopWatch = watchEffect(() => {

      const tienePermisosObjeto = auth.permisos && typeof auth.permisos === 'object'      
      const tienePermiso = tienePermisosObjeto && auth.permisos[permisoRequerido] === true

      if (!tienePermiso) {
        el.style.display = 'none'
      } else {
        el.style.display = ''
      }
    })
  },

  unmounted(el) {
    if (el._stopWatch) el._stopWatch()
  }
}