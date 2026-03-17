<template>
  <div class="container mt-4">

    <h2 class="title">📦 รายการสินค้า</h2>

    <!-- filter -->
    <div class="toolbar">

      <button class="btn-add" @click="openAddModal">
        + เพิ่มสินค้า
      </button>

      <div class="toolbar-right">

        <div class="filter">
          <label>ประเภท</label>
          <select v-model="selectedCategory">
            <option value="">ทั้งหมด</option>
            <option
              v-for="cat in categories"
              :key="cat.category_id"
              :value="cat.category_name"
            >
              {{ cat.category_name }}
            </option>
          </select>
        </div>

        <div class="filter">
          <label>แถว</label>
          <select v-model.number="itemsPerPage">
            <option :value="5">5</option>
            <option :value="10">10</option>
            <option :value="20">20</option>
          </select>
        </div>

      </div>

    </div>

    <!-- table -->
    <table class="product-table">

      <thead>
        <tr>
          <th>ID</th>
          <th>รูปภาพ</th>
          <th>ชื่อสินค้า</th>
          <th>ราคา</th>
          <th>แก้ไข</th>
          <th>ลบ</th>
        </tr>
      </thead>

      <tbody>

        <tr
          v-for="product in paginatedProducts"
          :key="product.product_id"
        >

          <td>{{ product.product_id }}</td>

          <td>
            <img
              v-if="product.image"
              :src="'http://localhost/foodposvue/php_api/uploads/' + product.image"
              class="product-img"
            />
          </td>

          <td class="product-name">
            {{ product.product_name }}
          </td>

          <td>
            <span class="price-badge">
              {{ product.price }} บาท
            </span>
          </td>

          <td>
            <button
              class="btn-edit"
              @click="openEditModal(product)"
            >
              ✏️
            </button>
          </td>

          <td>
            <button
              class="btn-delete"
              @click="deleteProduct(product.product_id)"
            >
              🗑
            </button>
          </td>

        </tr>

      </tbody>

    </table>

    <!-- loading -->
    <div v-if="loading" class="loading">
      ⏳ กำลังโหลดข้อมูล...
    </div>

    <div v-if="error" class="error">
      {{ error }}
    </div>

    <!-- pagination -->
    <div v-if="totalPages > 1" class="pagination">

      <button
        @click="prevPage"
        :disabled="currentPage === 1"
      >
        ก่อนหน้า
      </button>

      <button
        v-for="page in totalPages"
        :key="page"
        :class="{active:currentPage===page}"
        @click="goToPage(page)"
      >
        {{ page }}
      </button>

      <button
        @click="nextPage"
        :disabled="currentPage === totalPages"
      >
        ถัดไป
      </button>

    </div>

    <!-- modal -->
    <div class="modal fade" id="editModal" tabindex="-1">

      <div class="modal-dialog">

        <div class="modal-content">

          <div class="modal-header">
            <h5>
              {{ isEditMode ? "แก้ไขสินค้า" : "เพิ่มสินค้า" }}
            </h5>
            <button class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">

           <form @submit.prevent="saveProduct">

  <div class="form-group">
    <label>ชื่อสินค้า</label>
    <input
      v-model="editForm.product_name"
      type="text"
      class="form-input"
      required
    >
  </div>

  <div class="form-group">
    <label>ประเภทสินค้า</label>
    <select
      v-model="editForm.category_id"
      class="form-input"
      required
    >
      <option disabled value="">เลือกประเภท</option>
      <option
        v-for="cat in categories"
        :key="cat.category_id"
        :value="cat.category_id"
      >
        {{ cat.category_name }}
      </option>
    </select>
  </div>

  <div class="form-group">
    <label>ราคา</label>
    <input
      type="number"
      v-model="editForm.price"
      class="form-input"
      required
    >
  </div>

  <div class="form-group">
    <label>จำนวน</label>
    <input
      type="number"
      v-model="editForm.stock"
      class="form-input"
      required
    >
  </div>

  <div class="form-group">
    <label>รูปภาพ</label>
    <input
      type="file"
      @change="handleFileUpload"
      class="form-input"
    >

    <img
      v-if="isEditMode && editForm.image"
      :src="'http://localhost/foodposvue/php_api/uploads/' + editForm.image"
      class="preview-img"
    >
  </div>

  <button class="btn-save">
    {{ isEditMode ? "บันทึกการแก้ไข" : "เพิ่มสินค้า" }}
  </button>

</form>

          </div>

        </div>

      </div>

    </div>

  </div>
</template>

<script>
import { ref, computed, onMounted, watch } from "vue";

