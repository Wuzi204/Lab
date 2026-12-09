# Web Security Labs

Bộ bài lab thực hành khai thác lỗ hổng web, mỗi bài đóng gói sẵn bằng Docker.
Repo gồm 3 chủ đề: **Path Traversal**, **OS Command Injection** và **File Upload** —
tổng cộng 12 challenge chạy trên `php:7.3-apache`.

> ⚠️ Các ứng dụng trong repo **cố ý chứa lỗ hổng**, chỉ dùng cho mục đích
> học tập và luyện tập trong môi trường cô lập. **Không** deploy ra Internet.

## Yêu cầu

- Docker & Docker Compose

## Cách chạy

Mỗi chủ đề có một `docker-compose.yml` riêng. Vào thư mục tương ứng rồi build:

```bash
cd "Path Traversal"   # hoặc OSCMDi / Fileupload
docker compose up -d --build
```

Dừng và dọn dẹp:

```bash
docker compose down
```

---

## 1. Path Traversal

Khai thác việc đường dẫn file được ghép từ input người dùng mà không kiểm soát,
dẫn tới đọc/ghi file ngoài thư mục dự kiến.

| Challenge | Port | Mô tả |
|-----------|------|-------|
| Path_Traversal_1 | `8091` | `loadImage.php` ghép `file_name` vào đường dẫn ảnh rồi `readfile()` — không lọc. |
| Path_Traversal_2 | `8092` | Chặn chuỗi `..` bằng `strpos()`, nhưng vẫn cho phép đường dẫn tuyệt đối. |
| Path_Traversal_3 | `8093` | LFI qua `info.php?images=` dùng `include` trên đường dẫn `view/` + upload ảnh. Mục tiêu: đọc file bí mật ở thư mục gốc. |
| Path_Traversal_4 | `8094` | **Zip Slip** — giải nén ZIP và ghi file theo tên entry mà không chuẩn hoá đường dẫn. |

Truy cập: `http://localhost:<port>/`

---

## 2. OS Command Injection

Input người dùng được nối thẳng vào lệnh shell (`shell_exec`) của chức năng ping.

| Challenge | Port | Mô tả |
|-----------|------|-------|
| oscmdi_1 (`cmdi_lv1`) | `3001` | `ping -c 4 <target>` — nối trực tiếp, không lọc ký tự nào. |
| oscmdi_2 (`cmdi_lv2`) | `3002` | Có blacklist ký tự (`/`, `` ` ``, `<`, `>`, `-`, space, `()`, `+`, newline). Cần tìm cách bypass. |

Truy cập: `http://localhost:<port>/` và gửi field `target`.

---

## 3. File Upload

Mỗi bài siết chặt kiểm tra file upload hơn bài trước — luyện các kỹ thuật bypass tương ứng.

| Challenge | Port | Cơ chế kiểm tra |
|-----------|------|-----------------|
| File_Upload_1 | `12001` | Không kiểm tra gì — upload tuỳ ý. |
| File_Upload_2 | `12002` | Blacklist đuôi: `php, php3, php4, php5, php7, phtml`. |
| File_Upload_3 | `12003` | Chỉ kiểm tra phần mở rộng *đầu tiên* sau dấu chấm (`explode('.')[1]`). |
| File_Upload_4 | `12004` | Kiểm tra `Content-Type` do client gửi (`image/png`, `image/gif`). |
| File_Upload_5 | `12005` | Blacklist đuôi *cuối* (`php, phtml, phar`) kèm cấu hình Apache/PHP riêng. |
| File_Upload_6 | `12006` | Kiểm tra MIME thật bằng `finfo` (`image/png|gif|jpeg`) — cần polyglot. |

Thư mục đích upload: `/upload/` trên mỗi service.

---

## Cấu trúc repo

```
.
├── Path Traversal/     # 4 lab + docker-compose.yml
├── OSCMDi/             # 2 lab + docker-compose.yml
└── Fileupload/         # 6 lab + docker-compose.yml
```

Mỗi lab có `Dockerfile` riêng và mã nguồn trong thư mục `src/`.
