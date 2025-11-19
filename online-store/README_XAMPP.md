# วิธีติดตั้งระบบร้านค้าออนไลน์ PHP + MySQL (XAMPP)

## 1) คัดลอกโปรเจค
นำโฟลเดอร์ `online-store` ไปไว้ที่:
C:\xampp\htdocs\online-store

## 2) สร้างฐานข้อมูล
เปิด http://localhost/phpmyadmin/
สร้างฐานข้อมูลชื่อ: online_store
นำไฟล์ sql/schema.sql ไป Import

## 3) เรียกใช้งานเว็บ
เปิดเบราว์เซอร์:
http://localhost/online-store/

## 4) Login Admin ตัวอย่าง
คุณสามารถเพิ่ม admin ได้จาก phpMyAdmin:
INSERT INTO users(username,email,password,role)
VALUES('admin','admin@example.com', PASSWORD_HASH_HERE,'admin');
