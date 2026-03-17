<template>
<div class="container mt-5">

<h3 class="mb-4">📊 เมนูรายงานการขาย</h3>

<div class="row mb-4">

<div class="col-md-3">
<div class="report-card top" @click="loadTop">
🏆 สินค้าขายดี
</div>
</div>

<div class="col-md-3">
<div class="report-card day" @click="changeType('day')">
📅 รายวัน
</div>
</div>

<div class="col-md-3">
<div class="report-card month" @click="loadMonth">
🗓️ รายเดือน
</div>
</div>

<div class="col-md-3">
<div class="report-card year" @click="loadYear">
📆 รายปี
</div>
</div>

</div>

<!-- เลือกวัน -->
<div v-if="type=='day'" class="mb-3">
📅 เลือกวัน :
<input type="date" v-model="date">
<button class="btn btn-success ms-2" @click="loadDay">ค้นหา</button>
</div>

<!-- MESSAGE -->
<div v-if="message" class="alert alert-warning text-center">
{{message}}
</div>

<!-- TABLE -->
<table class="table table-bordered" v-if="rows.length">

<thead>

<tr v-if="type=='top'">
<th>#</th>
<th>สินค้า</th>
<th>จำนวนขาย</th>
</tr>

<tr v-if="type=='day'">
<th>#</th>
<th>Order ID</th>
<th>วันที่</th>
<th>ยอดรวม</th>
</tr>

<tr v-if="type=='month'">
<th>#</th>
<th>เดือน</th>
<th>ยอดรวม</th>
</tr>

<tr v-if="type=='year'">
<th>#</th>
<th>ปี</th>
<th>ยอดรวม</th>
</tr>

</thead>

<tbody>

<tr v-for="(r,i) in rows" :key="i">

<td>{{i+1}}</td>

<!-- TOP PRODUCT -->
<template v-if="type=='top'">
<td>{{r.product_name}}</td>
<td>{{r.qty}}</td>
</template>

<!-- DAY -->
<template v-if="type=='day'">
<td>{{r.id}}</td>
<td>{{r.order_date}}</td>
<td>{{r.total}}</td>
</template>

<!-- MONTH -->
<template v-if="type=='month'">
<td>{{monthName(r.month)}}</td>
<td>{{r.total}}</td>
</template>

<!-- YEAR -->
<template v-if="type=='year'">
<td>{{r.year}}</td>
<td>{{r.total}}</td>
</template>

</tr>

</tbody>

</table>

<div v-if="rows.length && type!='top'" class="total-box">
💰 รวมทั้งหมด {{total}} บาท
</div>

</div>
</template>

<script>
import axios from "axios"

export default{

data(){
return{
type:"",
date:"",
rows:[],
message:""
}
},

computed:{
total(){
return this.rows.reduce((sum,r)=>sum+parseFloat(r.total || 0),0)
}
},

methods:{

reset(){
this.rows=[]
this.message=""
},

changeType(t){
this.type=t
this.reset()
this.message="กรุณาเลือกวัน"
},

monthName(m){

const months=[
"มกราคม","กุมภาพันธ์","มีนาคม","เมษายน",
"พฤษภาคม","มิถุนายน","กรกฎาคม","สิงหาคม",
"กันยายน","ตุลาคม","พฤศจิกายน","ธันวาคม"
]

return months[m-1]
},

async loadTop(){

this.type="top"
this.reset()

let res = await axios.get(
"http://localhost/foodposvue/php_api/report_orders.php",
{ params:{ type:"top_product" } }
)

this.rows=res.data

if(!this.rows.length){
this.message="ไม่มีข้อมูลในตาราง"
}

},

async loadDay(){

if(!this.date){
this.message="กรุณาเลือกวัน"
return
}

this.reset()

let res = await axios.get(
"http://localhost/foodposvue/php_api/report_orders.php",
{
params:{
type:"day",
date:this.date
}
})

this.rows=res.data

if(!this.rows.length){
this.message="ไม่มีข้อมูลในตาราง"
}

},

async loadMonth(){

this.type="month"
this.reset()

let res = await axios.get(
"http://localhost/foodposvue/php_api/report_orders.php",
{
params:{ type:"month" }
})

this.rows=res.data

if(!this.rows.length){
this.message="ไม่มีข้อมูลในตาราง"
}

},

async loadYear(){

this.type="year"
this.reset()

let res = await axios.get(
"http://localhost/foodposvue/php_api/report_orders.php",
{
params:{ type:"year" }
})

this.rows=res.data

if(!this.rows.length){
this.message="ไม่มีข้อมูลในตาราง"
}

}

}

}
</script>

<style>

.report-card{
padding:35px;
text-align:center;
font-size:22px;
border-radius:15px;
cursor:pointer;
transition:0.2s;
}

.report-card:hover{
transform:scale(1.05);
}

.top{background:#ffe5cc}
.day{background:#d6ead6}
.month{background:#d6e5f5}
.year{background:#f5e6c7}

.total-box{
background:#e6f1e6;
padding:15px;
text-align:right;
font-size:18px;
margin-top:10px;
}

</style>