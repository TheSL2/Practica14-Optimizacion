import { mount } from '@vue/test-utils'
import { describe, it, expect } from 'vitest'
import InputField from '@/components/InputField.vue'

describe('Componente InputField.vue', () => {
  it('renderiza la etiqueta label y el input correctamente', () => {
    const wrapper = mount(InputField, {
      props: {
        label: 'Nombre del Producto',
        name: 'nombre',
        modelValue: ''
      }
    })

    expect(wrapper.find('label').text()).toBe('Nombre del Producto')
    expect(wrapper.find('input').exists()).toBe(true)
  })

  it('muestra el mensaje de error cuando la propiedad error está presente', () => {
    const wrapper = mount(InputField, {
      props: {
        label: 'Precio',
        name: 'precio',
        modelValue: '',
        error: 'El precio es obligatorio'
      }
    })

    const errorSpan = wrapper.find('.error-msg')
    expect(errorSpan.exists()).toBe(true)
    expect(errorSpan.text()).toContain('El precio es obligatorio')
  })

  it('emite el evento update:modelValue cuando el usuario escribe en el input', async () => {
    const wrapper = mount(InputField, {
      props: {
        label: 'Stock',
        name: 'stock',
        modelValue: ''
      }
    })

    const input = wrapper.find('input')
    
    await input.setValue('50')

    expect(wrapper.emitted()).toHaveProperty('update:modelValue')
    
    expect(wrapper.emitted()['update:modelValue'][0]).toEqual(['50'])
  })
})