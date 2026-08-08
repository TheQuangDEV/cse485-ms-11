# cse485-ms-11 — MiniShop Admin Dashboard (Read + Create)

Bài nộp Phiếu 11 — CSE485, chuỗi bài tập MiniShop.

## 1. Nội dung đã làm

- Dashboard `/admin` với **stats query thật** (không hardcode):
  `Category::count()`, `Product::count()`, `SUM(price * qty)`.
- Categories: `index` (kèm `withCount('products')`) + `create` / `store`
  (validate + flash + redirect).
- Products: `index` dùng `with('category')` + `paginate(10)` + `create` /
  `store` với form đủ **select category (belongsTo)**, `sku` (unique),
  `name`, `price`, `qty`, `description`.
- Validation 2 lớp: HTML `required` (UX) + `$request->validate()`
  (bắt buộc, không tin Client). Fail → redirect back kèm `$errors` +
  `old()` giữ input.
- `@csrf` trên mọi form POST, flash `success` qua `partials/flash.blade.php`.

**Chưa làm (để dành Phiếu 12):** Update + Delete cho cả 2 bảng.

## 2. Cấu trúc thư mục (chỉ phần liên quan Phiếu 11)

```
app/
  Models/
    Category.php
    Product.php
  Http/Controllers/Admin/
    DashboardController.php
    CategoryController.php
    ProductController.php
database/
  migrations/
    2024_01_01_000001_create_categories_table.php
    2024_01_01_000002_create_products_table.php
  seeders/
    CategorySeeder.php
    ProductSeeder.php
    DatabaseSeeder.php
resources/views/
  layouts/admin.blade.php
  partials/flash.blade.php
  admin/dashboard.blade.php
  admin/categories/{index,create}.blade.php
  admin/products/{index,create}.blade.php
routes/web.php
```

## 3. Cài đặt / chạy thử

Copy các file trên vào một project Laravel mới, rồi:

```bash
# copy các file trong repo này đè vào đúng vị trí tương ứng trong project Laravel

php artisan migrate:fresh --seed
php artisan serve
```

Mở trình duyệt:
- `http://127.0.0.1:8000/admin` — Dashboard (stats thật)
- `http://127.0.0.1:8000/admin/categories` — Danh sách + Thêm danh mục
- `http://127.0.0.1:8000/admin/products` — Danh sách (phân trang) + Thêm sản phẩm

## 4. Routes

```
GET  /admin                    admin.dashboard
GET  /admin/categories         admin.categories.index
GET  /admin/categories/create  admin.categories.create
POST /admin/categories         admin.categories.store
GET  /admin/products           admin.products.index
GET  /admin/products/create    admin.products.create
POST /admin/products            admin.products.store
```

## 5. Tiến độ (README bắt buộc theo Phiếu 11)

```
- [x] Read + Create Categories
- [x] Read + Create Products
- [ ] Update + Delete 2 bang (P12)
```

## 6. Lỗi thường gặp đã lưu ý khi làm

| Lỗi                    | Cách xử lý trong repo này                                  |
| ----------------------- | ----------------------------------------------------------- |
| 419 Page Expired        | Mọi form đều có `@csrf`                                      |
| MassAssignment          | `$fillable` khai báo đủ cột trong cả `Category` và `Product` |
| Select trống            | Controller `create()` luôn truyền `$categories` sang view    |
| Stats vẫn tĩnh 3/8/...  | `DashboardController` dùng `Model::count()` / `SUM()` thật   |

## 7. Ghi chú kịch bản video (theo mục 3 Phiếu 11)

1. Mở Dashboard — số liệu khớp với DB (`Category::count()`, `Product::count()`).
2. Tạo mới 1 Category.
3. Tạo mới 1 Product, chọn danh mục vừa tạo (select = quan hệ `belongsTo`).
4. Submit thiếu `name` → thấy lỗi validate + input cũ được giữ lại (`old()`).
5. Zoom vào `ProductController@store` (validate) và `@index`
   (`with('category')`) để giải thích luồng dữ liệu.
