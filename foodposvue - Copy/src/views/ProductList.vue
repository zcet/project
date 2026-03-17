<template>
  <div class="pos-bg py-4">
    <div class="container-fluid">
      <div class="row g-4">

        <div class="col-lg-8">
          <div class="pos-card p-4">

            <div class="d-flex justify-content-between align-items-start mb-4">

              <div>
                <h4 class="mb-3">🍽️ เมนูอาหาร</h4>

                <div class="d-flex gap-2 flex-wrap">

                  <button class="btn btn-outline-dark btn-sm"
                  :class="{active:selectedCategory===0}"
                  @click="selectedCategory=0">
                  ทั้งหมด
                  </button>

                  <button class="btn btn-outline-primary btn-sm"
                  :class="{active:selectedCategory===1}"
                  @click="selectedCategory=1">
                  🍜 อาหาร
                  </button>

                  <button class="btn btn-outline-success btn-sm"
                  :class="{active:selectedCategory===2}"
                  @click="selectedCategory=2">
                  🥤 เครื่องดื่ม
                  </button>

                  <button class="btn btn-outline-warning btn-sm"
                  :class="{active:selectedCategory===3}"
                  @click="selectedCategory=3">
                  🍰 ของหวาน
                  </button>

                </div>
              </div>

              <select v-model="selectedTable" class="form-select table-select">
                <option disabled value="">โต๊ะ</option>
                <option v-for="table in tables" :key="table" :value="table">
                  โต๊ะ {{ table }}
                </option>
              </select>

            </div>

            <div class="row">
              <div
                class="col-md-3 mb-4"
                v-for="product in filteredProducts"
                :key="product.product_id"
              >
                <div class="food-card text-center">

                  <img
                    :src="'http://localhost/foodposvue/php_api/uploads/' + product.image"
                    class="img-fluid mb-3"
                  >

                  <h6>{{ product.product_name }}</h6>

                  <p class="price-text">{{ product.price }} บาท</p>

                  <button class="btn btn-success w-100" @click="addToCart(product)">
                    สั่ง
                  </button>

                </div>
              </div>
            </div>

          </div>
        </div>

        <div class="col-lg-4">
          <div class="pos-card p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0">📋 รายการสั่งซื้อ</h5>
              <span class="date-badge">{{ today }}</span>
            </div>

            <table class="table table-borderless" v-if="cart.length">

              <thead>
                <tr>
                  <th>สินค้า</th>
                  <th>จำนวน</th>
                  <th>รวม</th>
                  <th></th>
                </tr>
              </thead>

              <tbody>
                <tr v-for="(item,index) in cart" :key="index">
                  <td>{{ item.product_name }}</td>
                  <td>{{ item.quantity }}</td>
                  <td>{{ (item.price * item.quantity).toFixed(2) }}</td>
                  <td>
                    <button class="btn btn-sm btn-danger"
                    @click="removeFromCart(index)">
                    ลบ
                    </button>
                  </td>
                </tr>
              </tbody>

            </table>

            <div v-else class="text-center text-muted py-3">
              ไม่มีสินค้าในตะกร้า
            </div>

            <hr>

            <div class="d-flex justify-content-between fw-bold mb-3">
              <span>รวมทั้งหมด</span>
              <span>{{ totalPrice.toFixed(2) }} บาท</span>
            </div>

            <button
            v-if="cart.length"
            class="btn btn-danger w-100"
            @click="submitOrder">
            ยืนยันการสั่งซื้อ
            </button>

          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from "vue"
import Swal from "sweetalert2"

