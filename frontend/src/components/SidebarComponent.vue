<script setup>

</script>
<template>
  <aside class="sidebar">
    <h3 class="brand">MovieApp</h3>
    <ul class="menu">
      <li>
        <router-link to="/admin/movies">Movies</router-link>
      </li>
      <li>
        <router-link to="/admin/rooms">Rooms</router-link>
      </li>
      <li>
        <router-link to="/admin/schedules">Schedules</router-link>
      </li>
    </ul>
  </aside>
</template>

<style scoped>
  .sidebar{
    width: 240px;
    background-color: rgba(12, 188, 12, 0.826);
    padding: 16px 0;
    box-sizing: border-box;
    flex-shrink: 0;
  }
  .brand{
    color: white;
    margin: 0 0 20px 16px;
  }
  ul{
    list-style: none;
    padding: 0;
    margin: 0;
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  li {
    width: 100%;
  }
  .menu a {
    display: block;
    width: 100%;
    box-sizing: border-box;
    padding: 10px 20px;
    color: white;
    text-decoration: none;

  }
  .menu a.router-link-active{
    background-color: white;
    color: black;
    font-weight: 700;
  }
  
</style>