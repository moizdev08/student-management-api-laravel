#  Student Management API (Laravel)

##  Overview
This is a RESTful API built using Laravel to manage student records. It includes full CRUD functionality, search, and pagination. The project demonstrates backend development skills and clean API design.

---

##  Features
✔ Create, Read, Update, Delete (CRUD)
✔ Search by name and email
✔ Pagination support
✔ Input validation
✔ Proper HTTP status codes
✔ Structured JSON responses
✔ Error handling (404, validation errors)

---

##  Tech Stack
- Laravel (PHP)
- MySQL
- REST API
- Postman (for testing)

---

##  API Endpoints

| Method | Endpoint | Description |
|--------|---------|------------|
| GET | /api/students | Get all students |
| GET | /api/students/{id} | Get single student |
| POST | /api/students | Create student |
| PUT | /api/students/{id} | Update student |
| DELETE | /api/students/{id} | Delete student |

---

##  Example Query

/api/students?search=Ali&per_page=2

 Filters students by name/email and limits results per page

---

##  Testing

Tested using Postman with all HTTP methods:
- GET
- POST
- PUT
- DELETE

---

##  Screenshots

![API TEST METHOD GET](image.png)
![API TEST METHOD GET](image-1.png)
![API TEST METHOD POST](image-2.png)
![API TEST METHOD GET(ID)](image-3.png)
![API TEST METHOD UPDATE(ID)](image-4.png)
![API TEST METHOD DELETE(ID)](image-5.png)

---

##  Setup Instructions

1. Clone repository
2. Run:
   composer install

3. Create `.env` file and configure database
4. Run:
   php artisan migrate

5. Start server:
   php artisan serve

---

##  Future Improvements

- Authentication (Login/Register using Laravel Sanctum)
- Role-based access control
- React Native mobile app integration

---

##  Author

Muhammad Moiz

---