# 🏯 PlusCloud - WordPress Theme Cho Ryokan Nhật Bản

WordPress theme tùy chỉnh cho một ryokan (khách sạn truyền thống Nhật Bản) tại bán đảo Boso. Theme sử dụng animation với Three.js, GSAP và thiết kế responsive.

## 🎯 Tổng Quan Dự Án

WordPress theme được làm cho **清都 (Seito)**, một ryokan 8 phòng nhìn ra biển tại Minami-Boso. Theme có animation, gallery hình ảnh và form liên hệ.

## ✨ Tính Năng Chính

### 🎨 Tính Năng Frontend
- **Animation 3D WebGL** - Hiệu ứng hạt particles sử dụng Three.js trên trang chủ
- **Smooth Scroll Animations** - Tích hợp GSAP ScrollTrigger cho hiệu ứng cuộn hấp dẫn
- **Text Splitting Effects** - Animation chữ từng ký tự tạo hiệu ứng xuất hiện ấn tượng
- **Parallax Effects** - Ukiyo.js tạo chiều sâu và chuyển động trên trang thông tin
- **Responsive Image Galleries** - Carousel Swiper.js với chức năng lightbox (Venobox)
- **Loading Screen** - Màn hình loading tùy chỉnh với typography Nhật Bản
- **Mobile-First Responsive Design** - Tối ưu cho mọi kích thước thiết bị

### 🛠️ Tích Hợp WordPress
- **Custom Post Types:**
  - `room` - Danh sách phòng với trang chi tiết riêng
  - `faq-list` - Quản lý FAQ với phân loại
  - `tourist-facilities` - Địa điểm du lịch và tiện ích gần đó
  - `product-intro` - Giới thiệu sản phẩm độc quyền
  
- **Custom Page Templates:**
  - Trang giới thiệu (`page-about.php`)
  - Danh sách phòng (`page-room.php`, `archive-room.php`, `single-room.php`)
  - Giới thiệu ẩm thực (`page-dishe.php`)
  - Tiện ích suối nước nóng (`page-hotspring.php`)
  - Thông tin đường đi (`page-access.php`)
  - Trang đặt phòng (`page-reservation.php`)
  - Form liên hệ (`page-contact.php`)
  - Hệ thống FAQ (`page-faq.php`, `archive-faq-list.php`)
  - Và nhiều hơn nữa...

- **Widget Areas:**
  - Sidebar widget
  - Footer widgets (trái, giữa, phải)

### 📦 Công Nghệ Sử Dụng

**Core:**
- WordPress (Custom Theme)
- PHP
- HTML5
- CSS3

**JavaScript Libraries:**
- **jQuery** - Thao tác DOM
- **Three.js** - Đồ họa 3D WebGL
- **GSAP** + ScrollTrigger - Animation
- **Swiper.js** - Touch sliders
- **Splitting.js** - Animation text
- **Ukiyo.js** - Parallax
- **Venobox** - Lightbox

**CSS Framework:**
- Bootstrap 3 (tùy chọn/một phần)

**Fonts:**
- EB Garamond (Google Fonts)
- Shippori Mincho (Google Fonts)

## 📁 Cấu Trúc Dự Án

```
pluscloud/
├── css/                      # Stylesheets
│   ├── style.css            # Styles chính
│   ├── style_res.css        # Responsive styles
│   ├── page.css             # Styles cho trang
│   ├── page_res.css         # Responsive page styles
│   ├── splitting.css        # Text splitting animations
│   ├── swiper-bundle.min.css
│   └── venobox.min.css
├── js/                       # JavaScript files
│   ├── common.js            # Chức năng chung
│   ├── top.js               # Scripts trang chủ
│   ├── three.js             # Đồ họa 3D
│   ├── gsap.min.js          # Thư viện animation
│   ├── ScrollTrigger.min.js # Scroll animations
│   ├── splitting.min.js     # Text effects
│   ├── swiper.min.js        # Slider
│   └── ...
├── images/                   # Thư mục hình ảnh
│   ├── about/
│   ├── room/
│   ├── dishe/
│   ├── hotspring/
│   └── ...
├── inc/                      # PHP includes
│   ├── constants.php        # Site constants
│   └── meta.php             # Meta tags
├── parts/                    # Template parts tái sử dụng
│   ├── modules-header.php
│   ├── modules-footer.php
│   └── modules-p-mainvisual.php
├── page-*.php               # Custom page templates
├── single-*.php             # Custom single post templates
├── archive-*.php            # Custom archive templates
├── functions.php            # Theme functions
├── header.php               # Header template
├── footer.php               # Footer template
└── style.css                # Theme stylesheet (bắt buộc WordPress)
```

