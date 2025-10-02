<template>
  <div>
    <h2>Register</h2>
    <form @submit.prevent="submit">
      <div><input v-model="name" placeholder="Name"/></div>
      <div><input v-model="email" placeholder="Email"/></div>
      <div><input v-model="password" type="password" placeholder="Password"/></div>
      <button>Register</button>
    </form>
    <p>Have account? <router-link to="/login">Login</router-link></p>
  </div>
</template>
<script>
import api from '../services/api';
export default {
  data(){ return { name:'', email:'', password:'' } },
  methods:{
    async submit(){
      try{
        const res = await api.post('/register',{name:this.name,email:this.email,password:this.password});
        localStorage.setItem('token', res.data.token);
        localStorage.setItem('user', JSON.stringify(res.data.user));
        this.$router.push('/');
      }catch(e){
        alert(e.response?.data?.message || 'Register failed');
      }
    }
  }
}
</script>
