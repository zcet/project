<template>
  <nav class="navbar navbar-expand-lg pastel-navbar shadow-sm">
    <div class="container">

      <!-- Brand -->
      <router-link class="navbar-brand brand-text" to="/">
        🛍️ Food POS
      </router-link>

      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">

          <!-- Logged In -->
          <template v-if="isLoggedIn">  
            <li class="nav-item">
              <router-link class="nav-link" to="/orders">
                📦 Orders
              </router-link>
            </li>

            <li class="nav-item">
              <router-link class="nav-link" to="/show_orders">
                📋 Details
              </router-link>
            </li>

            <li class="nav-item">
              <router-link class="nav-link" to="/product_edit">
                ➕Edit Product
              </router-link>
            </li>
            <li class="nav-item">
              <router-link class="nav-link" to="/category/edit/:id">
                ➕Edit Category
              </router-link>
            </li>

            <li class="nav-item">
              <router-link class="nav-link" to="/report">
                📊 Report
              </router-link>
            </li>

            <li class="nav-item">
              <a class="nav-link logout-btn" href="#" @click="logout">
                🚪 Logout
              </a>
            </li>
          </template>

          <!-- Not Logged In -->
          <template v-else>
            <li class="nav-item">
              <router-link class="nav-link" to="/">
                🍽️ Menu
              </router-link>
            </li>

            <li class="nav-item">
              <router-link class="nav-link" to="/login">
                🔐 Login
              </router-link>
            </li>
          </template>

        </ul>

        
      </div>
    </div>
  </nav>

  <router-view />
</template>

<script>
export default {
  name: "Navbar",
  data() {
    return {
      isLoggedIn: false,
    };
  },
  mounted() {
    this.checkLogin();
  },
  methods: {
    checkLogin() {
      this.isLoggedIn = localStorage.getItem("adminLogin") === "true";
    },
    logout() {
      if (confirm("ต้องการออกจากระบบหรือไม่?")) {
        localStorage.clear();
        this.isLoggedIn = false;
        this.$router.push("/");
      }
    },
  },
  watch: {
    $route() {
      this.checkLogin();
    },
  },
};
</script>

<style scoped>

/* 🌈 Pastel Background */
.pastel-navbar {
  background: linear-gradient(90deg, #b7e4f9, #d0f4de);
  height: 80px;
}

.brand-text {
  font-weight: 600;
  font-size: 20px;
  color: #2c3e50 !important;
  letter-spacing: 0.5px;
}

.nav-link {
  color: #34495e !important;
  font-weight: 500;
  transition: all 0.2s ease;
}

.nav-link:hover {
  color: #1d3557 !important;
  transform: translateY(-1px);
}

.logout-btn {
  color: #e63946 !important;
  font-weight: 600;
}


.search-box input {
  border-radius: 20px;
  border: none;
  padding-left: 15px;
  background-color: #ffffffcc;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.search-box input:focus {
  outline: none;
  box-shadow: 0 0 0 2px #a8dadc;
}

</style>