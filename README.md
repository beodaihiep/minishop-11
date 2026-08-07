# MiniShop Laravel — Phiếu 11: Admin Dashboard (Read + Create)

Dự án MiniShop Laravel thực hiện theo chuẩn bài tập môn Phát triển ứng dụng Web (CSE485).

---

## 📌 Tiến độ bài tập

- [x] Read + Create Categories (Danh mục)
- [x] Read + Create Products (Sản phẩm với quan hệ belongsTo Category)
- [ ] Update + Delete 2 bảng (Chuẩn bị cho Phiếu 12)

---

## 🚀 Các tính năng đã hoàn thiện trong Phiếu 11

### 1. Luồng dữ liệu hoàn chỉnh (DB &rarr; Eloquent &rarr; Controller &rarr; Blade &rarr; Browser)
- **Database**: 2 bảng `categories` và `products` có khóa ngoại `category_id` liên kết chặt chẽ.
- **Eloquent Models**:
  - `Category` quan hệ `hasMany(Product::class)`
  - `Product` quan hệ `belongsTo(Category::class)`

### 2. Thống kê Dashboard thời gian thực (`/admin`)
- Tổng số danh mục: `Category::count()`
- Tổng số sản phẩm: `Product::count()`
- Tổng giá trị tồn kho: `Product::query()->selectRaw('COALESCE(SUM(price * qty),0) as v')->value('v')`
- Hiển thị trực quan qua các thẻ thống kê (Stats Cards).

### 3. Quản lý Danh mục (Categories)
- **Danh sách (`GET /admin/categories`)**: Hiển thị bảng danh mục kèm số lượng sản phẩm (`withCount('products')`), sắp xếp theo tên.
- **Tạo mới (`GET /admin/categories/create`)**: Form nhập Tên danh mục và Mô tả.
- **Lưu (`POST /admin/categories`)**:
  - Validate dữ liệu: `name` bắt buộc, duy nhất (`unique:categories,name`), tối đa 255 ký tự.
  - Flash message: `session('success')` khi tạo thành công.
  - Xử lý lỗi validation kèm `old()` để giữ lại dữ liệu khi người dùng nhập sai.

### 4. Quản lý Sản phẩm (Products)
- **Danh sách (`GET /admin/products`)**: Hiển thị bảng sản phẩm với `with('category')` để load gộp danh mục, phân trang 10 sản phẩm/trang (`paginate(10)`).
- **Tạo mới (`GET /admin/products/create`)**: Form có thẻ `<select>` chọn `category_id` lấy từ cơ sở dữ liệu (`Category::orderBy('name')->get()`).
- **Lưu (`POST /admin/products`)**:
  - Validate dữ liệu: `category_id` (bắt buộc, tồn tại trong bảng categories), `sku` (bắt buộc, duy nhất), `name` (bắt buộc), `price` (số &ge; 0), `qty` (số nguyên &ge; 0).
  - Flash message: `session('success')` khi thêm sản phẩm thành công.

---

## 🎬 Kịch bản kiểm thử (Video Scenario)

1. **Dashboard Stats**: Mở `/admin` &rarr; số lượng Category, Product và Giá trị tồn kho khớp với dữ liệu thực trong DB.
2. **Create Category**: Vào `/admin/categories/create` &rarr; Nhập danh mục mới (ví dụ `Tai nghe`) &rarr; Submit &rarr; Chuyển về index và hiển thị flash message thông báo thành công.
3. **Create Product (belongsTo)**: Vào `/admin/products/create` &rarr; Dropdown hiển thị danh mục `Tai nghe` vừa tạo &rarr; Điền SKU, Tên SP, Giá, Số lượng &rarr; Submit &rarr; Hiển thị trong bảng sản phẩm.
4. **Validation Test**: Thử tạo sản phẩm để trống các trường hoặc nhập sai định dạng &rarr; Bắt lỗi 422, hiển thị thông báo lỗi dưới từng input và giữ lại dữ liệu qua `old()`.
5. **Eager Loading**: Danh sách `/admin/products` hiển thị đúng tên danh mục qua quan hệ `belongsTo` (`$product->category->name`).

