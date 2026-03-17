<template>
  <div class="order-wrapper">
    <div class="card-box">

      <h2 class="title">🧾 สรุปยอดคำสั่งซื้อ</h2>

      <div class="mb-3 d-flex align-items-center gap-2">
        <select v-model="searchBy" class="form-select w-auto">
          <option value="table_no">🔎 ค้นหาตามโต๊ะ</option>
          <option value="order_id">🧾 ค้นหาตามรหัสคำสั่งซื้อ</option>
        </select>

        <input
          type="text"
          class="form-control"
          :placeholder="searchBy === 'table_no' ? 'กรอกหมายเลขโต๊ะ...' : 'กรอกรหัสคำสั่งซื้อ...'"
          v-model="searchText"
        />
      </div>

      <div v-if="loading" class="text-center">⏳ กำลังโหลดข้อมูล...</div>
      <div v-if="error" class="text-danger text-center">{{ error }}</div>

      <table v-if="paginatedOrders.length" class="minimal-table">
        <thead>
          <tr>
            <th>รหัส</th>
            <th>โต๊ะ</th>
            <th>ยอดรวม</th>
            <th>วันที่</th>
            <th>สถานะ</th>
            <th>รายละเอียด</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="(order,index) in paginatedOrders" :key="index">

            <td>{{ order.order_id }}</td>
            <td>{{ order.table_no }}</td>
            <td class="money">{{ order.total_amount.toFixed(2) }}</td>
            <td>{{ order.order_date }}</td>

            <td>
              <span :class="['status', getStatusClass(order.status)]">
                {{ order.status }}
              </span>
            </td>

            <td>
              <button class="btn-detail" @click="showDetails(order)">
                🔍 ดู
              </button>
            </td>

          </tr>
        </tbody>
      </table>

      <div v-else-if="!loading" class="text-center text-muted">
        ❗ ยังไม่มีข้อมูล
      </div>

      <div
        v-if="orderSummaries.length > 0"
        class="d-flex justify-content-between align-items-center mt-4"
      >
        <div>
          แสดง
          <select v-model.number="rowsPerPage" class="form-select d-inline-block w-auto mx-2">
            <option v-for="n in [5,10,20,50]" :key="n" :value="n">{{ n }}</option>
          </select>
          แถว
        </div>

        <div class="d-flex gap-2 align-items-center">
          <button class="btn-page" @click="prevPage" :disabled="currentPage === 1">◀</button>
          <span>{{ currentPage }} / {{ totalPages }}</span>
          <button class="btn-page" @click="nextPage" :disabled="currentPage === totalPages">▶</button>
        </div>
      </div>

      <!-- POPUP -->

      <div
        v-if="selectedOrder"
        class="modal fade show d-block"
        style="background-color: rgba(0,0,0,0.4);"
      >
        <div class="modal-dialog">
          <div class="modal-content popup-box">

            <div class="modal-header">
              <h5 class="modal-title">
                🧾 ออเดอร์ #{{ selectedOrder.order_id }} โต๊ะ {{ selectedOrder.table_no }}
              </h5>

              <button class="btn-close" @click="selectedOrder=null"></button>
            </div>

            <div class="modal-body">

<table class="order-detail-table">

<thead>
<tr>
<th class="food">รายการ</th>
<th class="qty">จำนวน</th>
<th class="price"></th>
</tr>
</thead>

<tbody>

<tr v-for="item in selectedOrder.items" :key="item.product_id">

<td class="food">
{{ item.product_name }}
</td>

<td class="qty">
x{{ item.quantity }}
</td>

<td class="price">
{{ Number(item.price).toFixed(2) }} บาท
</td>

</tr>

</tbody>

</table>

              <div class="bill-total">
                รวมทั้งหมด
                <span>
                  {{ selectedOrder.total_amount.toFixed(2) }} บาท
                </span>
              </div>

              <button class="btn-close-popup" @click="selectedOrder=null">
                ปิด
              </button>

            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script>
import { ref, onMounted, computed, watch } from "vue";

export default {

setup(){

const orders=ref([])
const loading=ref(true)
const error=ref(null)

const searchText=ref("")
const searchBy=ref("table_no")

const selectedOrder=ref(null)

const currentPage=ref(1)
const rowsPerPage=ref(10)

const fetchOrders=async()=>{

loading.value=true

try{

const res=await fetch("http://localhost/foodposvue/php_api/order_bill.php")
const data=await res.json()

if(data.success){

orders.value=data.data.map(o=>({
...o,
subtotal:Number(o.subtotal),
price:Number(o.price)
}))

}

}catch(err){

error.value=err.message

}

loading.value=false

}

onMounted(fetchOrders)

const filteredOrders=computed(()=>{

if(!searchText.value) return orders.value

const kw=searchText.value.toLowerCase()

return orders.value.filter(o=>{

if(searchBy.value==="table_no")
return o.table_no.toString().includes(kw)

if(searchBy.value==="order_id")
return o.order_id.toString().includes(kw)

})

})

const orderSummaries=computed(()=>{

const summary={}

filteredOrders.value.forEach(o=>{

const key=o.order_id

if(!summary[key]){

summary[key]={
order_id:o.order_id,
table_no:o.table_no,
items:[],
total_amount:0,
status:o.status,
order_date:o.order_date
}

}

summary[key].items.push(o)
summary[key].total_amount+=o.subtotal

})

return Object.values(summary)

})

const totalPages=computed(()=>{

return Math.ceil(orderSummaries.value.length/rowsPerPage.value)

})

const paginatedOrders=computed(()=>{

const start=(currentPage.value-1)*rowsPerPage.value
return orderSummaries.value.slice(start,start+rowsPerPage.value)

})

watch([rowsPerPage,searchText],()=>{

currentPage.value=1

})

const nextPage=()=>{

if(currentPage.value<totalPages.value)
currentPage.value++

}

const prevPage=()=>{

if(currentPage.value>1)
currentPage.value--

}

const showDetails=(order)=>{

selectedOrder.value=order

}

const getStatusClass=(status)=>{

if(status.includes("เสร็จ")) return "success"
if(status.includes("รอ")) return "pending"
if(status.includes("ยกเลิก")) return "cancel"

return ""

}

return{

loading,
error,
searchText,
searchBy,
selectedOrder,
paginatedOrders,
orderSummaries,
currentPage,
rowsPerPage,
totalPages,
nextPage,
prevPage,
getStatusClass,
showDetails

}

}

}
</script>
<style scoped>

