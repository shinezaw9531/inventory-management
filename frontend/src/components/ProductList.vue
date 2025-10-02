<template>
  <div>
    <h2>Products</h2>
    <table border="1" cellpadding="6">
      <tr><th>ID</th><th>Name</th><th>SKU</th><th>Price</th><th>Qty</th><th>Actions</th></tr>
      <tr v-for="p in products" :key="p.id">
        <td>{{p.id}}</td>
        <td>{{p.name}}</td>
        <td>{{p.sku}}</td>
        <td>{{p.price}}</td>
        <td>{{p.qty ?? 0}}</td>
        <td>
          <button @click="edit(p)">Edit</button>
          <button @click="del(p.id)">Delete</button>
          <button @click="adjust(p.id)">Adjust Stock</button>
          <button @click="sale(p.id)">Sale</button>
        </td>
      </tr>
    </table>
  </div>
</template>
<script>
import api from '../services/api';
export default {
  data(){ return { products: [] } },
  methods:{
    async fetch(){
      const res = await api.get('/inventory');
      this.products = res.data;
    },
    async del(id){
      if(!confirm('Delete?')) return;
      await api.delete('/products/'+id);
      this.fetch();
    },
    async edit(p){
      const name = prompt('Name', p.name);
      if (!name) return;
      await api.put('/products/'+p.id,{...p, name});
      this.fetch();
    },
    async adjust(id){
      const q = parseInt(prompt('Set quantity'));
      if (isNaN(q)) return;
      await api.post('/inventory/'+id+'/adjust',{qty:q});
      this.fetch();
    },
    async sale(id){
      const q = parseInt(prompt('Quantity to sell'));
      if (isNaN(q)) return;
      try{
        await api.post('/inventory/'+id+'/sale',{qty:q});
        this.fetch();
      }catch(e){ alert(e.response?.data?.error || 'Sale failed') }
    }
  },
  mounted(){ this.fetch() }
}
</script>
