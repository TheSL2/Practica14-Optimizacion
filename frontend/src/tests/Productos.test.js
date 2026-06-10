import { mount, flushPromises } from '@vue/test-utils'
import { describe, it, expect, vi, beforeEach } from 'vitest'
import axios from 'axios'
import Productos from '@/views/admin/Productos.vue'
import { createPinia, setActivePinia } from 'pinia'

vi.mock('axios')

describe('Vista de Productos Administrativa', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
  })

  it('carga y muestra los productos desde la API en la tabla', async () => {
    axios.get.mockResolvedValue({
      data: {
        data: [
          { id: 1, nombre: 'Monitor Gamer', precio: 299.99, stock: 15 },
          { id: 2, nombre: 'Mouse Óptico', precio: 19.50, stock: 40 }
        ]
      }
    })
    
    const wrapper = mount(Productos)

    await flushPromises()

    expect(axios.get).toHaveBeenCalledWith('http://localhost:8000/api/productos')
    
    const htmlContent = wrapper.text()
    expect(htmlContent).toContain('Monitor Gamer')
    expect(htmlContent).toContain('Mouse Óptico')
  })
})