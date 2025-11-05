
# Student Management System (PHP CRUD Project)

A simple PHP-based CRUD (Create, Read, Update, Delete) web application to manage student records using MySQL.
This project demonstrates basic web development concepts including database connectivity, form handling, and dynamic content rendering.

## 📋 Features

- Add new student records  
- View all students in a structured table  
- Edit existing student details  
- Delete students  
- Input validation and error handling  
- Responsive UI using basic HTML & CSS (Bootstrap optional)

---

## 🧱 Project Structure

```
student_management/
│
├── db.php                # Database connection
├── index.php             # Displays all student records
├── add.php               # Form to add new student
├── edit.php              # Update existing student record
├── delete.php            # Delete student record
├── student_management.sql# Database schema & sample data
├── style.css             # Basic styling
└── README.md             # Documentation
```

---

## ⚙️ Prerequisites

Before running this project, make sure you have the following installed:

| Requirement | Version / Note |
|--------------|----------------|
| XAMPP / WAMP / LAMP | Any recent version supporting PHP 7+ |
| PHP | Version 7.4 or higher |
| MySQL | Version 5.7 or higher |
| Web Browser | Chrome, Edge, or Firefox |

---

## 🚀 How to Run the Project

### 1️⃣ Install Prerequisites
- Download and install [XAMPP](https://www.apachefriends.org/index.html) (recommended).
- Start **Apache** and **MySQL** from the XAMPP Control Panel.

### 2️⃣ Copy the Project
- Extract the ZIP folder you received.
- Copy the **student_management** folder into your *htdocs* directory:
  ```bash
  C:\xampp\htdocs\student_management
  ```

### 3️⃣ Create the Database
- Open [phpMyAdmin](http://localhost/phpmyadmin)
- Click **Import**
- Select the file `student_management.sql` from the extracted folder
- Click **Go**

This will create a database named **student_management** with a **students** table.

### 4️⃣ Run the Application
- Open your browser and go to:
  ```
  http://localhost/student_management/
  ```

You should now see the **Student Management System dashboard!**

---

## 🧩 Example Workflow

1. Click “Add Student” → fill the form → click Submit  
2. You’ll be redirected to the homepage where your new record appears  
3. Use **Edit** and **Delete** buttons to modify or remove students  

---

## 🧑‍💻 Technologies Used

- **Frontend:** HTML5, CSS3  
- **Backend:** PHP  
- **Database:** MySQL  
- **Server:** Apache (via XAMPP/WAMP)

---

## 🧾 License

This project is created for academic purposes and can be reused or extended for learning PHP CRUD operations.

---

⭐ **If you found this helpful, don’t forget to star this repository!**