/* PAGE */

.order-wrapper{
background:linear-gradient(180deg,#f8fafc,#eef2ff);
min-height:100vh;
padding:60px;
display:flex;
justify-content:center;
font-family:"Segoe UI",sans-serif;
}

.card-box{
background:white;
width:100%;
max-width:1500px;
padding:45px;
border-radius:24px;
box-shadow:0 20px 45px rgba(0,0,0,0.08);
}

/* TITLE */

.title{
text-align:center;
margin-bottom:35px;
font-weight:700;
font-size:30px;
letter-spacing:1px;
}

/* SEARCH */

.form-select,
.form-control{
height:48px;
font-size:16px;
border-radius:12px;
border:1px solid #e5e7eb;
box-shadow:0 2px 4px rgba(0,0,0,0.03);
}

.form-control:focus,
.form-select:focus{
border-color:#6366f1;
box-shadow:0 0 0 2px rgba(99,102,241,0.15);
}

/* TABLE */

.minimal-table{
width:100%;
border-collapse:separate;
border-spacing:0 16px;
font-size:18px;
}

.minimal-table thead th{
text-align:center;
font-size:15px;
font-weight:700;
color:#64748b;
padding-bottom:8px;
}

.minimal-table tbody tr{
background:#ffffff;
box-shadow:0 8px 20px rgba(0,0,0,0.05);
transition:all 0.25s ease;
border-radius:12px;
}

.minimal-table tbody tr:hover{
transform:translateY(-3px);
box-shadow:0 12px 25px rgba(0,0,0,0.08);
}

.minimal-table td{
text-align:center;
padding:20px;
font-size:17px;
}

.money{
font-weight:700;
font-size:18px;
color:#111827;
}

/* STATUS BADGE */

.status{
padding:6px 14px;
border-radius:20px;
font-size:14px;
font-weight:600;
display:inline-block;
}

.status.success{
background:#dcfce7;
color:#16a34a;
}

.status.pending{
background:#fef3c7;
color:#d97706;
}

.status.cancel{
background:#fee2e2;
color:#dc2626;
}

/* BUTTON */

.btn-detail{
background:linear-gradient(135deg,#6366f1,#4f46e5);
color:white;
border:none;
padding:10px 22px;
border-radius:12px;
cursor:pointer;
font-size:15px;
font-weight:600;
transition:0.2s;
}

.btn-detail:hover{
transform:translateY(-2px);
box-shadow:0 6px 14px rgba(79,70,229,0.3);
}

/* PAGINATION */

.btn-page{
background:white;
border:1px solid #e5e7eb;
padding:8px 14px;
border-radius:10px;
font-size:16px;
cursor:pointer;
transition:0.2s;
}

.btn-page:hover{
background:#6366f1;
color:white;
}

/* POPUP */

.popup-box{
border-radius:20px;
padding:10px;
box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

.modal-dialog{
max-width:520px;
}

.modal-title{
font-size:20px;
font-weight:700;
}

/* DETAIL TABLE */

.order-detail-table{
width:100%;
margin-top:15px;
border-collapse:collapse;
font-size:16px;
}

.order-detail-table th{
text-align:left;
border-bottom:2px solid #eee;
padding:12px;
font-weight:600;
color:#475569;
}

.order-detail-table td{
padding:14px 12px;
border-bottom:1px dashed #eee;
}

.food{
text-align:left;
font-size:16px;
font-weight:600;
color:#111827;
}

.qty{
text-align:center;
width:80px;
font-weight:600;
color:#6366f1;
}

.price{
text-align:right;
width:120px;
font-weight:600;
}

/* TOTAL */

.bill-total{
display:flex;
justify-content:space-between;
font-weight:700;
font-size:20px;
margin-top:22px;
padding-top:10px;
border-top:2px dashed #ddd;
}

/* CLOSE BUTTON */

.btn-close-popup{
width:100%;
margin-top:20px;
background:linear-gradient(135deg,#6366f1,#4f46e5);
color:white;
border:none;
padding:13px;
border-radius:12px;
font-size:16px;
font-weight:600;
cursor:pointer;
transition:0.2s;
}

.btn-close-popup:hover{
transform:translateY(-2px);
box-shadow:0 6px 16px rgba(79,70,229,0.3);
}

</style>