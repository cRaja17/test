# 🚀 Cài đặt Docker trên Windows

## 1. Cài đặt Trino trên Docker

### Tải image Trino
```bash
docker pull trinodb/trino
```

---

## 2. Cấu hình Trino

### 2.1. File `C:\trino\etc\catalog\mysql.properties`
```properties
connector.name=mysql
connection-url=jdbc:mysql://host.docker.internal:3306
connection-user=root
connection-password=
```

### 2.2. File `C:\trino\etc\jvm.config`
```config
-Xmx1G
-XX:+UseG1GC
-XX:+UseGCOverheadLimit
-XX:+ExitOnOutOfMemoryError
```

---

## 3. Chạy Trino bằng Docker
```bash
docker run -d ^
  -p 8080:8080 ^
  --name trino ^
  -v C:\trino\etc:/etc/trino ^
  trinodb/trino
```

---

## 4. Truy cập Trino
- Mở trình duyệt: [http://localhost:8080](http://localhost:8080)  
- Hoặc vào terminal của container:
  ```bash
  docker exec -it trino trino
  ```

Thử chạy:
```sql
SHOW CATALOGS;
```

Nếu thấy `mysql` → ✅ cấu hình thành công.
