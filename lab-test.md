# Kịch bản Test HTTP CRUD (Phiếu 09)

Dùng Postman hoặc Thunder Client (trong VS Code) để gọi các URL sau:

**1. Create Category hợp lệ (Trạng thái 201)**
- `POST /lab/categories`
- Body (JSON): `{"name": "Danh mục Test", "description": "Để test xóa"}`

**2. Create Product hợp lệ (Trạng thái 201)**
- `POST /lab/products`
- Body (JSON): `{"category_id": 1, "sku": "TEST-SKU-001", "name": "Sản phẩm Test", "price": 100000, "qty": 10}`

**3. Update Price của Product (Trạng thái 200)**
- `PUT /lab/products/29` (Giả sử ID sản phẩm vừa tạo là 29)
- Body (JSON): `{"price": 150000}`

**4. Bắt lỗi (422) khi Create Product thiếu/sai category_id**
- `POST /lab/products`
- Body (JSON): `{"category_id": 999, "sku": "TEST-FAIL", "name": "Lỗi", "price": 10}`
- *Kết quả:* Trả về 422 `The selected category id is invalid.`

**5. Delete Category đang chứa SP -> Báo lỗi (Trạng thái 422)**
- `DELETE /lab/categories/1` (Danh mục số 1 chứa các SP CORE)
- *Kết quả:* Báo lỗi 422 "Không thể xóa danh mục đang có sản phẩm".

**6. Delete Product vừa tạo (Trạng thái 204)**
- `DELETE /lab/products/29`

**7. Delete Category trống (Trạng thái 204)**
- `DELETE /lab/categories/4` (Danh mục Test vừa tạo ở Case 1, giờ đã trống)
- *Kết quả:* Trả về 204 No Content, xóa thành công.