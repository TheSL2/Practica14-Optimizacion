<script setup>
defineProps({
  label: {
    type: String,
    required: true
  },
  name: {
    type: String,
    required: true
  },
  modelValue: {
    type: [String, Number],
    default: ''
  },
  type: {
    type: String,
    default: 'text'
  },
  error: {
    type: String,
    default: ''
  }
})

defineEmits(['update:modelValue'])
</script>

<template>
  <div class="campo">
    <label :for="name">{{ label }}</label>
    <input
      :id="name"
      :type="type"
      :value="modelValue"
      @input="$emit('update:modelValue', $event.target.value)"
      :class="{ error: error }"
    />
    <span class="error-msg" v-if="error">{{ error }}</span>
  </div>
</template>

<style scoped>
.campo {
  display: flex;
  flex-direction: column;
  margin-bottom: 15px;
}
label {
  font-weight: 600;
  margin-bottom: 5px;
  color: #334155;
}
input {
  padding: 10px;
  border: 1px solid #cbd5e1;
  border-radius: 6px;
  font-size: 1rem;
}
input.error {
  border-color: #ef4444;
  background-color: #fef2f2;
}
.error-msg {
  color: #ef4444;
  font-size: 0.85rem;
  margin-top: 4px;
}
</style>