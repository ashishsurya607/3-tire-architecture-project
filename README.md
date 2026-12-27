AWS Three-Tier Web Application Architecture

A practical AWS project demonstrating a three-tier web application architecture using Amazon EC2, Nginx, PHP, and Amazon RDS (MySQL).

Project Overview

The application separates the web, application, and database layers to demonstrate how a web application can be deployed using different AWS components.

Architecture

1. Web Tier

- Public EC2 instance.
- Nginx configured as a reverse proxy.
- Serves the HTML form and forwards application requests.

2. Application Tier

- Private EC2 instance.
- PHP application processes submitted form data.
- Connects to the MySQL database.

3. Database Tier

- Amazon RDS for MySQL.
- Stores application data.
- Database schema maintained using SQL.

Technologies Used

- AWS: EC2, VPC, Amazon RDS
- Web Server: Nginx
- Backend: PHP
- Database: MySQL
- Frontend: HTML
- Configuration: Nginx configuration and SQL scripts

Repository Structure

File| Purpose
"forms.html"| HTML form for user input
"submit.php"| Processes form submissions
"nginx.conf"| Nginx reverse proxy configuration
"schema.sql"| Creates the database table

Deployment Overview

1. Create an AWS VPC with suitable public and private subnets.
2. Launch the web-tier EC2 instance in the public subnet.
3. Launch the application-tier EC2 instance in the private subnet.
4. Configure Nginx to forward application requests to the application tier.
5. Create an Amazon RDS MySQL database.
6. Configure the PHP application to connect to the database.
7. Test the application by submitting data through the HTML form.

Key Learning Outcomes

- Understanding three-tier architecture.
- Working with public and private network layers in AWS.
- Configuring Nginx as a reverse proxy.
- Deploying a PHP application on EC2.
- Connecting an application to Amazon RDS MySQL.
- Understanding communication between application tiers.

Future Improvements

- Add an Application Load Balancer.
- Configure Auto Scaling.
- Implement automated deployment using CI/CD.
- Improve database security and encryption.
- Add monitoring and logging.

Author

Ashish Suryawanshi

- GitHub: "ashishsurya607" (https://github.com/ashishsurya607)
- LinkedIn: "Ashish Suryawanshi" (https://www.linkedin.com/in/ashish-suryawanshi-6661a7324)