## 🚀 Cài Đặt & Thiết Lập

### Yêu Cầu Hệ Thống
- WordPress 5.0 trở lên
- PHP 7.4 trở lên
- MySQL 5.6 trở lên

### Các Bước Cài Đặt

1. **Clone hoặc tải repository**
   ```bash
   git clone [https://github.com/LeTuanAnh15112000/kiyoto.git]
   ```

2. **Upload lên WordPress**
   - Đặt thư mục `pluscloud` vào `/wp-content/themes/`

3. **Kích hoạt theme**
   - Vào WordPress Admin > Appearance > Themes
   - Kích hoạt "pluscloud"

4. **Cấu hình permalinks**
   - Vào Settings > Permalinks
   - Đặt thành "Post name" hoặc cấu trúc tùy chỉnh
   - Lưu để làm mới rewrite rules

5. **Tạo các trang bắt buộc**
   - Tạo pages với các slug sau và gán template phù hợp:
     - `about` → About Template
     - `room` → Room Template
     - `dishe` → Cuisine Template
     - `hotspring` → Hot Spring Template
     - `access` → Access Template
     - `contact` → Contact Template
     - `reservation` → Reservation Template
     - `faq` → FAQ Template

6. **Cấu hình constants**
   - Chỉnh sửa `inc/constants.php` để thiết lập site URL và các hằng số khác

## 💻 Development

### Conditional Asset Loading

Theme chỉ tải các file CSS/JS cần thiết cho từng trang:

- **Chỉ trang chủ:** Three.js, GSAP, particle effects, text splitting
- **Trang About/Goods/Information:** Swiper slider
- **Trang About/Dishe:** Venobox lightbox
- **Trang Information:** Ukiyo parallax
- **Tất cả trang:** Common CSS, jQuery, common.js

### Tùy Chỉnh

**1. Cập Nhật Thông Tin Site**
Chỉnh sửa `inc/constants.php`:
```php
define('SITE_URL', 'https://your-domain.com');
// Thêm các constants khác nếu cần
```

**2. Chỉnh Sửa Header/Footer**
- Chỉnh sửa `parts/modules-header.php` cho nội dung header
- Chỉnh sửa `parts/modules-footer.php` cho nội dung footer

**3. Tùy Chỉnh Animations**
- Animations trang chủ: `js/top.js`, `js/sketch.js`
- Scroll animations: `js/common.js`
- Hiệu ứng 3D: `js/orbit.js`

**4. Tùy Chỉnh Style**
- Styles chính: `css/style.css`
- Responsive: `css/style_res.css`
- Styles từng trang: `css/page.css`

## 🎨 Triết Lý Thiết Kế

Theme này thể hiện khái niệm **"大人の隠れ処で、非日常を楽しむ"** (Nơi ẩn náu dành cho người lớn để tận hưởng sự phi thường), được phản ánh qua:

- **Thiết Kế Tối Giản** - Layout sạch sẽ để nội dung thở
- **Thẩm Mỹ Nhật Bản Truyền Thống** - Sử dụng không gian âm, hình ảnh tự nhiên
- **Cảm Giác Cao Cấp** - Hình ảnh chất lượng cao, transitions mượt mà
- **Navigation Lấy Người Dùng Làm Trung Tâm** - Cấu trúc trực quan dễ khám phá

## 📱 Hỗ Trợ Trình Duyệt

- Chrome (phiên bản mới nhất)
- Firefox (phiên bản mới nhất)
- Safari (phiên bản mới nhất)
- Edge (phiên bản mới nhất)
- Trình duyệt mobile (iOS Safari, Chrome Mobile)

## 🔧 Các Tính Năng Kỹ Thuật

- Conditional asset loading giảm dung lượng trang
- Meta tags SEO, semantic HTML
- Nhiều widget areas (sidebar, footer)
- Custom taxonomies cho phân loại content
- Custom post types hỗ trợ REST API

## 📝 Chất Lượng Code

- Code PHP sạch, có comment
- Cấu trúc HTML5 semantic
- CSS có tổ chức với phân section rõ ràng
- JavaScript module hóa
- Tuân thủ chuẩn coding WordPress

## 🐛 Lưu Ý

- Theme được xây dựng đặc biệt cho use case ryokan
- Một số nội dung text được hardcode bằng tiếng Nhật (dễ dàng chỉnh sửa trong template files)
- Animation 3D yêu cầu GPU tốt để chạy mượt
- Một số dependency bên ngoài (CDN fonts) yêu cầu kết nối internet

## 🤝 Ghi Chú

Đây là theme làm cho client, code bao gồm:
- Custom WordPress theme với custom post types
- JavaScript animations (Three.js, GSAP)
- Responsive design
- Conditional asset loading