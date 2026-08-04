## Arch
src/

api/
    axios.js

router/
    index.js

services/
    productoService.js

views/
    ProductsView.vue

components/
    ProductTable.vue
    ProductForm.vue
    ProductModal.vue
    ConfirmDialog.vue

assets/

App.vue

main.js


## data flow
Component
      │
      ▼
productoService
      │
      ▼
axios
      │
      ▼
Symfony

## View
ProductsView

│

├── ProductTable

├── ProductModal

└── ConfirmDialog