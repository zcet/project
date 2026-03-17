<template>
<div class="container">

<div class="header">
<h2>📂 ประเภทสินค้า</h2>
<button class="add-btn" @click="openAdd">+ เพิ่มประเภท</button>
</div>

<table class="table">
<thead>
<tr>
<th>ID</th>
<th>ชื่อประเภท</th>
<th>จัดการ</th>
</tr>
</thead>

<tbody>
<tr v-for="c in categories" :key="c.category_id">
<td>{{ c.category_id }}</td>
<td>{{ c.category_name }}</td>

<td class="action">
<button class="edit" @click="openEdit(c)">แก้ไข</button>
<button class="delete" @click="remove(c.category_id)">ลบ</button>
</td>

</tr>
</tbody>
</table>


<div v-if="showModal" class="modal-bg">
<div class="modal-box">

<h3>{{ mode=='add'?'เพิ่มประเภทสินค้า':'แก้ไขประเภทสินค้า' }}</h3>

<input
v-model="form.category_name"
placeholder="ชื่อประเภทสินค้า"
/>

<div class="modal-btn">
<button class="cancel" @click="showModal=false">ยกเลิก</button>
<button class="save" @click="save">บันทึก</button>
</div>

</div>
</div>

</div>
</template>

<script>
import axios from "axios"

export default{

data(){
return{

categories:[],

showModal:false,

mode:"add",

form:{
category_id:"",
category_name:""
}

}
},

mounted(){
this.fetch()
},

methods:{

async fetch(){

const res=await axios.get(
"http://127.0.0.1/foodposvue/php_api/category_api.php"
)

this.categories=res.data.data

},

openAdd(){

this.mode="add"

this.form={
category_id:"",
category_name:""
}

this.showModal=true

},

openEdit(c){

this.mode="edit"

this.form={...c}

this.showModal=true

},

async save(){

let formData=new FormData()

formData.append(
"action",
this.mode=="add"?"add":"update"
)

formData.append(
"category_id",
this.form.category_id
)

formData.append(
"category_name",
this.form.category_name
)

await axios.post(
"http://127.0.0.1/foodposvue/php_api/category_api.php",
formData
)

this.showModal=false

this.fetch()

},

async remove(id){

if(!confirm("ลบประเภทนี้ ?")) return

let form=new FormData()

form.append("action","delete")

form.append("category_id",id)

await axios.post(
"http://127.0.0.1/foodposvue/php_api/category_api.php",
form
)

this.fetch()

}

}

}
</script>

<style scoped>

.container{
max-width:800px;
margin:auto;
padding:30px;
font-family:sans-serif;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

.add-btn{
background:#111;
color:white;
border:none;
padding:8px 16px;
border-radius:6px;
cursor:pointer;
}

.table{
width:100%;
border-collapse:collapse;
}

.table th,
.table td{
padding:12px;
border-bottom:1px solid #eee;
text-align:left;
}

.action button{
margin-right:5px;
}

.edit{
background:#f3f3f3;
border:none;
padding:6px 12px;
border-radius:6px;
cursor:pointer;
}

.delete{
background:#ff4d4d;
color:white;
border:none;
padding:6px 12px;
border-radius:6px;
cursor:pointer;
}

.modal-bg{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.4);
display:flex;
justify-content:center;
align-items:center;
}

.modal-box{
background:white;
padding:25px;
border-radius:10px;
width:320px;
}

.modal-box input{
width:100%;
padding:10px;
margin-top:10px;
margin-bottom:20px;
border:1px solid #ddd;
border-radius:6px;
}

.modal-btn{
display:flex;
justify-content:flex-end;
gap:10px;
}

.cancel{
background:#ddd;
border:none;
padding:8px 14px;
border-radius:6px;
}

.save{
background:#111;
color:white;
border:none;
padding:8px 14px;
border-radius:6px;
}

</style>