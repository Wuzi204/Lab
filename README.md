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

**Path Traversal** (còn gọi là Directory Traversal) là lỗ hổng cho phép kẻ tấn
công truy cập các file và thư mục nằm ngoài phạm vi dự kiến của ứng dụng, bằng
cách thao túng đường dẫn file được xây dựng từ dữ liệu người dùng. Tuỳ mức độ,
có thể dẫn tới đọc file nhạy cảm, Local File Inclusion (LFI), hoặc ghi đè file.

4 challenge với các mức độ bảo vệ khác nhau:

| Challenge | Port |
|-----------|------|
| Path_Traversal_1 | `8091` |
| Path_Traversal_2 | `8092` |
| Path_Traversal_3 | `8093` |
| Path_Traversal_4 | `8094` |

Truy cập: `http://localhost:<port>/`

---

## 2. OS Command Injection

**OS Command Injection** là lỗ hổng xảy ra khi ứng dụng đưa dữ liệu người dùng
vào một lệnh thực thi ở hệ điều hành mà không kiểm soát đầy đủ, cho phép kẻ tấn
công chèn và chạy lệnh tuỳ ý trên server.

2 challenge với mức độ lọc dữ liệu đầu vào khác nhau:

| Challenge | Port |
|-----------|------|
| oscmdi_1 (`cmdi_lv1`) | `3001` |
| oscmdi_2 (`cmdi_lv2`) | `3002` |

Truy cập: `http://localhost:<port>/`

---

## 3. File Upload

Lỗ hổng **Unrestricted File Upload** xảy ra khi ứng dụng cho phép tải lên file
mà không kiểm tra (hoặc kiểm tra thiếu chặt) loại/định dạng file, dẫn tới khả
năng tải lên và thực thi mã độc trên server.

6 challenge, mỗi bài áp dụng một cơ chế kiểm tra file chặt hơn bài trước:

| Challenge | Port |
|-----------|------|
| File_Upload_1 | `12001` |
| File_Upload_2 | `12002` |
| File_Upload_3 | `12003` |
| File_Upload_4 | `12004` |
| File_Upload_5 | `12005` |
| File_Upload_6 | `12006` |

Truy cập: `http://localhost:<port>/`

---

## Cấu trúc repo

```
.
├── Path Traversal/     # 4 lab + docker-compose.yml
├── OSCMDi/             # 2 lab + docker-compose.yml
└── Fileupload/         # 6 lab + docker-compose.yml
```

Mỗi lab có `Dockerfile` riêng và mã nguồn trong thư mục `src/`.