export default {

setup(){

const products=ref([])
const categories=ref([])
const selectedCategory=ref("")
const loading=ref(true)
const error=ref(null)

const isEditMode=ref(false)

const editForm=ref({
product_id:null,
product_name:"",
price:"",
stock:"",
image:"",
category_id:""
})

const newImageFile=ref(null)
let modalInstance=null

const currentPage=ref(1)
const itemsPerPage=ref(5)

const filteredProducts=computed(()=>{
if(!selectedCategory.value) return products.value
return products.value.filter(p=>p.category_name===selectedCategory.value)
})

const totalPages=computed(()=>Math.ceil(filteredProducts.value.length/itemsPerPage.value))

const paginatedProducts=computed(()=>{
const start=(currentPage.value-1)*itemsPerPage.value
return filteredProducts.value.slice(start,start+itemsPerPage.value)
})

const fetchProducts=async()=>{
try{

const res=await fetch("http://localhost/foodposvue/php_api/api_product.php")
const data=await res.json()

if(data.success){
products.value=data.data
categories.value=data.categories
}

}catch(err){
error.value=err.message
}
loading.value=false
}

const openAddModal=()=>{
isEditMode.value=false

editForm.value={
product_id:null,
product_name:"",
price:"",
stock:"",
image:"",
category_id:""
}

newImageFile.value=null

const modalEl=document.getElementById("editModal")
modalInstance=new window.bootstrap.Modal(modalEl)
modalInstance.show()
}

const openEditModal=(product)=>{
isEditMode.value=true
editForm.value={...product}
newImageFile.value=null

const modalEl=document.getElementById("editModal")
modalInstance=new window.bootstrap.Modal(modalEl)
modalInstance.show()
}

const handleFileUpload=(e)=>{
newImageFile.value=e.target.files[0]
}

const saveProduct=async()=>{

const formData=new FormData()

formData.append("action",isEditMode.value?"update":"add")

if(isEditMode.value)
formData.append("product_id",editForm.value.product_id)

formData.append("product_name",editForm.value.product_name)
formData.append("price",editForm.value.price)
formData.append("stock",editForm.value.stock)
formData.append("category_id",editForm.value.category_id)

if(newImageFile.value)
formData.append("image",newImageFile.value)

const res=await fetch(
"http://localhost/foodposvue/php_api/api_product.php",
{method:"POST",body:formData}
)

await res.json()

fetchProducts()
modalInstance.hide()

}

const deleteProduct=async(id)=>{

if(!confirm("ลบสินค้านี้ ?")) return

const formData=new FormData()

formData.append("action","delete")
formData.append("product_id",id)

await fetch(
"http://localhost/foodposvue/php_api/api_product.php",
{method:"POST",body:formData}
)

fetchProducts()

}

const goToPage=(p)=>currentPage.value=p
const prevPage=()=>currentPage.value--
const nextPage=()=>currentPage.value++

watch(itemsPerPage,()=>currentPage.value=1)

onMounted(fetchProducts)

return{
products,categories,selectedCategory,loading,error,
isEditMode,editForm,
openAddModal,openEditModal,saveProduct,deleteProduct,handleFileUpload,
paginatedProducts,totalPages,currentPage,itemsPerPage,
goToPage,prevPage,nextPage
}

}

}
</script>

  <style scoped>
.title{
font-weight:700;
margin-bottom:20px;
font-size:22px;
}

/* toolbar */

.toolbar{
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
gap:15px;
margin-bottom:20px;
}

.toolbar-right{
display:flex;
align-items:center;
gap:20px;
flex-wrap:wrap;
}

/* filter */

.filter{
display:flex;
align-items:center;
gap:8px;
}

.filter label{
font-weight:500;
}

.filter select{
padding:6px 10px;
border-radius:6px;
border:1px solid #ddd;
min-width:110px;
}

/* table */

.product-table{
width:100%;
border-collapse:separate;
border-spacing:0 10px;
}

.product-table th{
background:#e9edf2;
padding:14px;
text-align:center;
font-weight:600;
}

.product-table td{
background:#f7f8fa;
padding:16px;
text-align:center;
vertical-align:middle;
}

/* image */

.product-img{
width:65px;
height:65px;
border-radius:10px;
object-fit:cover;
}

/* name */

.product-name{
font-weight:500;
text-align:left;
padding-left:15px;
}

/* price */

.price-badge{
background:#e3f2fd;
padding:6px 14px;
border-radius:20px;
color:#1565c0;
font-weight:600;
}

/* buttons */

.btn-edit,
.btn-delete{
width:45px;
height:45px;
border-radius:10px;
border:none;
display:flex;
align-items:center;
justify-content:center;
margin:auto;
font-size:18px;
cursor:pointer;
}

.btn-edit{
background:#f4e2b9;
}

.btn-delete{
background:#f3c4c7;
}

/* add button */

.btn-add{
background:#3b82f6;
color:white;
border:none;
padding:10px 18px;
border-radius:8px;
font-weight:600;
cursor:pointer;
}

.btn-add:hover{
background:#2563eb;
}

/* pagination */

.pagination{
margin-top:25px;
text-align:center;
}

.pagination button{
margin:0 4px;
padding:6px 12px;
border:none;
border-radius:6px;
cursor:pointer;
background:#eee;
}

.pagination button:hover{
background:#ddd;
}

.pagination .active{
background:#3b82f6;
color:white;
}

/* form */

.form-group{
display:flex;
flex-direction:column;
margin-bottom:14px;
}

.form-group label{
font-weight:600;
margin-bottom:6px;
}

.form-input{
width:100%;
padding:10px;
border-radius:8px;
border:1px solid #ddd;
font-size:14px;
}

.form-input:focus{
outline:none;
border-color:#3b82f6;
}

/* preview image */

.preview-img{
width:100px;
margin-top:10px;
border-radius:8px;
}

/* save button */

.btn-save{
width:100%;
background:#16a34a;
color:white;
border:none;
padding:12px;
border-radius:10px;
font-size:15px;
font-weight:600;
cursor:pointer;
}

.btn-save:hover{
background:#15803d;
}

/* loading */

.loading{
text-align:center;
margin-top:20px;
}

/* error */

.error{
color:red;
text-align:center;
margin-top:20px;
}
</style>