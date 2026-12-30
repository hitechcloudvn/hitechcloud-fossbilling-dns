<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud DNS Hosting cho FOSSBilling"></p>

# Showcase: HiTechCloud DNS Hosting cho FOSSBilling

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Loại sản phẩm FOSSBilling giao DNS Hosting của HiTechCloud khi kích hoạt đơn.

Tải về: [PowerPoint](hitechcloud-fossbilling-dns-vi.pptx) · [PDF](hitechcloud-fossbilling-dns-vi.pdf)

## Biến DNS quản lý thành sản phẩm xuất hoá đơn được

| Trước đây | Với dự án này |
| --- | --- |
| Gói DNS phải kích hoạt bằng tay sau mỗi lần khách trả tiền | Bước kích hoạt tự đặt đơn và trả bằng số dư của bạn |
| Thanh toán lỗi dễ thành đặt trùng đơn | Chạy lại chỉ trả hoá đơn còn mở, không đặt lần hai |
| Khách phải nhờ hỗ trợ thêm từng bản ghi | Trang khách hiện dữ liệu dịch vụ lấy trực tiếp từ User API |

## Module FOSSBilling làm được gì

<img src="images/features-vi.png" alt="Đặt đơn khi kích hoạt; Danh sách vùng DNS; Gia hạn; Nhập sản phẩm; Tạm ngưng minh bạch; Huỷ và xoá">

## Từ hoá đơn đã trả đến DNS dùng được

<img src="images/flow-vi.png" alt="Kích hoạt đơn → Gửi đơn → Trả bằng số dư → DNS sẵn sàng">

## Bên trong module FOSSBilling

| Thành phần | Nhiệm vụ |
| --- | --- |
| Service.php | Lớp loại sản phẩm, dựa trên BaseService của lõi |
| Api/Admin.php | Kiểm tra kết nối, nhập sản phẩm, thông tin, thao tác, đổi gói |
| Api/Client.php | Thông tin và thao tác; khách chỉ truy cập được đơn của mình |
| templates/ | Trang Twig cho cài đặt, cấu hình sản phẩm, trang quản trị và trang khách |
| manifest.json | Tên, phiên bản và yêu cầu của extension |

## Cài lên FOSSBilling

1. Giải nén zip phát hành vào modules/
2. Kích hoạt HiTechCloud DNS Hosting trong Extensions
3. Đặt OTE sandbox, token, markup rồi bấm Test connection
4. Nhập sản phẩm, soát lại rồi bật những gì bạn bán

```bash
cd /path/to/fossbilling
unzip hitechcloud-fossbilling-dns-vX.Y.Z.zip \
  -d modules/

# Admin > Extensions > activate
#   HiTechCloud DNS Hosting
# module settings: OTE sandbox, token, markup
# Test connection, then Import products
```

## Cần kiểm tra trước khi bán

- **Chưa cài thử vào FOSSBilling.** Lời gọi API đã chạy trên OTE. Module Cloud Server sinh từ cùng lõi đã thử trên FOSSBilling 0.8.9
- **Yêu cầu.** FOSSBilling 0.8.x, PHP 8.3+, tài khoản HiTechCloud có token cá nhân và đủ số dư
- **Đổi gói qua API.** FOSSBilling không có hook nâng cấp: gọi phương thức change_package trong admin API của module
- **API không có tạm ngưng.** Dịch vụ HiTechCloud vẫn chạy và vẫn tính tiền cho bạn, kể cả khi FOSSBilling báo đã tạm ngưng

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-fossbilling-dns-vi.pdf)
