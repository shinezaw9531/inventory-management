<template>
  <div>
    <h3>Create Product</h3>
    <form @submit.prevent="submit">
      <input v-model="name" placeholder="Name" /> <input v-model="sku" placeholder="SKU" /> <input v-model.number="price" placeholder="Price" />
      <button>Create</button>
    </form>
  </div>
</template>
<script>
import api from '../services/api';
export default {
  data(){ return { name:'', sku:'', price:0 } },
  methods:{
    async submit(){
      try{
        await api.post('/products',{name:this.name, sku:this.sku, price:this.price});
        this.$emit('created');
        this.name=''; this.sku=''; this.price=0;
      }catch(e){ alert(e.response?.data?.message || 'Create failed') }
    }
  }
}
</script>
