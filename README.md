# database_project

วิธี setup หลังจาก clone แล้วให้ทำดังนี้
1. cd database-project/
2. sudo chown -R $USER:$USER .
3. sudo apt update
4. sudo apt install -y php8.3-xml php8.3-dom
5. composer install
6. ./vendor/bin/sail npm install
7. ./vendor/bin/sail up -d
8. สร้างไฟล์ .env โดยการcopyทั้งหมด ใน .env.example มาแปะ
9. ./vendor/bin/sail artisan key:generate
10. ./vendor/bin/sail artisan migrate (เช็คก่อนว่า mysql-1 รันอยู่)
11. ./vendor/bin/sail npm run dev

หลังจาก set up แล้ว ครั้งต่อไปแค่ 
1. cd database-project/
2. ./vendor/bin/sail up -d
3. ./vendor/bin/sail npm run dev
4. ./vendor/bin/sail artisan migrate

- วิธีpullแบบได้100% ให้พิมพ์ในterminalว่า git pull origin main
- วิธีreset ดาต้าเบส ให้พิมพ์ในterminalว่า ./vendor/bin/sail artisan migrate:fresh

คำสั่ง seed ข้อมูล: user, product, product_key, discount
- กรุณาทำเมื่อเริ่มโปรเจคใหม่ๆก่อนใส่ข้อมูลอื่นๆ
- `./vendor/bin/sail artisan migrate:fresh --seed`
หมายเหตุ: มันคือการล้างข้อมูลเดิมทั้งหมด -> สร้างตารางใหม่ทั้งหมด -> ใส่ข้อมูลที่กำหนดไว้ลงไป
