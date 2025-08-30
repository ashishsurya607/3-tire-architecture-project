# 3-Tier Web Application on AWS

This is a simple 3-tier architecture project deployed on AWS using EC2, Nginx, PHP, and MySQL (RDS).

## 📌 Architecture
- *Web Tier* → Public EC2 instance with Nginx reverse proxy (nginx.conf)
- *App Tier* → Private EC2 instance running PHP application (submit.php)
- *DB Tier* → RDS MySQL database storing user data (schema.sql)

## 📂 Project Files
- forms.html → HTML form for user input (Name, Email, Password)
- submit.php → PHP script to insert form data into MySQL (RDS)
- nginx.conf → Nginx reverse proxy configuration for web tier
- schema.sql → SQL file to create database and users table

## 🚀 How to Deploy
1. Create an RDS MySQL instance → run schema.sql to create DB & table
2. Launch EC2 for App Tier → install PHP & Nginx → place submit.php
3. Launch EC2 for Web Tier → configure nginx.conf to point to App EC2
4. Open http://<WebEC2_PublicDNS>/forms.html → submit → check data in RDS

## 🔮 Future Enhancements
- Add Application Load Balancer (ALB) in App Tier
- Use Auto Scaling Group (ASG) for high availability
- Secure database with parameter groups and encryption
- CI/CD pipeline with GitHub Actions

---

👨‍💻 *Author*: Ashish Suryawanshi  
📧 *Email*: ashishsuryawanshi607@gmail.com  
🔗 *GitHub*: [ashishsurya607](https://github.com/ashishsurya607/github-ashish.git)  
🔗 *LinkedIn*: [Ashish Suryawanshi](https://www.linkedin.com/in/ashish-suryawanshi-6661a7324