export default {

setup(){

const products = ref([])
const cart = ref([])
const selectedTable = ref("")
const selectedCategory = ref(0)

const tables=[1,2,3,4,5,6,7,8,9,10,11,12,13,14,15]

const today = new Date().toLocaleDateString("th-TH")

const fetchProducts = async()=>{

const res = await fetch("http://127.0.0.1/foodposvue/php_api/show_product.php")
const result = await res.json()

if(result.success){
products.value = result.data
}

}

const filteredProducts = computed(()=>{

if(selectedCategory.value===0){
return products.value
}

return products.value.filter(
p => p.category_id == selectedCategory.value
)

})

const addToCart = (product)=>{

if(!selectedTable.value){

Swal.fire({
icon:"warning",
title:"แจ้งเตือน",
text:"กรุณาเลือกโต๊ะก่อนสั่งอาหาร"
})

return
}

const existing = cart.value.find(
item=>item.product_id === product.product_id
)

if(existing){
existing.quantity++
}else{

cart.value.push({
product_id:product.product_id,
product_name:product.product_name,
price:parseFloat(product.price),
quantity:1
})

}

Swal.fire({
icon:"success",
title:"เพิ่มสินค้าแล้ว",
timer:1000,
showConfirmButton:false
})

}

const removeFromCart = (index)=>{
cart.value.splice(index,1)
}

const totalPrice = computed(()=>{

return cart.value.reduce(
(sum,item)=>sum+item.price*item.quantity,0
)

})

const submitOrder = async()=>{

if(!selectedTable.value){

Swal.fire({
icon:"warning",
title:"กรุณาเลือกโต๊ะก่อน"
})

return
}

if(!cart.value.length){

Swal.fire({
icon:"warning",
title:"ไม่มีสินค้าในตะกร้า"
})

return
}

const confirm = await Swal.fire({
title:"ยืนยันการสั่งซื้อ",
text:`ต้องการเพิ่มออเดอร์ให้โต๊ะ ${selectedTable.value} หรือไม่`,
icon:"question",
showCancelButton:true,
confirmButtonText:"ยืนยัน",
cancelButtonText:"ยกเลิก"
})

if(!confirm.isConfirmed){
return
}

const orderData={
table_no:selectedTable.value,
items:cart.value,
total:totalPrice.value
}

try{

const response = await fetch(
"http://127.0.0.1/foodposvue/php_api/create_order.php",
{
method:"POST",
headers:{
"Content-Type":"application/json"
},
body:JSON.stringify(orderData)
}
)

const result = await response.json()

if(result.success){

cart.value=[]

Swal.fire({
icon:"success",
title:`เพิ่มออเดอร์โต๊ะ ${selectedTable.value} สำเร็จ`,
timer:1500,
showConfirmButton:false
})

}else{

Swal.fire({
icon:"error",
title:"เกิดข้อผิดพลาด",
text:result.message
})

}

}catch(err){

Swal.fire({
icon:"error",
title:"Server Error"
})

}

}

onMounted(fetchProducts)

return{
products,
filteredProducts,
selectedCategory,
cart,
selectedTable,
tables,
today,
addToCart,
removeFromCart,
submitOrder,
totalPrice
}

}
}
</script>

<style>
.pos-bg{
background:linear-gradient(135deg,#eef2f7,#d9e4f5);
min-height:100vh;
}

.pos-card{
background:#ffffff;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
transition:0.2s;
}

.pos-card:hover{
box-shadow:0 12px 30px rgba(0,0,0,0.12);
}

.food-card{
background:white;
border-radius:18px;
padding:18px;
box-shadow:0 5px 15px rgba(0,0,0,0.08);
transition:all 0.2s;
cursor:pointer;
}

.food-card:hover{
transform:translateY(-6px);
box-shadow:0 12px 20px rgba(0,0,0,0.15);
}

.food-card img{
width:100%;
height:150px;
object-fit:cover;
border-radius:12px;
display:block;
}
.food-card h6{
font-weight:600;
margin-top:5px;
}

.price-text{
color:#28a745;
font-weight:700;
font-size:15px;
}

.btn-outline-dark.active,
.btn-outline-primary.active,
.btn-outline-success.active,
.btn-outline-warning.active{
color:white;
}

.btn-outline-dark.active{
background:#212529;
}

.btn-outline-primary.active{
background:#0d6efd;
}

.btn-outline-success.active{
background:#198754;
}

.btn-outline-warning.active{
background:#ffc107;
}

.table{
font-size:14px;
}

.table th{
color:#555;
font-weight:600;
}

.table td{
vertical-align:middle;
}

.date-badge{
background:#f1f3f5;
padding:5px 12px;
border-radius:20px;
font-size:13px;
}

.btn-success{
border-radius:10px;
font-weight:600;
}

.btn-danger{
border-radius:10px;
}

.form-select{
border-radius:10px;
padding:6px 10px;
}

.table-select{
width:150px;
height:40px;
font-size:15px;
border-radius:10px;
}

@media (max-width:768px){

.food-card img{
height:100px;
}

.pos-card{
padding:15px;
}

}
</style>