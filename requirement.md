# **ĐỀ BÀI**

## **Dynamic Form Builder System**

**Công nghệ bắt buộc:** PHP 8.x, Laravel

## **1\. Tổng quan**

Xây dựng một hệ thống **Dynamic Form Builder** cho phép admin tạo và quản lý các form động, sau đó người dùng có thể submit dữ liệu theo schema đã được cấu hình.

Khi người dùng submit form, hệ thống phải:

* validate dữ liệu động theo schema của form,  
* transform dữ liệu theo từng loại field,  
* build payload động,  
* xử lý submit theo kiến trúc có khả năng mở rộng,  
* hỗ trợ versioning của form schema,  
* ghi audit log,  
* sử dụng queue cho xử lý bất đồng bộ,  
* sử dụng cache để tối ưu việc đọc schema.


## **3\. Yêu cầu công nghệ bắt buộc**

**bắt buộc** sử dụng các công nghệ và nguyên tắc sau:

### **3.1. Ngôn ngữ / Framework**

* PHP 8.x  
* Laravel

### **3.2. Kiến trúc bắt buộc**

* Áp dụng **Domain-Driven Design (DDD)** trong thiết kế hệ thống  
* Codebase cần thể hiện rõ ràng các lớp:  
  * Domain  
  * Application  
  * Infrastructure  
  * Interface/API layer

### **3.3. Các yêu cầu kỹ thuật bắt buộc**

* REST API  
* Database migration  
* Queue  
* Cache  
* Audit log  
* Form schema versioning  
* README 

### **3.4. Không yêu cầu**

* Không cần làm giao diện  
* Không bắt buộc viết unit test  
* Không cần làm mobile/web frontend

## **4\. Bối cảnh nghiệp vụ**

Hệ thống cho phép admin cấu hình các form động. Mỗi form gồm nhiều field với các kiểu dữ liệu khác nhau.

Người dùng có thể:

* lấy danh sách form đang active,  
* xem chi tiết schema của form,  
* submit dữ liệu theo form đó.

Sau khi submit, hệ thống cần xử lý dữ liệu dựa trên schema hiện tại của form, đồng thời lưu lại version/schema snapshot tương ứng để đảm bảo khả năng truy vết và tương thích khi form thay đổi trong tương lai.

## **5\. Phạm vi chức năng**

## **5.1. Form Management (Admin)**

Admin có thể quản lý form thông qua API.

### **Mỗi form cần có các thuộc tính:**

* `id`  
* `title`  
* `description`  
* `status`: `draft | active | archived`

### **Chức năng cần có:**

* tạo form mới  
* cập nhật form  
* xem danh sách form  
* xem chi tiết form  
* xóa form

## **5.2. Field Management (Admin)**

Admin có thể thêm / sửa / xóa field trong một form.

### **Các field type bắt buộc hỗ trợ:**

* `text`  
* `number`  
* `date`  
* `select`  
* `checkbox`  
* `textarea`  
* `file`

### **Mỗi field cần có các thuộc tính chung:**

* `id`  
* `label`  
* `type`  
* `required`  
* `defaultValue`  
* `validationRules`

### **Ví dụ các thuộc tính riêng theo field type**

#### **`text`**

* `minLength`  
* `maxLength`  
* `placeholder`

#### **`number`**

* `min`  
* `max`  
* `step`

#### **`date`**

* `minDate`  
* `maxDate`  
* `format`

#### **`select`**

* `options[]`

#### **`checkbox`**

* `options[]`  
* `minSelect`  
* `maxSelect`

#### **`textarea`**

* `rows`  
* `maxLength`

#### **`file`**

* `allowedTypes[]`  
* `maxSizeMB`

### **Chức năng cần có:**

* thêm field vào form  
* cập nhật field  
* xóa field

## **5.3. Conditional Logic**

Field có thể có điều kiện hiển thị dựa trên giá trị của field khác.

### **Ví dụ:**

{  
 "isVisible": {  
   "dependsOn": "field\_003",  
   "operator": "equals",  
   "value": "yes"  
 }  
}

### **Bắt buộc hỗ trợ các operator:**

* `equals`  
* `not_equals`

### **Điểm cộng:**

* `contains`  
* `greater_than`  
* `less_than`  
* `is_empty`  
* `is_not_empty`

Lưu ý: chỉ cần hỗ trợ condition dựa trên **1 field phụ thuộc**, không yêu cầu expression phức tạp nhiều tầng.

## **5.4. Submission**

Người dùng có thể:

* lấy danh sách form active  
* xem chi tiết form  
* submit dữ liệu cho form  
* xem danh sách submission  
* xem chi tiết 1 submission

Khi submit form, hệ thống phải thực hiện các bước sau:

1. Lấy schema hiện tại của form  
2. Xác định version/schema snapshot dùng cho submission  
3. Validate dữ liệu theo `validationRules`  
4. Transform dữ liệu theo từng field type  
5. Build payload động  
6. Lưu submission  
7. Đẩy tác vụ xử lý tiếp theo qua queue  
8. Ghi audit log

## **6\. Dynamic Submission Engine**

Đây là phần core quan trọng nhất của bài test.

cần thiết kế engine xử lý submission theo pipeline có khả năng mở rộng.

### **Yêu cầu bắt buộc**

* Hệ thống phải dễ dàng mở rộng khi thêm field type mới  
* Không được nhồi toàn bộ logic vào controller  
* Domain logic phải được đặt ở domain/application layer phù hợp  
* Kiến trúc cần thể hiện rõ tư duy DDD


