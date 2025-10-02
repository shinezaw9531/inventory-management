<template>
  <div>
    <div style="display:flex;justify-content:space-between;align-items:center">
      <h1>Inventory Management and sale product</h1>
      <div>
        <button @click="logout">Logout</button>
      </div>
    </div>
    <ProductForm @created="reload" />
    <ProductList ref="plist" />
  </div>
</template>
<script>
import ProductList from '../components/ProductList.vue';
import ProductForm from '../components/ProductForm.vue';
export default {
  components:{ProductList, ProductForm},
  methods:{
    logout(){ localStorage.removeItem('token'); localStorage.removeItem('user'); this.$router.push('/login'); },
    reload(){ this.$refs.plist.fetch(); }
  }
}
</script>
