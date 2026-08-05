## get
http://127.0.0.1:8000/api/products

## post
{
    "usuario_id": 10,
    "tipo_transaccion_id": 1,
    "monto": 50000,
    "saldo_anterior": 100000,
    "saldo_actual": 150000,
    "medio_pago_id": 2
}

response:


{
    "success": true,
    "message": "Product created successfully.",
    "data": {
        "id": 5,
        "nombre": "Laptop Lenovo ThinkPad",
        "descripcion": "Laptop Intel Core i7 16GB RAM 512GB SSD",
        "sku": "LAP-0001",
        "precio": "4599.9",
        "cantidad": 15,
        "activo": true,
        "createdAt": "2026-08-04T06:49:04+00:00",
        "updatedAt": "2026-08-04T06:49:04+00:00"
    }
}


## timestamp format

2026-08-03 23:55:00