## **7\. Versioning**

Hệ thống cần hỗ trợ **form schema versioning**.

### **Yêu cầu tối thiểu:**

* mỗi lần form schema thay đổi, hệ thống tạo version mới  
* mỗi submission phải gắn với:  
  * `schema_version`  
  * hoặc `schema_snapshot` tại thời điểm submit

### **Mục tiêu**

Đảm bảo rằng dữ liệu submission luôn có thể được đọc lại chính xác theo schema tại thời điểm người dùng submit, ngay cả khi form đã bị chỉnh sửa sau đó.

### **Không bắt buộc**

* rollback version  
* compare giữa các version  
* UI quản lý lịch sử version

---

## **8\. Queue**

Hệ thống ưu tiên sử dụng **queue** cho xử lý sau submit.

### **Yêu cầu tối thiểu:**

* sau khi submit thành công, tạo job đưa vào queue  
* worker xử lý job bất đồng bộ  
* có trạng thái xử lý cơ bản, ví dụ:  
  * `queued`  
  * `processed`  
  * `failed`

### **Không bắt buộc**

* retry phức tạp  
* dead-letter queue  
* monitoring nâng cao

## **9\. Cache**

Hệ thống có thể sử dụng **cache** để tối ưu việc đọc schema của form.

### **Yêu cầu tối thiểu:**

* cache form schema khi đọc form active / chi tiết form  
* invalidate cache khi:  
  * form thay đổi  
  * field thay đổi  
  * version thay đổi

cần mô tả rõ:

* cache key strategy  
* khi nào invalidate  
* trade-off consistency

## **10\. Audit Log**

Hệ thống cần có **audit log** cho các thao tác quan trọng.

### **Tối thiểu cần log:**

* tạo form  
* cập nhật form  
* xóa form  
* thêm field  
* cập nhật field  
* xóa field  
* submit form

### **Mỗi bản ghi audit nên có tối thiểu:**

* actor  
* action  
* entity type  
* entity id  
* timestamp

### **Điểm cộng:**

* lưu before/after snapshot hoặc diff cơ bản

## **11\. API cần triển khai**

## **11.1. Form Management**

* `GET /api/forms`  
   Danh sách form  
* `POST /api/forms`  
   Tạo form mới  
* `GET /api/forms/{id}`  
   Chi tiết form  
* `PUT /api/forms/{id}`  
   Cập nhật form  
* `DELETE /api/forms/{id}`  
   Xóa form

## **11.2. Field Management**

* `POST /api/forms/{id}/fields`  
   Thêm field vào form  
* `PUT /api/forms/{id}/fields/{fieldId}`  
   Cập nhật field  
* `DELETE /api/forms/{id}/fields/{fieldId}`  
   Xóa field

## **11.3. Public/User APIs**

* `GET /api/forms/active`  
   Danh sách form active  
* `GET /api/forms/active/{id}`  
   Chi tiết schema form active  
* `POST /api/forms/{id}/submit`  
   Submit dữ liệu  
* `GET /api/submissions`  
   Danh sách submission  
* `GET /api/submissions/{id}`  
   Chi tiết submission

## **12\. Yêu cầu về kiến trúc và coding style**

bắt buộc áp dụng **DDD** trong thiết kế.

đặc biệt các điểm sau:

### **12.1. Domain-Driven Design**

* xác định domain model rõ ràng  
* mô hình hóa hợp lý các entity / value object / aggregate  
* giữ business rules trong domain phù hợp  
* tách biệt domain khỏi framework

### **12.2. SOLID**

* class có trách nhiệm rõ ràng  
* mở rộng field type mới mà không phải sửa nhiều code cũ  
* dependency được tổ chức hợp lý

### **12.3. Design Patterns**

được kỳ vọng áp dụng design patterns phù hợp, ví dụ:

* Strategy  
* Factory / Factory Method  
* Registry  
* Specification / Rule objects  
* Pipeline / Chain of Responsibility

Không bắt buộc dùng đúng tên pattern, nhưng code cần thể hiện tư duy thiết kế phù hợp.

### **12.4. Clean Architecture Thinking**

* domain logic không phụ thuộc trực tiếp vào HTTP/controller  
* infrastructure concern như cache, queue, file storage, persistence được tách riêng  
* application flow rõ ràng, dễ bảo trì

## **13\. Database**

kế database schema.

Yêu cầu:

* schema hợp lý  
* dễ mở rộng  
* hỗ trợ versioning  
* hỗ trợ audit log  
* hỗ trợ submission snapshot  
* hỗ trợ file metadata

cần giải thích ngắn gọn các quyết định thiết kế quan trọng trong README hoặc tài liệu đi kèm.

## **14\. Deliverables**

Cần đưa ra:

1. Source code 
2. README hướng dẫn:  
   * cách cài đặt  
   * cách chạy project  
   * cách migrate/seed database  
   * cách chạy queue worker  
   * cách test API  
   * mô tả ngắn về kiến trúc  
   * giải thích các trade-off / assumption chính  
3. Database migration scripts  
4. Brief document ngắn hoặc section trong README mô tả:  
   * cách áp dụng DDD  
   * cách tổ chức domain/application/infrastructure  
   * chiến lược versioning  
   * chiến lược cache  
   * chiến lược queue  
   * chiến lược audit log


