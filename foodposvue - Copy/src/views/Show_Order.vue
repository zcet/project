```vue
<template>

<div class="order-wrapper">

<div class="card-box">

<h2 class="title">📋 รายการออเดอร์ล่าสุด</h2>

<table class="order-table">

<thead>
<tr>
<th>รหัส</th>
<th>โต๊ะ</th>
<th>จำนวนรายการ</th>
<th>ราคารวม</th>
<th>สถานะ</th>
<th>วันที่สั่ง</th>
<th>จัดการ</th>
</tr>
</thead>

<tbody>

<tr v-for="order in latestOrders" :key="order.order_id">

<td>{{order.order_id}}</td>

<td>โต๊ะ {{order.table_no}}</td>

<td>
<span class="badge">
{{order.items.length}} รายการ
</span>
</td>

<td class="money">
{{order.total}} บาท
</td>

<td>
<span class="status" :class="order.status">
{{order.status}}
</span>
</td>

<td class="date">
{{order.order_date}}
</td>

<td>
<button class="view-btn" @click="openPopup(order)">
ดู
</button>
</td>

</tr>

</tbody>

</table>

</div>


<!-- POPUP -->

<div v-if="selectedOrder" class="popup">

<div class="popup-card">

<h3 class="popup-title">
📦 รายการสินค้า โต๊ะ {{selectedOrder.table_no}}
</h3>

<table class="item-table">

<thead>
<tr>
<th>สินค้า</th>
<th>จำนวน</th>
<th></th>
</tr>
</thead>

<tbody>

<tr v-for="item in selectedOrder.items" :key="item.product_id">

<td class="food">
{{item.product_name}}
</td>

<td class="qty"> x
{{item.quantity}}
</td>

<td class="price">
{{item.subtotal}} บาท
</td>

</tr>

</tbody>

</table>

<div class="total-box">
<span>รวมทั้งหมด</span>
<span>{{selectedOrder.total}} บาท</span>
</div>

<div class="status-box">

<label>สถานะออเดอร์</label>

<select
class="status-dropdown"
v-model="orderStatus"
@change="updateAllStatus(selectedOrder,orderStatus)"
>

<option value="รอดำเนินการ">🟡 รอดำเนินการ</option>
<option value="เสร็จแล้ว">🟢 เสร็จแล้ว</option>
<option value="ยกเลิก">🔴 ยกเลิก</option>

</select>

</div>

<div class="popup-buttons">

<button
v-if="orderStatus==='ยกเลิก'"
class="delete-btn"
@click="deleteOrder(selectedOrder)"
>

🗑 ลบออเดอร์

</button>

<button
class="close-btn"
@click="selectedOrder=null"
>

ปิด

</button>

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

const orders = ref([])
const selectedOrder = ref(null)
const orderStatus = ref("รอดำเนินการ")

const fetchOrders = async () => {

try{

const res = await fetch(
"http://127.0.0.1/foodposvue/php_api/show_orders.php"
)

const text = await res.text()
const data = JSON.parse(text)

if(data.success){

orders.value = data.data

}

}catch(e){

console.error(e)

}

}

onMounted(()=>{

fetchOrders()
setInterval(fetchOrders,3000)

})

const groupedOrders = computed(()=>{

const map = {}

orders.value.forEach(o=>{

if(!map[o.order_id]){

map[o.order_id] = {
order_id:o.order_id,
table_no:o.table_no,
order_date:o.order_date,
items:[],
total:0,
status:o.status
}

}

map[o.order_id].items.push(o)
map[o.order_id].total += Number(o.subtotal)

})

return Object.values(map).sort((a,b)=>b.order_id - a.order_id)

})

const latestOrders = computed(()=>{

return groupedOrders.value.slice(0,10)

})

const openPopup = (order)=>{

selectedOrder.value = order
orderStatus.value = order.status || "รอดำเนินการ"

}

const updateAllStatus = async(order,status)=>{

for(const item of order.items){

await fetch(
"http://127.0.0.1/foodposvue/php_api/show_orders.php",
{
method:"POST",
headers:{
"Content-Type":"application/json"
},
body:JSON.stringify({

order_id:order.order_id,
product_id:item.product_id,
status:status

})
}
)

}

fetchOrders()

}

const deleteOrder = async(order)=>{

const result = await Swal.fire({
title:"ลบออเดอร์ ?",
text:"ต้องการลบออเดอร์นี้หรือไม่",
icon:"warning",
showCancelButton:true,
confirmButtonColor:"#ef4444",
cancelButtonColor:"#6366f1",
confirmButtonText:"ลบ",
cancelButtonText:"ยกเลิก"
})

if(!result.isConfirmed) return

try{

for(const item of order.items){

await fetch(
"http://127.0.0.1/foodposvue/php_api/show_orders.php",
{
method:"POST",
headers:{
"Content-Type":"application/json"
},
body:JSON.stringify({
order_id:order.order_id,
product_id:item.product_id
})
}
)

}

await Swal.fire({
icon:"success",
title:"ลบสำเร็จ",
timer:1500,
showConfirmButton:false
})

selectedOrder.value = null
fetchOrders()

}catch(err){

Swal.fire({
icon:"error",
title:"ลบไม่สำเร็จ"
})

}

}

return{

latestOrders,
selectedOrder,
openPopup,
updateAllStatus,
orderStatus,
deleteOrder

}

}

}

</script>


<style scoped>

.order-wrapper{
background:#f4f6fb;
min-height:100vh;
padding:60px;
display:flex;
justify-content:center;
}

.card-box{
background:#fff;
width:100%;
max-width:1400px;
padding:40px;
border-radius:22px;
box-shadow:0 15px 35px rgba(0,0,0,0.06);
}

.title{
text-align:center;
margin-bottom:35px;
font-size:28px;
font-weight:700;
}

.order-table{
width:100%;
border-collapse:separate;
border-spacing:0 14px;
}

.order-table th{
text-align:center;
font-size:16px;
font-weight:700;
padding:14px;
}

.order-table td{
padding:18px;
text-align:center;
}

.order-table tbody tr{
background:white;
box-shadow:0 6px 16px rgba(0,0,0,0.06);
}

.badge{
background:#eef2ff;
color:#6366f1;
padding:6px 14px;
border-radius:14px;
}

.money{
font-weight:700;
}

.status{
padding:6px 12px;
border-radius:10px;
font-weight:600;
}

.status.รอดำเนินการ{
background:#fef3c7;
color:#92400e;
}

.status.เสร็จแล้ว{
background:#dcfce7;
color:#166534;
}

.status.ยกเลิก{
background:#fee2e2;
color:#991b1b;
}

.view-btn{
background:#6366f1;
color:white;
border:none;
padding:10px 20px;
border-radius:12px;
cursor:pointer;
}

.popup{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.35);
display:flex;
justify-content:center;
align-items:center;
}

.popup-card{
background:white;
width:520px;
padding:35px;
border-radius:20px;
}

.popup-title{
text-align:center;
font-size:22px;
font-weight:700;
margin-bottom:20px;
}

.item-table{
width:100%;
border-collapse:collapse;
}

.item-table th{
background:#f1f5f9;
padding:12px;
}

.item-table td{
padding:12px;
border-bottom:1px solid #eee;
}

.food{
text-align:left;
font-weight:600;
}

.total-box{
display:flex;
justify-content:space-between;
margin-top:18px;
font-size:18px;
font-weight:700;
background:#f8fafc;
padding:12px;
border-radius:10px;
}

.status-box{
margin-top:20px;
display:flex;
flex-direction:column;
gap:8px;
}

.status-dropdown{
padding:10px;
border-radius:10px;
border:1px solid #ddd;
}

.popup-buttons{
display:flex;
gap:10px;
margin-top:25px;
}

.delete-btn{
flex:1;
background:#ef4444;
color:white;
border:none;
padding:12px;
border-radius:12px;
}

.close-btn{
flex:1;
background:#6366f1;
color:white;
border:none;
padding:12px;
border-radius:12px;
}

</style>

