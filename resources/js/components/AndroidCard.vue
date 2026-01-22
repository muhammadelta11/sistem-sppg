<template>
  <div 
    class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-200"
    :class="[
      props.clickable ? 'cursor-pointer hover:shadow-md active:scale-[0.98]' : '',
      props.padding || 'p-4'
    ]"
    @click="handleClick"
  >
    <slot />
  </div>
</template>

<script setup>
const props = defineProps({
  clickable: {
    type: Boolean,
    default: false
  },
  padding: {
    type: String,
    default: 'p-4'
  }
});

const emit = defineEmits(['click']);

const handleClick = () => {
  if (props.clickable) {
    emit('click');
  }
};
</script>
