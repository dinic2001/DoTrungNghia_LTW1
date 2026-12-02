1. Mục đích và lợi ích của Function
- Mục đích: Đóng gói một khối lệnh thực hiện một nhiệm vụ cụ thể.
- Lợi ích: Tái sử dụng mã nguồn, giúp chương trình rõ ràng, dễ đọc, dễ bảo trì và sửa lỗi.

2. Các loại Function đã sử dụng
- Hàm có sẵn của PHP (Built-in functions): number_format().
- Hàm tự định nghĩa (User-defined functions):
  + Hàm có giá trị trả về: getTotalQuantity(), getTotalPrice(), formatPrice().
  + Hàm không có giá trị trả về (in trực tiếp giao diện): showProductTable().

3. Phân biệt Parameter và Argument
- Parameter (Tham số): Là biến được khai báo trong phần định nghĩa hàm (Ví dụ: $price, $currency, $decimals trong function formatPrice($price, $currency, $decimals)).
- Argument (Đối số): Là giá trị thực tế được truyền vào khi gọi hàm (Ví dụ: $product['price'], "VNĐ", 2 khi gọi formatPrice($product['price'], "VNĐ", 2)).

4. Xác định hàm sử dụng tham số mặc định
- formatPrice($price, $currency = 'đ', $decimals = 0): Mặc định đơn vị là 'đ' và `0` chữ số thập phân.
- showProductTable($products, $tableTitle, $currency = 'đ', $decimals = 0): Mặc định truyền 'đ' và `0` chữ số thập phân vào formatPrice().

5. Phân biệt return và echo
- return: Trả kết quả về cho nơi gọi hàm để tiếp tục tính toán hoặc lưu trữ, đồng thời kết thúc thực thi hàm.
- echo: Xuất trực tiếp dữ liệu ra màn hình trình duyệt, không trả về giá trị để tái sử dụng trong biểu thức khác.

6. Lợi ích của việc tổ chức các hàm dùng chung trong file riêng
- Tách biệt phần xử lý logic và phần giao diện hiển thị giúp mã nguồn gọn gàng.
- Dễ dàng nhúng (include/require) và tái sử dụng ở nhiều trang khác nhau mà không cần viết lại.
- Thuận tiện nâng cấp, chỉnh sửa tập trung tại một nơi duy nhất.