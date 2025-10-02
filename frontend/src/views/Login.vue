<template>
  <div>
    <h2>Login</h2>
    <form @submit.prevent="submit">
      <div><input v-model="email" placeholder="Email"/></div>
      <div><input v-model="password" type="password" placeholder="Password"/></div>
      <button>Login</button>
    </form>
    <p>Or <router-link to="/register">register</router-link></p>
  </div>
</template>
<script>
import api from '../services/api';
export default {
  data(){ return { email:'', password:'' } },
  methods:{
    async submit(){
      try{
        const res = await api.post('/login',{email:this.email,password:this.password});
        localStorage.setItem('token', res.data.token);
        localStorage.setItem('user', JSON.stringify(res.data.user));
        this.$router.push('/');
      }catch(e){
        alert(e.response?.data?.error || 'Login failed');
      }
    }
  }
}
</script>
